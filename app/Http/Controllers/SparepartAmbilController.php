<?php

namespace App\Http\Controllers;

use App\Models\CheckBook;
use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Support\Sparepart\PartWorkOrder;
use App\Support\Sparepart\StatusUnit;
use App\Support\Sparepart\StokQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Alur teknisi: ambil part dari lemari dan batalkan pengambilan.
 *
 * check_book_id di sparepart_units berisi check_books.id, bukan CBID
 * (check_books.checkbook_id).
 */
class SparepartAmbilController extends Controller
{
    /** Wait Approval, On Progress by TME, On Progress by Principal: unit masih di bengkel. */
    const STATUS_DIKERJAKAN = [1, 2, 3];

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $daftarJenis = StokQuery::ringkasan();

        // hanya jenis berseri yang perlu memilih unit
        $unitBerseri = SparepartUnit::where('status', StatusUnit::DI_LEMARI)
            ->whereIn('sparepart_type_id', $daftarJenis->where('berseri', true)->pluck('id'))
            ->orderBy('serial')
            ->get(['id', 'sparepart_type_id', 'serial'])
            ->groupBy('sparepart_type_id');

        return view('sparepart.ambil', [
            'cari' => $cari,
            'daftarUnit' => $cari === '' ? $this->unitDikerjakan() : $this->cariUnit($cari),
            'daftarJenis' => $daftarJenis,
            'unitBerseri' => $unitBerseri,
            'riwayat' => $this->riwayat(),
        ]);
    }

    /**
     * Check Book yang unitnya masih di bengkel, CBID terbaru dulu. Atribut: id,
     * cbid, merek, model, serial, pelanggan, cocok (id jenis part yang model
     * cocoknya sama dengan unit ini).
     */
    public function unitDikerjakan(): Collection
    {
        return $this->lengkapiUnit(
            $this->queryUnit()->whereIn('check_books.repair_status_id', self::STATUS_DIKERJAKAN)->get()
        );
    }

    /** Pencarian CBID atau nomor seri, di semua status (perbaikan ulang). */
    private function cariUnit(string $cari): Collection
    {
        $like = '%' . addcslashes($cari, '%_\\') . '%';

        return $this->lengkapiUnit(
            $this->queryUnit()
                ->where(function ($q) use ($like) {
                    $q->whereRaw('CAST(check_books.checkbook_id AS CHAR) LIKE ?', [$like])
                        ->orWhere('allproduct.Serial Number', 'like', $like);
                })
                ->limit(30)
                ->get()
        );
    }

    private function queryUnit()
    {
        return CheckBook::query()
            ->leftJoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
            ->select([
                'check_books.id',
                'check_books.checkbook_id as cbid',
                'allproduct.MERK as merek',
                'allproduct.NAMA ITEM as model',
                'allproduct.Serial Number as serial',
                'allproduct.MITRA as pelanggan',
            ])
            ->orderBy('check_books.checkbook_id', 'desc');
    }

    private function lengkapiUnit(Collection $daftar): Collection
    {
        $modelJenis = SparepartType::whereNotNull('model_cocok')->pluck('model_cocok', 'id')
            ->map(function ($model) {
                return $this->ringkas($model);
            })
            ->filter();

        return $daftar->toBase()->map(function (CheckBook $baris) use ($modelJenis) {
            // data lama membawa CR/LF di ujung nilai
            foreach (['merek', 'model', 'serial', 'pelanggan'] as $kolom) {
                $baris->$kolom = trim((string) $baris->$kolom);
            }
            $baris->cbid = (int) $baris->cbid;

            $namaUnit = $this->ringkas($baris->merek . ' ' . $baris->model);
            $baris->cocok = $modelJenis
                ->filter(function ($model) use ($namaUnit) {
                    return strpos($namaUnit, $model) !== false;
                })
                ->keys()
                ->all();

            return $baris;
        });
    }

    /** "T-400S" dan "t400s" dianggap sama. */
    private function ringkas($teks): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper((string) $teks));
    }

    /**
     * Pengambilan terakhir yang masih bisa dilihat pengguna ini: teknisi hanya
     * miliknya, staff dan administrator semuanya.
     */
    private function riwayat(): Collection
    {
        $pengguna = Auth::user();

        $daftar = SparepartUnit::with('jenis')
            ->where('status', StatusUnit::KELUAR)
            ->where('sebab_keluar', StatusUnit::SEBAB_DIPAKAI)
            ->when(! $pengguna->canModifyData(), function ($q) use ($pengguna) {
                $q->where('diambil_oleh', $pengguna->id);
            })
            ->orderBy('diambil_pada', 'desc')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        // tanpa foreign key: Check Book yang dirujuk bisa saja sudah tidak ada
        $checkBook = CheckBook::whereIn('id', $daftar->pluck('check_book_id')->filter())
            ->get(['id', 'checkbook_id', 'repair_status_id'])
            ->keyBy('id');

        return $daftar->toBase()->map(function (SparepartUnit $unit) use ($checkBook) {
            $milik = $checkBook->get($unit->check_book_id);
            $unit->cbid = $milik ? $milik->checkbook_id : null;
            $unit->boleh_batal = $this->bolehMembatalkan($unit, $milik);

            return $unit;
        });
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'sparepart_type_id' => ['required', 'integer', Rule::exists('sparepart_types', 'id')->whereNull('deleted_at')],
            'sparepart_unit_id' => ['nullable', 'integer'],
            'check_book_id' => ['nullable', 'integer', 'exists:check_books,id'],
            'keterangan' => ['nullable', 'required_without:check_book_id', 'string', 'max:500'],
        ], [
            'keterangan.required_without' => 'Add notes when this is not for a customer unit.',
        ], [
            'sparepart_type_id' => 'part type',
            'sparepart_unit_id' => 'part unit',
            'check_book_id' => 'check book',
            'keterangan' => 'notes',
        ]);

        $jenis = SparepartType::findOrFail($data['sparepart_type_id']);
        $unitId = $jenis->berseri ? ($data['sparepart_unit_id'] ?? null) : null;

        if ($jenis->berseri && ! SparepartUnit::where('id', $unitId)->where('sparepart_type_id', $jenis->id)->exists()) {
            throw ValidationException::withMessages([
                'sparepart_unit_id' => 'Choose the serial number of the ' . $jenis->nama . ' being taken.',
            ]);
        }

        DB::transaction(function () use ($data, $jenis, $unitId) {
            // kunci barisnya dulu, baru percaya statusnya: dua teknisi bisa mengetuk bersamaan
            $query = SparepartUnit::where('sparepart_type_id', $jenis->id);

            if ($jenis->berseri) {
                $unit = $query->where('id', $unitId)->lockForUpdate()->first();
            } else {
                $unit = $query->where('status', StatusUnit::DI_LEMARI)->orderBy('id')->lockForUpdate()->first();
            }

            if (! $unit) {
                abort(409, $jenis->nama . ' is out of stock.');
            }

            if ($unit->status !== StatusUnit::DI_LEMARI) {
                abort(409, $jenis->nama . ' serial number ' . ($unit->serial ?: '#' . $unit->id) . ' is no longer in stock.');
            }

            $keterangan = $data['keterangan'] ?? null;

            $this->pindahkan($unit, StatusUnit::KELUAR, StatusUnit::SEBAB_DIPAKAI, $keterangan, [
                'sebab_keluar' => StatusUnit::SEBAB_DIPAKAI,
                'check_book_id' => $data['check_book_id'] ?? null,
                'keterangan' => $keterangan,
                'diambil_oleh' => Auth::id(),
                'diambil_pada' => now(),
            ]);
        }, 3); // diulang bila deadlock

        $pesan = $jenis->nama . ' recorded as taken.';
        $request->session()->flash('berhasil', $pesan);

        return response()->json(['message' => $pesan]);
    }

    public function batal(Request $request, $unitId)
    {
        DB::transaction(function () use ($unitId) {
            $unit = SparepartUnit::where('id', $unitId)->lockForUpdate()->first();

            if (! $unit) {
                abort(404, 'Part unit not found.');
            }

            // hilang, rusak, dan dikembalikan bukan pengambilan
            if ($unit->sebab_keluar !== StatusUnit::SEBAB_DIPAKAI
                || ! StatusUnit::bolehPindah($unit->status, StatusUnit::DI_LEMARI)) {
                abort(409, 'This unit is not currently recorded as taken for use.');
            }

            $checkBook = $unit->check_book_id ? CheckBook::find($unit->check_book_id) : null;

            if (! $this->bolehMembatalkan($unit, $checkBook)) {
                abort(403, 'You can only cancel your own takes, and only while the unit is still being repaired. Contact staff.');
            }

            // Check Book dihapus dari unit, jadi jejaknya disimpan di riwayat
            $jejak = 'Batal ambil';
            if ($checkBook) {
                // form Work Order membaca teks ini untuk menandai part yang dikembalikan
                $jejak = PartWorkOrder::jejakBatal($checkBook->checkbook_id);
            } elseif ($unit->check_book_id) {
                $jejak .= ' dari Check Book id ' . $unit->check_book_id;
            } elseif ($unit->keterangan) {
                $jejak .= ': ' . $unit->keterangan;
            }

            $this->pindahkan($unit, StatusUnit::DI_LEMARI, null, $jejak, [
                'sebab_keluar' => null,
                'check_book_id' => null,
                'keterangan' => null,
                'diambil_oleh' => null,
                'diambil_pada' => null,
            ]);
        }, 3);

        $pesan = 'Take cancelled, the part is back in stock.';
        $request->session()->flash('berhasil', $pesan);

        return response()->json(['message' => $pesan]);
    }

    /**
     * Staff dan administrator bebas. Teknisi hanya miliknya sendiri, dan bila
     * untuk Check Book, hanya selama Check Book itu masih dikerjakan.
     */
    private function bolehMembatalkan(SparepartUnit $unit, CheckBook $checkBook = null): bool
    {
        $pengguna = Auth::user();

        if ($pengguna->canModifyData()) {
            return true;
        }

        if ((int) $unit->diambil_oleh !== (int) $pengguna->id) {
            return false;
        }

        if (! $unit->check_book_id) {
            return true;
        }

        return $checkBook !== null && in_array((int) $checkBook->repair_status_id, self::STATUS_DIKERJAKAN, true);
    }

    /**
     * Ubah status unit dan tulis satu baris riwayatnya. Pemanggil wajib sudah
     * berada di dalam transaksi dengan baris unit terkunci.
     */
    private function pindahkan(SparepartUnit $unit, string $ke, $sebab, $keterangan, array $isian)
    {
        $dari = $unit->status;

        $unit->update(['status' => $ke] + $isian);

        SparepartUnitLog::create([
            'sparepart_unit_id' => $unit->id,
            'dari_status' => $dari,
            'ke_status' => $ke,
            'sebab' => $sebab,
            'keterangan' => $keterangan,
            'user_id' => Auth::id(),
        ]);
    }
}
