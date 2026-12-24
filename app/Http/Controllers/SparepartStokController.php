<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Support\Sparepart\StatusUnit;
use App\Support\Sparepart\StokQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Layar stok sparepart untuk admin/staff, termasuk pesan, terima, catat keluar
 * barang, dan mengembalikannya ke lemari.
 * Semua angka stok datang dari StokQuery; controller ini tidak menghitung
 * sendiri.
 */
class SparepartStokController extends Controller
{
    /** Pagar salah ketik: satu kiriman tidak membuat ribuan baris. */
    const JUMLAH_MAKSIMAL = 500;

    public function stok()
    {
        // pilihan unit untuk catat keluar dan kembalikan, hanya bagi yang boleh
        $unitDiLemari = $unitDicatatKeluar = collect();

        if (Auth::user()->canModifyData()) {
            $unitDiLemari = $this->unitPerJenis(SparepartUnit::where('status', StatusUnit::DI_LEMARI));
            $unitDicatatKeluar = $this->unitPerJenis(SparepartUnit::where('status', StatusUnit::KELUAR)
                ->whereIn('sebab_keluar', $this->sebabBukanPerbaikan()));
        }

        // pilihan merek untuk form jenis part, hanya dipakai administrator
        $daftarMerek = Auth::user()->isAdministrator()
            ? Brand::orderBy('brand_name')->get()
            : collect();

        return view('sparepart.stok', [
            'daftarJenis' => StokQuery::ringkasan(),
            'unitDiLemari' => $unitDiLemari,
            'unitDicatatKeluar' => $unitDicatatKeluar,
            'daftarMerek' => $daftarMerek,
        ]);
    }

    public function perluDipesan()
    {
        $semuaJenis = StokQuery::ringkasan();

        return view('sparepart.perlu-dipesan', [
            'daftarJenis' => StokQuery::perluDipesan(),
            'sedangDipesan' => $semuaJenis->where('dipesan', '>', 0)->values(),
            'semuaJenis' => $semuaJenis,
        ]);
    }

    public function pesan(Request $request)
    {
        $data = $this->validasiJenisDanJumlah($request);

        $jenis = DB::transaction(function () use ($data) {
            $jenis = $this->kunciJenis($data['sparepart_type_id']);

            for ($i = 0; $i < $data['jumlah']; $i++) {
                $this->buatUnit($jenis, StatusUnit::DIPESAN);
            }

            return $jenis;
        }, 3); // diulang bila deadlock

        return $this->berhasil($request, $data['jumlah'] . ' ' . $jenis->nama . ' marked as ordered.');
    }

    public function batalPesan(Request $request)
    {
        $data = $this->validasiJenisDanJumlah($request);

        $jenis = DB::transaction(function () use ($data) {
            $jenis = $this->kunciJenis($data['sparepart_type_id']);
            $dipesan = $this->pesananTerbuka($jenis);

            if ($dipesan->count() < $data['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Only ' . $dipesan->count() . ' ' . $jenis->nama . ' still on order.',
                ]);
            }

            foreach ($dipesan->take((int) $data['jumlah']) as $unit) {
                $this->pindahkan($unit, StatusUnit::BATAL, 'Pesanan dibatalkan');
            }

            return $jenis;
        }, 3);

        return $this->berhasil($request, 'Order for ' . $data['jumlah'] . ' ' . $jenis->nama . ' cancelled.');
    }

    /**
     * Baris pesanan tertua yang berubah menjadi di_lemari. Barang yang datang
     * tanpa (atau melebihi) pesanan dibuatkan baris baru. Pesanan yang tidak ikut
     * datang tetap dipesan, kecuali admin memilih membatalkannya.
     */
    public function terima(Request $request)
    {
        $data = $this->validasiJenisDanJumlah($request, [
            'serial' => ['nullable', 'array'],
            'serial.*' => ['nullable', 'string', 'max:100'],
            'sisa_pesanan' => ['nullable', Rule::in([StatusUnit::DIPESAN, StatusUnit::BATAL])],
        ]);

        $jenis = DB::transaction(function () use ($data) {
            $jenis = $this->kunciJenis($data['sparepart_type_id']);
            $jumlah = (int) $data['jumlah'];
            $serial = $jenis->berseri ? $this->periksaSerial($jenis, $data['serial'] ?? [], $jumlah) : [];
            $dipesan = $this->pesananTerbuka($jenis);
            $hariIni = now('Asia/Jakarta')->toDateString();

            for ($i = 0; $i < $jumlah; $i++) {
                $isian = ['serial' => $serial[$i] ?? null, 'masuk_pada' => $hariIni];
                $unit = $dipesan->get($i);

                if ($unit) {
                    $this->pindahkan($unit, StatusUnit::DI_LEMARI, null, $isian);
                } else {
                    $this->buatUnit($jenis, StatusUnit::DI_LEMARI, $isian);
                }
            }

            if (($data['sisa_pesanan'] ?? null) === StatusUnit::BATAL) {
                foreach ($dipesan->slice($jumlah) as $unit) {
                    $this->pindahkan($unit, StatusUnit::BATAL, 'Tidak ikut datang');
                }
            }

            return $jenis;
        }, 3);

        return $this->berhasil($request, $data['jumlah'] . ' ' . $jenis->nama . ' received into stock.');
    }

    /**
     * Part yang keluar bukan karena perbaikan. Sebab 'dipakai' sengaja ditolak:
     * pengambilan hanya lewat SparepartAmbilController, yang mencatat siapa
     * pengambilnya dan untuk unit apa.
     */
    public function keluar(Request $request)
    {
        $data = $request->validate([
            'sparepart_unit_id' => ['required', 'integer'],
            'sebab' => ['required', Rule::in($this->sebabBukanPerbaikan())],
            'keterangan' => ['required', 'string', 'max:500'],
        ], [
            'keterangan.required' => 'Add notes: what happened to this part.',
        ], ['sparepart_unit_id' => 'part unit', 'sebab' => 'reason', 'keterangan' => 'notes']);

        $unit = DB::transaction(function () use ($data) {
            $unit = SparepartUnit::where('id', $data['sparepart_unit_id'])->lockForUpdate()->first();

            if (! $unit) {
                abort(404, 'Part unit not found.');
            }

            // unit yang masih dipesan atau sudah keluar ditolak oleh pindahkan()
            $this->pindahkan($unit, StatusUnit::KELUAR, $data['keterangan'], [
                'sebab_keluar' => $data['sebab'],
                'keterangan' => $data['keterangan'],
            ]);

            return $unit;
        }, 3);

        return $this->berhasil($request, $unit->jenis->nama . ' recorded as ' . lcfirst(StatusUnit::labelSebab($data['sebab'])) . '.');
    }

    /**
     * Koreksi atas catat keluar: unit yang dikira hilang ketemu lagi, atau yang
     * dikirim ke principal kembali. Unit 'dipakai' tidak lewat sini, itu urusan
     * batal ambil.
     */
    public function kembali(Request $request)
    {
        $data = $request->validate([
            'sparepart_unit_id' => ['required', 'integer'],
            'keterangan' => ['required', 'string', 'max:500'],
        ], [
            'keterangan.required' => 'Add notes: why this part is returning to stock.',
        ], ['sparepart_unit_id' => 'part unit', 'keterangan' => 'notes']);

        $unit = DB::transaction(function () use ($data) {
            $unit = SparepartUnit::where('id', $data['sparepart_unit_id'])->lockForUpdate()->first();

            if (! $unit) {
                abort(404, 'Part unit not found.');
            }

            if ($unit->status !== StatusUnit::KELUAR
                || ! in_array($unit->sebab_keluar, $this->sebabBukanPerbaikan(), true)) {
                abort(409, 'This unit is not currently recorded as lost, damaged, or returned to principal.');
            }

            // sebab dan keterangan lamanya tetap terbaca di riwayat
            $this->pindahkan($unit, StatusUnit::DI_LEMARI, $data['keterangan'], [
                'sebab_keluar' => null,
                'keterangan' => null,
            ]);

            return $unit;
        }, 3);

        return $this->berhasil($request, $unit->jenis->nama . ' returned to stock.');
    }

    public function batas(Request $request, $id)
    {
        $data = $request->validate([
            // 'present': permintaan tanpa isian tidak boleh mengosongkan batas
            'batas_minimum' => ['present', 'nullable', 'integer', 'min:0', 'max:65535'],
        ], [], ['batas_minimum' => 'reorder level']);

        $jenis = SparepartType::findOrFail($id);
        $jenis->update(['batas_minimum' => $data['batas_minimum']]);

        return $this->berhasil($request, 'Reorder level for ' . $jenis->nama . ' saved.');
    }

    /**
     * Jenis part baru. Impor workbook adalah satu-satunya penulis lain tabel ini
     * dan tidak pernah mengisi merek maupun model cocok, jadi form inilah jalan
     * mencatat part yang baru dikirim principal dan melengkapi yang sudah ada.
     */
    public function simpanJenis(Request $request)
    {
        $jenis = SparepartType::create($this->validasiJenis($request));

        return $this->berhasil($request, 'Part type ' . $jenis->nama . ' added.');
    }

    public function ubahJenis(Request $request, $id)
    {
        $jenis = SparepartType::findOrFail($id);
        $jenis->update($this->validasiJenis($request, $id));

        return $this->berhasil($request, 'Part type ' . $jenis->nama . ' saved.');
    }

    /**
     * Isian jenis part. Pada penyuntingan setiap isian wajib hadir ('present',
     * seperti pada batas()): permintaan sebagian ditolak, bukan diterapkan
     * separuh, sehingga tidak ada isian yang diam-diam terkosongkan atau
     * tertinggal. Formnya memang selalu mengirim kelimanya.
     *
     * @param  int|null  $id  jenis yang sedang disunting, null bila menambah
     */
    private function validasiJenis(Request $request, $id = null): array
    {
        // Indeks unik nama di tabel ini mencakup baris yang sudah dihapus, jadi
        // Rule::unique dipakai apa adanya (tanpa menyaring deleted_at): kalau
        // tidak, penyimpanan melempar galat database alih-alih pesan validasi.
        $nama = Rule::unique('sparepart_types', 'nama');
        $wajibHadir = [];

        if ($id !== null) {
            $nama = $nama->ignore($id);
            $wajibHadir = ['present'];
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:150', $nama],
            'brand_id' => array_merge($wajibHadir, ['nullable', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')]),
            'model_cocok' => array_merge($wajibHadir, ['nullable', 'string', 'max:50']),
            'berseri' => ['required', 'boolean'],
            'batas_minimum' => array_merge($wajibHadir, ['nullable', 'integer', 'min:0', 'max:65535']),
        ], [
            'nama.unique' => 'This part type name is already taken, including by part types that have been deleted.',
            'brand_id.exists' => 'The selected brand does not exist.',
        ], [
            'nama' => 'part name',
            'brand_id' => 'brand',
            'model_cocok' => 'fits model',
            'berseri' => 'serialised',
            'batas_minimum' => 'reorder level',
        ]);
    }

    /** Sebab keluar yang dicatat dari layar stok: semua kecuali 'dipakai'. */
    private function sebabBukanPerbaikan(): array
    {
        return array_values(array_diff(StatusUnit::sebabKeluar(), [StatusUnit::SEBAB_DIPAKAI]));
    }

    /** Unit hasil query, dikelompokkan per id jenis, urut nomor seri. */
    private function unitPerJenis($query)
    {
        return $query->orderBy('serial')->orderBy('id')->get()->groupBy('sparepart_type_id');
    }

    private function validasiJenisDanJumlah(Request $request, array $tambahan = []): array
    {
        return $request->validate([
            'sparepart_type_id' => ['required', 'integer', Rule::exists('sparepart_types', 'id')->whereNull('deleted_at')],
            'jumlah' => ['required', 'integer', 'min:1', 'max:' . self::JUMLAH_MAKSIMAL],
        ] + $tambahan, [], [
            'sparepart_type_id' => 'part type',
            'jumlah' => 'quantity',
            'serial' => 'serial number',
            'serial.*' => 'serial number',
            'sisa_pesanan' => 'remaining order',
        ]);
    }

    /**
     * Kunci baris jenisnya supaya pesan, batal, dan terima untuk satu jenis
     * berjalan bergantian, termasuk pemeriksaan nomor serinya.
     */
    private function kunciJenis($id): SparepartType
    {
        return SparepartType::where('id', $id)->lockForUpdate()->firstOrFail();
    }

    /** Unit berstatus dipesan untuk satu jenis, tertua dulu, terkunci. */
    private function pesananTerbuka(SparepartType $jenis)
    {
        return SparepartUnit::where('sparepart_type_id', $jenis->id)
            ->where('status', StatusUnit::DIPESAN)
            ->orderBy('created_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();
    }

    /**
     * Nomor seri harus sebanyak jumlah, tidak ganda di dalam kiriman, dan belum
     * dipakai unit sejenis yang tidak batal (principal lain punya penomoran
     * sendiri). Sengaja bukan unique index: unit
     * batal boleh berbagi nomor dengan unit yang kemudian benar-benar datang.
     */
    private function periksaSerial(SparepartType $jenis, array $masukan, int $jumlah): array
    {
        $serial = array_values(array_filter(array_map(function ($nilai) {
            return trim((string) $nilai);
        }, $masukan), 'strlen'));

        if (count($serial) !== $jumlah || count($masukan) !== $jumlah) {
            $this->tolakSerial('Enter as many serial numbers as the quantity received (' . $jumlah . ').');
        }

        // MySQL membandingkan tanpa membedakan besar kecil huruf, jadi di sini juga
        if (count(array_unique(array_map('mb_strtoupper', $serial))) !== $jumlah) {
            $this->tolakSerial('A serial number was entered more than once.');
        }

        $sudahAda = SparepartUnit::where('sparepart_type_id', $jenis->id)
            ->whereIn('serial', $serial)
            ->where('status', '!=', StatusUnit::BATAL)
            ->pluck('serial');

        if ($sudahAda->isNotEmpty()) {
            $this->tolakSerial('Serial number already recorded: ' . $sudahAda->implode(', ') . '.');
        }

        return $serial;
    }

    private function tolakSerial(string $pesan)
    {
        throw ValidationException::withMessages(['serial' => $pesan]);
    }

    /** Unit baru beserta baris riwayatnya. Pemanggil wajib di dalam transaksi. */
    private function buatUnit(SparepartType $jenis, string $status, array $isian = [])
    {
        $unit = SparepartUnit::create([
            'sparepart_type_id' => $jenis->id,
            'status' => $status,
        ] + $isian);

        $this->catat($unit, null, null);
    }

    /**
     * Ubah status unit dan tulis satu baris riwayatnya. Pemanggil wajib sudah
     * berada di dalam transaksi dengan baris unit terkunci.
     */
    private function pindahkan(SparepartUnit $unit, string $ke, $keterangan = null, array $isian = [])
    {
        $dari = $unit->status;

        if (! StatusUnit::bolehPindah($dari, $ke)) {
            abort(409, 'The unit status has changed. Reload the page.');
        }

        $unit->update(['status' => $ke] + $isian);

        $this->catat($unit, $dari, $keterangan);
    }

    private function catat(SparepartUnit $unit, $dari, $keterangan)
    {
        SparepartUnitLog::create([
            'sparepart_unit_id' => $unit->id,
            'dari_status' => $dari,
            'ke_status' => $unit->status,
            // hanya terisi pada unit yang keluar
            'sebab' => $unit->sebab_keluar,
            'keterangan' => $keterangan,
            'user_id' => Auth::id(),
        ]);
    }

    private function berhasil(Request $request, string $pesan)
    {
        $request->session()->flash('berhasil', $pesan);

        return response()->json(['message' => $pesan]);
    }
}
