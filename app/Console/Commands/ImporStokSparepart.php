<?php

namespace App\Console\Commands;

use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Support\Checkbook\CheckbookFilter;
use App\Support\Sparepart\PembacaWorkbook;
use App\Support\Sparepart\StatusUnit;
use App\Support\Sparepart\StokQuery;
use Illuminate\Console\Command;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Memindahkan stok dari workbook sparepart ke database.
 *
 * Aman dijalankan berulang, juga setelah isi lemari berubah: unit tidak pernah
 * dihapus, jadi yang sudah pernah masuk tetap terhitung apa pun statusnya
 * sekarang. Unit yang sudah ada tidak pernah diubah.
 */
class ImporStokSparepart extends Command
{
    protected $signature = 'stok:impor
        {--coba-dulu : Jalankan lalu batalkan; tidak ada yang disimpan}
        {--berkas=* : Berkas xlsx; bawaan: semua di storage/app/impor-stok}';

    protected $description = 'Impor stok sparepart dari workbook Excel';

    public function handle(): int
    {
        if (! Schema::hasTable('sparepart_units')) {
            $this->error('Tabel stok belum ada. Jalankan php artisan migrate dulu.');

            return 1;
        }

        $berkas = $this->option('berkas') ?: glob(storage_path('app/impor-stok/*.xlsx'));

        if (! $berkas) {
            $this->error('Tidak ada berkas. Taruh workbook di storage/app/impor-stok atau pakai --berkas=.');

            return 1;
        }

        // semua berkas dibaca dulu, supaya berkas rusak gagal sebelum ada yang ditulis
        try {
            list($baris, $dilewati) = $this->bacaBerkas($berkas);
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return 1;
        }

        $cobaDulu = (bool) $this->option('coba-dulu');

        DB::beginTransaction();

        try {
            $hasil = $this->impor($baris);
            // dihitung sebelum rollback agar coba-dulu melaporkan angka yang sama
            $diLemari = StokQuery::ringkasan()->sum('sisa');

            $cobaDulu ? DB::rollBack() : DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            throw $e;
        }

        $hasil['dilewati'] = array_merge($dilewati, $hasil['dilewati']);
        $this->laporkan($hasil, $diLemari, $cobaDulu);

        return 0;
    }

    /**
     * Menulis baris keluaran PembacaWorkbook::baca() ke database.
     *
     * Jenis dicocokkan lewat nama, unit berseri lewat (jenis, nomor seri), unit
     * tak berseri lewat jumlahnya: hanya kekurangannya yang dibuat.
     *
     * @return array jenis (satu baris per jenis), jenis_baru, tersambung,
     *               tanpa_sambungan, dilewati
     */
    public function impor(array $baris): array
    {
        return DB::transaction(function () use ($baris) {
            $hasil = ['jenis' => [], 'jenis_baru' => 0, 'tersambung' => 0, 'tanpa_sambungan' => [], 'dilewati' => []];

            foreach ($this->kelompokkan($this->tandaiPeriode($baris)) as $kelompok) {
                $this->imporJenis($kelompok, $hasil);
            }

            return $hasil;
        });
    }

    private function bacaBerkas(array $berkas): array
    {
        $baris = $dilewati = [];

        foreach ($berkas as $path) {
            if (! is_file($path)) {
                throw new RuntimeException("Berkas tidak ditemukan: {$path}");
            }

            $sheet = array_intersect(PembacaWorkbook::daftarSheet($path), array_keys(PembacaWorkbook::KOLOM_STATUS));

            if (! $sheet) {
                throw new RuntimeException("Tidak ada sheet yang dikenal di {$path}");
            }

            $this->line(basename($path));

            foreach ($sheet as $nama) {
                $isi = PembacaWorkbook::baca($path, $nama, PembacaWorkbook::KOLOM_STATUS[$nama], $dilewati);
                $jumlah = array_count_values(array_column($isi, 'status'));
                $this->line(sprintf(
                    '  %-16s Label %3d, Stock %3d, Used %3d',
                    $nama,
                    $jumlah[PembacaWorkbook::LABEL] ?? 0,
                    $jumlah[PembacaWorkbook::STOCK] ?? 0,
                    $jumlah[PembacaWorkbook::USED] ?? 0
                ));
                $baris = array_merge($baris, $isi);
            }
        }

        return [$baris, $dilewati];
    }

    /**
     * Menambahkan 'periode' (tahun WO) ke tiap baris: dari nomor WO-nya sendiri,
     * kalau tidak ada dari WO tertua di sheet itu, lalu dari WO tertua di semua
     * baris. null bila tidak ada satu pun nomor WO bertahun.
     */
    private function tandaiPeriode(array $baris): array
    {
        $tahun = array_map(function (array $satu) {
            // WO.RPR.MAP.26.0071 => 2026
            return preg_match('/\.(\d{2})\.\d{3,}/', (string) $satu['wo_no'], $cocok) ? 2000 + (int) $cocok[1] : null;
        }, $baris);

        $perSheet = [];

        foreach ($baris as $i => $satu) {
            if ($tahun[$i] !== null) {
                $sheet = $satu['sheet'];
                $perSheet[$sheet] = min($tahun[$i], $perSheet[$sheet] ?? $tahun[$i]);
            }
        }

        $tertua = $perSheet ? min($perSheet) : null;

        foreach ($baris as $i => $satu) {
            $baris[$i]['periode'] = $tahun[$i] ?? $perSheet[$satu['sheet']] ?? $tertua;
        }

        return $baris;
    }

    /** Nama yang sama di beberapa sheet digabung, tanpa membedakan besar kecil huruf seperti MySQL. */
    private function kelompokkan(array $baris): array
    {
        $kelompok = [];

        foreach ($baris as $satu) {
            $kunci = mb_strtolower($satu['nama_jenis']);

            if (! isset($kelompok[$kunci])) {
                $kelompok[$kunci] = ['nama' => $satu['nama_jenis'], 'unit' => []];
            }

            if ($satu['status'] !== PembacaWorkbook::LABEL) {
                $kelompok[$kunci]['unit'][] = $satu;
            }
        }

        return $kelompok;
    }

    private function imporJenis(array $kelompok, array &$hasil): void
    {
        $berseri = $takBerseri = [];

        foreach ($kelompok['unit'] as $satu) {
            if ($satu['serial'] === null) {
                $takBerseri[] = $satu;
            } else {
                $berseri[] = $satu;
            }
        }

        // termasuk yang sudah dihapus: indeks unik nama juga mencakup mereka
        $jenis = SparepartType::withTrashed()->where('nama', $kelompok['nama'])->first();

        if ($jenis === null) {
            $jenis = SparepartType::create(['nama' => $kelompok['nama'], 'berseri' => $berseri !== []]);
            $hasil['jenis_baru']++;
        }

        $catatan = [
            'nama' => $jenis->nama,
            StatusUnit::DI_LEMARI => 0,
            StatusUnit::KELUAR => 0,
            'sudah_ada' => 0,
        ];

        if ($jenis->trashed()) {
            foreach ($kelompok['unit'] as $satu) {
                $hasil['dilewati'][] = $this->dilewati($satu, "jenis '{$jenis->nama}' sudah dihapus di aplikasi");
            }

            $hasil['jenis'][] = $catatan;

            return;
        }

        $this->imporBerseri($jenis, $berseri, $catatan, $hasil);
        $this->imporTakBerseri($jenis, $takBerseri, $catatan, $hasil);

        $hasil['jenis'][] = $catatan;
    }

    private function imporBerseri(SparepartType $jenis, array $baris, array &$catatan, array &$hasil): void
    {
        $terbaca = [];

        foreach ($baris as $satu) {
            $kunci = mb_strtoupper($satu['serial']);

            if (isset($terbaca[$kunci])) {
                $hasil['dilewati'][] = $this->dilewati($satu, "nomor seri {$satu['serial']} ganda di spreadsheet");
                continue;
            }

            $terbaca[$kunci] = true;

            $ada = SparepartUnit::where('sparepart_type_id', $jenis->id)
                ->where('serial', $satu['serial'])
                ->where('status', '!=', StatusUnit::BATAL)
                ->exists();

            if ($ada) {
                $catatan['sudah_ada']++;
                continue;
            }

            $this->buatUnit($jenis, $satu, $catatan, $hasil);
        }
    }

    private function imporTakBerseri(SparepartType $jenis, array $baris, array &$catatan, array &$hasil): void
    {
        if ($baris === []) {
            return;
        }

        // Unit fisik yang bukan buatan aplikasi. Pesan dan terima di layar stok
        // selalu meninggalkan riwayat awal bernama pengguna; impor tidak.
        $hasilImpor = SparepartUnit::where('sparepart_type_id', $jenis->id)
            ->whereNull('serial')
            ->whereIn('status', [StatusUnit::DI_LEMARI, StatusUnit::KELUAR])
            ->whereNotExists(function (Builder $q) {
                $this->riwayatAwal($q)->whereNotNull('user_id');
            });

        $ada = (clone $hasilImpor)->count();
        // yang dulu masuk sebagai Used, bukan yang sekarang keluar
        $adaUsed = $hasilImpor->whereExists(function (Builder $q) {
            $this->riwayatAwal($q)->where('ke_status', StatusUnit::KELUAR);
        })->count();

        $used = $stock = [];

        foreach ($baris as $satu) {
            if ($satu['status'] === PembacaWorkbook::USED) {
                $used[] = $satu;
            } else {
                $stock[] = $satu;
            }
        }

        $kurang = max(0, count($baris) - $ada);
        $kurangUsed = min($kurang, max(0, count($used) - $adaUsed));
        $dibuat = array_merge(
            $kurangUsed ? array_slice($used, -$kurangUsed) : [],
            array_slice($stock, 0, $kurang - $kurangUsed)
        );

        $catatan['sudah_ada'] += count($baris) - count($dibuat);

        foreach ($dibuat as $satu) {
            $this->buatUnit($jenis, $satu, $catatan, $hasil);
        }
    }

    /** Baris riwayat yang ditulis saat unit dibuat. */
    private function riwayatAwal(Builder $q): Builder
    {
        return $q->select(DB::raw(1))
            ->from('sparepart_unit_logs')
            ->whereColumn('sparepart_unit_logs.sparepart_unit_id', 'sparepart_units.id')
            ->whereNull('dari_status');
    }

    private function buatUnit(SparepartType $jenis, array $satu, array &$catatan, array &$hasil): void
    {
        $checkBookId = $alasan = $ditolak = null;

        if ($satu['status'] === PembacaWorkbook::USED) {
            list($checkBookId, $alasan, $ditolak) = $this->cariCheckBook($satu['wo_no'], $satu['serial_unit'], $satu['periode']);
        }

        $asal = implode('; ', array_filter([
            $satu['pelanggan'],
            $satu['wo_no'] ? 'WO ' . $satu['wo_no'] : null,
            $satu['serial_unit'] ? 'SN unit ' . $satu['serial_unit'] : null,
            $ditolak,
        ]));
        $jejak = "Impor spreadsheet, {$satu['sheet']} baris {$satu['baris']}" . ($asal === '' ? '' : ": {$asal}");

        // masuk_pada sengaja dibiarkan kosong: kedua lembar kerja tidak punya
        // tanggal masuk, dan mengarang tanggal lebih buruk daripada tidak tahu.
        // Unit dari terima() terisi karena tanggalnya memang diketahui saat itu.
        $isian = [
            'sparepart_type_id' => $jenis->id,
            'serial' => $satu['serial'],
            'status' => StatusUnit::DI_LEMARI,
        ];

        if ($satu['status'] === PembacaWorkbook::USED) {
            $isian = [
                'status' => StatusUnit::KELUAR,
                'sebab_keluar' => StatusUnit::SEBAB_DIPAKAI,
                'check_book_id' => $checkBookId,
                'keterangan' => $jejak,
            ] + $isian;

            if ($checkBookId === null) {
                $hasil['tanpa_sambungan'][] = $satu + ['jenis' => $jenis->nama, 'alasan' => $alasan];
            } else {
                $hasil['tersambung']++;
            }
        }

        $unit = SparepartUnit::create($isian);
        $catatan[$unit->status]++;

        // tanpa user_id: itulah tanda unit ini tidak dibuat lewat aplikasi
        SparepartUnitLog::create([
            'sparepart_unit_id' => $unit->id,
            'ke_status' => $unit->status,
            'sebab' => $unit->sebab_keluar,
            'keterangan' => $jejak,
        ]);
    }

    /**
     * Nomor WO lebih dulu, lalu nomor seri unit bila Check Book-nya tepat satu.
     * work_orders.checkbook_id berisi CBID (check_books.checkbook_id), bukan id.
     *
     * Check Book yang ditemukan lewat nomor seri tetapi sudah keluar sebelum
     * tahun periode ditolak: itu perbaikan lama atas unit yang sama. Nomor WO
     * menunjuk perbaikannya langsung, jadi tidak disaring.
     *
     * @return array [check_books.id atau null, alasan bila null, alasan penolakan periode atau null]
     */
    private function cariCheckBook($woNo, $serialUnit, $periode): array
    {
        $alasan = [];

        if ($woNo !== null) {
            $id = DB::table('work_orders')
                ->join('check_books', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->whereNull('work_orders.deleted_at')
                ->whereNull('check_books.deleted_at')
                ->where('check_books.checkbook_id', '>', 0)
                ->whereRaw(CheckbookFilter::ekspresiTeks('work_orders.wo_no') . ' = ?', [$woNo])
                ->distinct()
                ->pluck('check_books.id');

            if ($id->count() === 1) {
                return [$id->first(), null, null];
            }

            $alasan[] = $id->isEmpty() ? "WO {$woNo} tidak ada" : "WO {$woNo} merujuk {$id->count()} Check Book";
        }

        if ($serialUnit !== null) {
            $id = DB::table('check_books')
                ->join('allproduct', 'allproduct.id', '=', 'check_books.allproduct_id')
                ->whereNull('check_books.deleted_at')
                ->whereRaw(CheckbookFilter::ekspresiTeks('allproduct.`Serial Number`') . ' = ?', [$serialUnit])
                ->select('check_books.id', 'check_books.checkbook_id', 'check_books.check_out_date')
                // kosong atau tak terbaca menjadi NULL: belum diketahui sudah tutup
                ->selectRaw('YEAR(' . CheckbookFilter::ekspresiTanggal(
                    CheckbookFilter::ekspresiTeks('check_books.check_out_date')
                ) . ') AS tahun_keluar')
                ->get();

            if ($id->count() === 1) {
                $checkBook = $id->first();

                if ($periode === null || $checkBook->tahun_keluar === null || $checkBook->tahun_keluar >= $periode) {
                    return [$checkBook->id, null, null];
                }

                $ditolak = "SN {$serialUnit} cocok dengan CB {$checkBook->checkbook_id} tetapi ditolak: di luar periode"
                    . ' (CB keluar ' . trim($checkBook->check_out_date) . ", periode WO {$periode})";
                $alasan[] = $ditolak;

                return [null, implode(', ', $alasan), $ditolak];
            }

            $alasan[] = $id->isEmpty()
                ? "SN {$serialUnit} tidak punya Check Book"
                : "SN {$serialUnit} punya {$id->count()} Check Book";
        }

        return [null, $alasan ? implode(', ', $alasan) : 'tidak ada nomor WO maupun SN unit', null];
    }

    private function dilewati(array $satu, string $alasan): array
    {
        return [
            'sheet' => $satu['sheet'],
            'baris' => $satu['baris'],
            'alasan' => $alasan,
            'isi' => implode(' | ', array_filter([$satu['pelanggan'], $satu['nama_jenis'], $satu['serial']])),
        ];
    }

    private function laporkan(array $hasil, int $diLemari, bool $cobaDulu): void
    {
        $jenis = collect($hasil['jenis'])->sortBy('nama')->values();

        $this->line('');
        $this->table(
            ['Jenis part', 'Baru di lemari', 'Baru dipakai', 'Sudah ada'],
            $jenis->map(function (array $satu) {
                return array_values($satu);
            })->all()
        );

        if ($hasil['dilewati']) {
            $this->warn('Baris yang TIDAK diimpor (' . count($hasil['dilewati']) . '):');
            $this->table(['Sheet', 'Baris', 'Alasan', 'Isi'], array_map(function (array $satu) {
                return [$satu['sheet'], $satu['baris'], $satu['alasan'], $satu['isi']];
            }, $hasil['dilewati']));
        }

        if ($hasil['tanpa_sambungan']) {
            $this->warn('Daftar kerja: terpakai, tetapi belum tersambung ke Check Book (' . count($hasil['tanpa_sambungan']) . '):');
            $this->table(['Sheet', 'Baris', 'Jenis part', 'Pelanggan', 'Alasan'], array_map(function (array $satu) {
                return [$satu['sheet'], $satu['baris'], $satu['jenis'], $satu['pelanggan'], $satu['alasan']];
            }, $hasil['tanpa_sambungan']));
        }

        $this->line('Jenis part di berkas: ' . $jenis->count());
        $this->line('Jenis part baru: ' . $hasil['jenis_baru']);
        $this->line('Unit baru di_lemari: ' . $jenis->sum(StatusUnit::DI_LEMARI));
        $this->line('Unit baru keluar/dipakai: ' . $jenis->sum(StatusUnit::KELUAR));
        $this->line('  di antaranya tersambung ke Check Book: ' . $hasil['tersambung']);
        $this->line('Baris yang unitnya sudah ada: ' . $jenis->sum('sudah_ada'));
        $this->line("Stok di lemari sesudah impor: {$diLemari}");
        $this->line('');

        if ($cobaDulu) {
            $this->warn('MODE COBA-DULU: tidak ada yang disimpan. Angka di atas adalah yang akan terjadi.');
        } else {
            $this->info('Impor selesai dan disimpan.');
        }
    }
}
