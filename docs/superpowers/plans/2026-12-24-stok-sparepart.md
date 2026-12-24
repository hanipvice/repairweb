# Stok Sparepart Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Memindahkan stok sparepart dari dua berkas Excel ke aplikasi, dengan satu baris per unit fisik, dicatat oleh teknisi saat mengambil barangnya.

**Architecture:** Stok tidak pernah disimpan sebagai angka — ia adalah `COUNT` baris `sparepart_units` berstatus `di_lemari`. Satu status (`keluar`) dengan kolom sebab menangani keempat jalan keluar, dan setiap perpindahan status menulis satu baris riwayat ke `sparepart_unit_logs`. Otorisasi teknisi ditegakkan di `DenyViewerWrites` yang sudah mencegat semua penulisan, dengan daftar pola route sempit, bukan dengan melonggarkan `canModifyData()`.

**Tech Stack:** Laravel 8.83, PHP 7.3, MySQL 5.7, AdminLTE 3 / Bootstrap 4.6, DataTables 1.10.x, maatwebsite/excel, PHPUnit 9.6.

**Spec:** `docs/superpowers/specs/2026-12-24-stok-sparepart-design.md` (commit 72b95bd)

## Global Constraints

- PHP 7.3: tanpa typed property, tanpa `match`, tanpa nullsafe, tanpa named argument. Tipe kembalian method boleh.
- MySQL 5.7 saja. Test memakai database `repairwo_db_test` yang sudah dipatok di `phpunit.xml:25` dan dijaga `tests/TestCase.php:25`. **Jangan pernah** mengganti koneksi ke SQLite.
- **Jangan menambahkan `teknisi` ke `User::canModifyData()`** (`app/Models/User.php:48`). Ke-54 kemunculan `role:administrator,staff` di `routes/web.php` semuanya `Route::get`; setiap penulisan sungguhan hanya dijaga `auth` + `DenyViewerWrites`, jadi melonggarkan `canModifyData()` memberi teknisi akses tulis ke Check Book, Work Order, katalog produk, dan master data.
- Stok tidak menyimpan harga. Harga part di Work Order tetap diketik admin.
- Tabel `officers`, `customer_names`, dan `users` berisi data pribadi nyata: fixture membuat orang fiktif lewat factory, tidak pernah menyalin baris nyata.
- Tabel `parts` dan `detail_work_orders` yang telantar tidak dipakai ulang dan tidak dihapus.
- Jangan pernah `git add -A` di repo ini: ada enam entri tak terlacak yang tidak boleh masuk (`.omc/`, `public/wo/2045/`, `role-permission-matrix.xlsx`, dan tiga berkas `tests/Feature/Product*.php`). Commit dengan menyebut path.
- Status unit: `dipesan`, `batal`, `di_lemari`, `keluar`. Sebab keluar: `dipakai`, `hilang`, `rusak`, `dikembalikan`. Hanya `di_lemari` yang dihitung sebagai stok.
- Teks dari Excel dinormalkan dengan cara yang sama seperti `App\Support\Checkbook\CheckbookFilter::ekspresiTeks()` (buang CR/LF/TAB dan spasi di ujung).

## Review Focus

Lima hal yang disiratkan rancangan tapi tidak otomatis teruji; tiap barisnya sudah dititipkan ke task pemiliknya.

1. **Dua teknisi mengambil unit berseri yang sama bersamaan** — yang kedua harus ditolak dengan pesan jelas, bukan menimpa diam-diam. (Task 4)
2. **Batas minimum kosong** — saringan "perlu dipesan" tidak boleh memperlakukan `NULL` sebagai 0 lalu membanjiri daftar dengan 69 jenis part. (Task 3)
3. **Nomor seri ganda saat terima barang** — dua unit dengan `S/N Part` yang sama harus ditolak, karena nomor seri itulah yang dipakai teknisi untuk memilih unit. (Task 5)
4. **Pengambilan yang Check Book-nya hilang** — layar stok dan riwayat tidak boleh error ketika `check_book_id` menunjuk baris yang sudah tidak ada. (Task 4)
5. **Impor dijalankan dua kali** — tidak boleh menggandakan 693 unit atau 69 jenis part. (Task 8)

---

## Struktur Berkas

**Dibuat:**

| berkas | tanggung jawab |
|---|---|
| `database/migrations/2026_12_24_000100_create_sparepart_types_table.php` | data induk jenis part |
| `database/migrations/2026_12_24_000200_create_sparepart_units_table.php` | unit fisik + status |
| `database/migrations/2026_12_24_000300_create_sparepart_unit_logs_table.php` | riwayat perpindahan status |
| `database/migrations/2026_12_24_000400_add_teknisi_role_to_users_table.php` | enum peran |
| `app/Models/SparepartType.php`, `SparepartUnit.php`, `SparepartUnitLog.php` | model |
| `app/Support/Sparepart/StatusUnit.php` | satu-satunya sumber nama status, sebab, dan aturan perpindahan |
| `app/Support/Sparepart/StokQuery.php` | semua perhitungan stok |
| `app/Support/Sparepart/PembacaWorkbook.php` | membaca dua tata letak sheet menjadi baris seragam |
| `app/Http/Controllers/SparepartStokController.php` | layar admin/staff: stok, perlu dipesan, pesan, terima, keluar, batas |
| `app/Http/Controllers/SparepartAmbilController.php` | alur teknisi: ambil dan batal ambil |
| `app/Console/Commands/ImporStokSparepart.php` | perintah impor |
| `resources/views/sparepart/stok.blade.php`, `perlu-dipesan.blade.php`, `ambil.blade.php` | tampilan |
| `database/factories/SparepartTypeFactory.php`, `SparepartUnitFactory.php` | factory |
| `tests/Concerns/SeedsSparepartFixture.php` | fixture bersama |

**Diubah:** `app/Models/User.php` (tambah `canWriteStock()`), `app/Http/Middleware/DenyViewerWrites.php` (sadar-wilayah), `app/Http/Controllers/UserManagementController.php` (validasi peran, baris 84 dan 111), `routes/web.php`, `app/Http/Controllers/WorkorderController.php` (`update()`), `resources/views/workorder/edit.blade.php`, `tests/Feature/RoleAccessTest.php`, `tests/Feature/DenyViewerWritesTest.php`.

---

## Task 1: Fondasi data

**Files:**
- Create: tiga migration `2026_12_24_0001..0003`, tiga model, `app/Support/Sparepart/StatusUnit.php`, dua factory, `tests/Concerns/SeedsSparepartFixture.php`
- Test: `tests/Feature/SparepartStatusTest.php`, `tests/Feature/SparepartFixtureTest.php`

**Interfaces:**
- Produces:
  - `StatusUnit::DIPESAN = 'dipesan'`, `BATAL = 'batal'`, `DI_LEMARI = 'di_lemari'`, `KELUAR = 'keluar'`
  - `StatusUnit::SEBAB_DIPAKAI = 'dipakai'`, `SEBAB_HILANG = 'hilang'`, `SEBAB_RUSAK = 'rusak'`, `SEBAB_DIKEMBALIKAN = 'dikembalikan'`
  - `StatusUnit::semua(): array`, `StatusUnit::sebabKeluar(): array`, `StatusUnit::bolehPindah(string $dari, string $ke): bool`
  - `SparepartType` → tabel `sparepart_types`, fillable: `nama`, `brand_id`, `model_cocok`, `berseri`, `batas_minimum`
  - `SparepartUnit` → tabel `sparepart_units`, fillable: `sparepart_type_id`, `serial`, `status`, `sebab_keluar`, `check_book_id`, `keterangan`, `diambil_oleh`, `diambil_pada`, `masuk_pada`
  - `SparepartUnitLog` → tabel `sparepart_unit_logs`, fillable: `sparepart_unit_id`, `dari_status`, `ke_status`, `sebab`, `keterangan`, `user_id`
  - trait `SeedsSparepartFixture` dengan `seedSparepartFixture(): void` dan properti `$jenis` / `$unit` berisi id per label

- [ ] **Step 1: Tulis test aturan perpindahan status**

```php
public function test_perpindahan_status_yang_diizinkan()
{
    $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::DIPESAN, StatusUnit::DI_LEMARI));
    $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::DIPESAN, StatusUnit::BATAL));
    $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::DI_LEMARI, StatusUnit::KELUAR));
    $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::KELUAR, StatusUnit::DI_LEMARI));
}

public function test_perpindahan_status_yang_ditolak()
{
    $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::DIPESAN, StatusUnit::KELUAR));
    $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::BATAL, StatusUnit::DI_LEMARI));
    $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::DI_LEMARI, StatusUnit::DIPESAN));
    $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::KELUAR, StatusUnit::BATAL));
}
```

`dipesan → keluar` ditolak karena barang yang belum datang tidak bisa diambil. `keluar → di_lemari` hanya untuk pembatalan pengambilan; Task 4 yang membatasi sebabnya ke `dipakai`.

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter SparepartStatusTest`
Expected: FAIL, `Class "App\Support\Sparepart\StatusUnit" not found`

- [ ] **Step 3: Tulis `StatusUnit` di `app/Support/Sparepart/StatusUnit.php`**

Konstanta di atas, plus peta perpindahan sebagai array konstan `dari => [ke, ...]`. Tanpa dependensi apa pun — kelas ini harus bisa diuji tanpa database.

- [ ] **Step 4: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter SparepartStatusTest`
Expected: PASS

- [ ] **Step 5: Tulis tiga migration**

`sparepart_types`: `id`, `nama` (string 150), `brand_id` (unsignedBigInteger nullable), `model_cocok` (string 50 nullable), `berseri` (boolean, default false), `batas_minimum` (unsignedInteger **nullable** — kosong berarti tidak usah ditandai), timestamps, `deleted_at`. Unique atas `nama`.

`sparepart_units`: `id`, `sparepart_type_id` (unsignedBigInteger, index), `serial` (string 100 nullable), `status` (string 20, index), `sebab_keluar` (string 20 nullable), `check_book_id` (unsignedBigInteger nullable, index), `keterangan` (text nullable), `diambil_oleh` (unsignedBigInteger nullable), `diambil_pada` (timestamp nullable), `masuk_pada` (date nullable), timestamps. Index gabungan `(sparepart_type_id, status)` — inilah yang dipakai tiap perhitungan stok.

`sparepart_unit_logs`: `id`, `sparepart_unit_id` (index), `dari_status` (string 20 nullable), `ke_status` (string 20), `sebab` (string 20 nullable), `keterangan` (text nullable), `user_id` (unsignedBigInteger nullable), `created_at`.

Tanpa foreign key constraint — ikuti pola tabel lama di repo ini, yang semuanya memakai index biasa. `check_book_id` sengaja tanpa constraint supaya Check Book yang hilang tidak menjatuhkan baris stok (Review Focus 4).

- [ ] **Step 6: Tulis tiga model dan dua factory**

Model memakai `$table`, `$fillable`, dan `$casts` (`berseri` => boolean, `diambil_pada` => datetime). `SparepartUnitLog` menyetel `public $timestamps = false` dan mengisi `created_at` sendiri. Relasi: `SparepartUnit::jenis()` belongsTo `SparepartType`, `SparepartType::unit()` hasMany `SparepartUnit`.

Factory menghasilkan nama part fiktif, `berseri` acak, `batas_minimum` null secara bawaan.

- [ ] **Step 7: Tulis `SeedsSparepartFixture` dan testnya**

Fixture yang dipakai semua task berikutnya. Isinya tetap dan kecil:

| label jenis | berseri | batas | unit | keadaan yang diwakili |
|---|---|---|---|---|
| `mainboard_z2c` | ya | 2 | 3 × `di_lemari` (serial `S1`,`S2`,`S3`), 1 × `keluar/dipakai` | berseri, aman di atas batas |
| `kabel_lcd` | tidak | 1 | 2 × `di_lemari` | tak berseri, aman di atas batas |
| `baterai_fst` | tidak | 3 | 1 × `di_lemari`, 2 × `dipesan` | menipis, **tapi sudah dipesan** |
| `motor_sendun` | tidak | 1 | 0 unit | menipis dan belum dipesan |
| `roda_tumtec` | tidak | null | 1 × `di_lemari` | batas kosong, tidak pernah menipis |

Lima jenis ini dipilih supaya tiap cabang saringan "perlu dipesan" punya tepat
satu wakil, dan tiap test bisa menyebut alasan pengecualiannya tanpa ambigu.

`SparepartFixtureTest` memastikan jumlah baris per status sesuai tabel di atas, supaya fixture yang rusak ketahuan di satu tempat, bukan di sepuluh test lain.

- [ ] **Step 8: Jalankan seluruh test sparepart dan suite penuh**

Run: `vendor/bin/phpunit --filter Sparepart`
Expected: PASS

Run: `vendor/bin/phpunit`
Expected: 5 kegagalan lama saja (ExampleTest, 2× ProductRegistryIntegrityTest, 2× ProductWriteMappingTest). Laporkan apa pun di luar itu.

- [ ] **Step 9: Commit**

```bash
git add -- database/migrations/2026_12_24_0001*.php database/migrations/2026_12_24_0002*.php database/migrations/2026_12_24_0003*.php app/Models/Sparepart*.php app/Support/Sparepart/StatusUnit.php database/factories/Sparepart*.php tests/Concerns/SeedsSparepartFixture.php tests/Feature/SparepartStatusTest.php tests/Feature/SparepartFixtureTest.php
git commit -m "feat(stok): tabel, model, dan aturan status unit sparepart" -- database/migrations app/Models app/Support/Sparepart database/factories tests/Concerns tests/Feature
```

---

## Task 2: Peran teknisi dan penjagaan sadar-wilayah

Dikerjakan sebelum route tulis mana pun ada, supaya tidak ada satu jam pun ketika jalur stok terbuka. `DenyViewerWritesTest` menguji middleware langsung lewat `Request::create()` tanpa route terdaftar, jadi task ini bisa lulus penuh sendirian.

**Files:**
- Create: `database/migrations/2026_12_24_000400_add_teknisi_role_to_users_table.php`
- Modify: `app/Models/User.php`, `app/Http/Middleware/DenyViewerWrites.php`, `app/Http/Controllers/UserManagementController.php`
- Test: `tests/Feature/DenyViewerWritesTest.php`, `tests/Feature/RoleAccessTest.php`

**Interfaces:**
- Consumes: tidak ada
- Produces:
  - `User::canWriteStock(): bool` — true untuk `administrator`, `staff`, `teknisi`
  - `DenyViewerWrites::$wilayahTeknisi` — pola route yang boleh ditulis teknisi: `['sparepart/ambil', 'sparepart/ambil/*']`
  - `User::canModifyData()` **tidak berubah**

- [ ] **Step 1: Tulis test middleware**

```php
/** @test */
public function teknisi_boleh_menulis_hanya_di_jalur_ambil_sparepart()
{
    $this->assertSame(200, $this->status('POST', '/sparepart/ambil', 'teknisi'));
    $this->assertSame(200, $this->status('DELETE', '/sparepart/ambil/7', 'teknisi'));
}

/** @test */
public function teknisi_ditolak_di_seluruh_jalur_tulis_lain()
{
    $jalurTerlarang = [
        ['POST', '/checkbook'], ['PUT', '/checkbook/1'], ['DELETE', '/checkbook/1'],
        ['PUT', '/workorder/1'], ['POST', '/product'], ['POST', '/importproduct'],
        ['POST', '/brand'], ['DELETE', '/officer/1'],
        ['POST', '/sparepart/terima'], ['POST', '/sparepart/pesan'],
        ['POST', '/sparepart/keluar'], ['PUT', '/sparepart/jenis/3/batas'],
    ];

    foreach ($jalurTerlarang as list($method, $uri)) {
        $this->assertSame(403, $this->status($method, $uri, 'teknisi'), "$method $uri seharusnya ditolak");
    }
}

/** @test */
public function viewer_tetap_ditolak_di_jalur_ambil_sparepart()
{
    $this->assertSame(403, $this->status('POST', '/sparepart/ambil', 'viewer'));
}
```

Empat baris terakhir `$jalurTerlarang` adalah intinya: teknisi harus ditolak di jalur stok yang bukan miliknya, bukan hanya di luar stok.

- [ ] **Step 2: Tulis test peran**

Di `RoleAccessTest`, ganti `$unknown = $this->makeUser('teknisi')` menjadi peran yang benar-benar tak dikenal (`'kurir'`) supaya test itu tetap menguji apa yang dinyatakan namanya, lalu tambahkan:

```php
/** @test */
public function teknisi_tidak_boleh_mengubah_data_umum_tapi_boleh_menulis_stok()
{
    $teknisi = $this->makeUser('teknisi');
    $this->assertFalse($teknisi->canModifyData());
    $this->assertTrue($teknisi->canWriteStock());

    $this->assertTrue($this->makeUser('administrator')->canWriteStock());
    $this->assertTrue($this->makeUser('staff')->canWriteStock());
    $this->assertFalse($this->makeUser('viewer')->canWriteStock());
    $this->assertFalse($this->makeUser('kurir')->canWriteStock());
}
```

- [ ] **Step 3: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter "DenyViewerWritesTest|RoleAccessTest"`
Expected: FAIL, `Call to undefined method App\Models\User::canWriteStock()`

- [ ] **Step 4: Tulis migration enum**

Salin bentuk `database/migrations/2026_12_08_000001_add_staff_role_to_users_table.php` persis: `ALTER TABLE users MODIFY COLUMN role ENUM(...)` dengan penjaga `DB::getDriverName() === 'mysql'`, dan `down()` yang mengembalikan baris `teknisi` menjadi `viewer` sebelum mempersempit enum.

- [ ] **Step 5: Tambah `canWriteStock()` di `app/Models/User.php`**

Daftar putih seperti `canModifyData()`, dengan komentar yang menyebut kenapa teknisi tidak boleh masuk ke `canModifyData()`.

- [ ] **Step 6: Buat `DenyViewerWrites` sadar-wilayah**

Ganti satu baris `! Auth::user()->canModifyData()` dengan panggilan ke method baru `bolehMenulis(User $user, Request $request): bool`, yang mengembalikan true bila `canModifyData()` true, atau bila `$request->is(...$this->wilayahTeknisi)` dan `$user->canWriteStock()` true. Pertahankan komentar daftar-putih yang sudah ada dan tambahkan kenapa wilayahnya sempit.

- [ ] **Step 7: Perluas validasi peran di `UserManagementController`**

`in:administrator,staff,viewer` di baris 84 dan 111 menjadi `in:administrator,staff,teknisi,viewer`.

- [ ] **Step 8: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter "DenyViewerWritesTest|RoleAccessTest"`
Expected: PASS

- [ ] **Step 9: Commit**

```bash
git add -- database/migrations/2026_12_24_000400_add_teknisi_role_to_users_table.php app/Models/User.php app/Http/Middleware/DenyViewerWrites.php app/Http/Controllers/UserManagementController.php tests/Feature/DenyViewerWritesTest.php tests/Feature/RoleAccessTest.php
git commit -m "feat(stok): peran teknisi dengan penjagaan tulis sadar-wilayah" -- database/migrations app/Models app/Http tests/Feature
```

---

## Task 3: Perhitungan stok dan daftar stok

**Files:**
- Create: `app/Support/Sparepart/StokQuery.php`, `app/Http/Controllers/SparepartStokController.php`, `resources/views/sparepart/stok.blade.php`, `resources/views/sparepart/perlu-dipesan.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/SparepartStokQueryTest.php`

**Interfaces:**
- Consumes: `StatusUnit`, model Task 1, trait `SeedsSparepartFixture`
- Produces:
  - `StokQuery::ringkasan(): \Illuminate\Support\Collection` — satu baris per jenis dengan atribut `id`, `nama`, `brand`, `model_cocok`, `berseri`, `batas_minimum`, `sisa`, `dipesan`, `menipis` (bool)
  - `StokQuery::sisaDiLemari(int $jenisId): int`
  - `StokQuery::perluDipesan(): \Illuminate\Support\Collection` — bagian dari `ringkasan()` yang `menipis` dan `dipesan === 0`
  - Route bernama `sparepart.stok` (GET `sparepart/stok`) dan `sparepart.perlu-dipesan` (GET `sparepart/perlu-dipesan`)

- [ ] **Step 1: Tulis test perhitungan**

```php
public function test_sisa_hanya_menghitung_unit_di_lemari()
{
    $this->assertSame(3, StokQuery::sisaDiLemari($this->jenis['mainboard_z2c']));
    $this->assertSame(1, StokQuery::sisaDiLemari($this->jenis['baterai_fst']));
    $this->assertSame(0, StokQuery::sisaDiLemari($this->jenis['motor_sendun']));
}

public function test_ringkasan_memisahkan_sisa_dari_yang_sedang_dipesan()
{
    $baris = StokQuery::ringkasan()->keyBy('id')[$this->jenis['baterai_fst']];
    $this->assertSame(1, $baris->sisa);
    $this->assertSame(2, $baris->dipesan);
}

public function test_jenis_tanpa_unit_tetap_muncul_dengan_sisa_nol()
{
    $this->assertTrue(StokQuery::ringkasan()->contains('id', $this->jenis['motor_sendun']));
}

public function test_batas_minimum_kosong_tidak_pernah_dianggap_menipis()
{
    $baris = StokQuery::ringkasan()->keyBy('id')[$this->jenis['roda_tumtec']];
    $this->assertNull($baris->batas_minimum);
    $this->assertFalse($baris->menipis);
}

public function test_perlu_dipesan_hanya_memuat_yang_menipis_dan_belum_dipesan()
{
    $hasil = StokQuery::perluDipesan()->pluck('id')->all();

    $this->assertContains($this->jenis['motor_sendun'], $hasil);          // menipis, belum dipesan
    $this->assertNotContains($this->jenis['baterai_fst'], $hasil);        // menipis, tapi sudah dipesan
    $this->assertNotContains($this->jenis['kabel_lcd'], $hasil);          // sisa 2 di atas batas 1
    $this->assertNotContains($this->jenis['roda_tumtec'], $hasil);        // batas kosong
}
```

Test keempat adalah Review Focus 2: `roda_tumtec` punya sisa 1 dan batas `NULL`. Memperlakukan `NULL` sebagai 0 akan membuat seluruh 69 jenis part tampil menipis, dan daftar "perlu dipesan" jadi tidak berarti. Test kelima memisahkan tiga alasan pengecualian yang berbeda, satu per baris, supaya kegagalannya langsung menunjuk cabang mana yang salah.

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter SparepartStokQueryTest`
Expected: FAIL, `Class "App\Support\Sparepart\StokQuery" not found`

- [ ] **Step 3: Tulis `StokQuery`**

Satu query agregat: `sparepart_types` LEFT JOIN `sparepart_units`, dengan `SUM(CASE WHEN status = 'di_lemari' THEN 1 ELSE 0 END)` dan pasangannya untuk `dipesan`, dikelompokkan per jenis. Jangan N+1 per jenis. `menipis` dihitung di PHP: `batas_minimum !== null && sisa <= batas_minimum`.

- [ ] **Step 4: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter SparepartStokQueryTest`
Expected: PASS

- [ ] **Step 5: Tulis controller dan dua view**

`SparepartStokController::stok()` dan `::perluDipesan()` meneruskan `StokQuery` ke view. 69 baris tidak butuh DataTables server-side — render biasa dengan DataTables sisi klien untuk urut dan cari, mengikuti pola view lain di repo. Baris menipis diberi penanda visual.

Route: dua GET dengan middleware `auth` saja — semua peran boleh melihat stok.

- [ ] **Step 6: Commit**

```bash
git add -- app/Support/Sparepart/StokQuery.php app/Http/Controllers/SparepartStokController.php resources/views/sparepart routes/web.php tests/Feature/SparepartStokQueryTest.php
git commit -m "feat(stok): perhitungan stok dan layar daftar stok" -- app resources routes tests
```

---

## Task 4: Ambil part (alur teknisi)

**Files:**
- Create: `app/Http/Controllers/SparepartAmbilController.php`, `resources/views/sparepart/ambil.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/SparepartAmbilTest.php`

**Interfaces:**
- Consumes: `StatusUnit`, `StokQuery`, `User::canWriteStock()`, pola route `sparepart/ambil` dari Task 2
- Produces:
  - `SparepartAmbilController::unitDikerjakan(): \Illuminate\Support\Collection` — Check Book berstatus `repair_status_id` 1, 2, 3 dengan CBID, merek, model, nomor seri unit, nama pelanggan
  - POST `sparepart/ambil` (nama `sparepart.ambil.simpan`) menerima `sparepart_type_id`, `sparepart_unit_id` (wajib untuk jenis berseri), `check_book_id` (boleh kosong), `keterangan` (wajib bila `check_book_id` kosong)
  - DELETE `sparepart/ambil/{unitId}` (nama `sparepart.ambil.batal`)

- [ ] **Step 1: Tulis test alur ambil**

```php
public function test_teknisi_mengambil_part_tak_berseri_untuk_check_book()
public function test_jenis_berseri_wajib_menyebut_unit_mana()
public function test_pengambilan_tanpa_check_book_wajib_memberi_keterangan()
public function test_pengambilan_mengurangi_sisa_dan_menulis_riwayat()
public function test_unit_yang_sudah_keluar_tidak_bisa_diambil_lagi()
public function test_teknisi_hanya_boleh_membatalkan_pengambilannya_sendiri()
public function test_pembatalan_mengembalikan_unit_ke_lemari_dan_menulis_riwayat()
public function test_pembatalan_ditolak_bila_check_book_sudah_selesai_diperbaiki()
public function test_daftar_stok_tetap_tampil_saat_check_book_pengambilan_sudah_tidak_ada()
```

Asersi yang mengikat:
- setelah satu pengambilan `kabel_lcd`, `StokQuery::sisaDiLemari($this->jenis['kabel_lcd'])` turun dari 2 ke 1
- `sparepart_unit_logs` bertambah tepat satu baris dengan `dari_status = 'di_lemari'`, `ke_status = 'keluar'`, `sebab = 'dipakai'`
- mengambil unit `S1` dua kali: panggilan kedua membalas 409 dan jumlah baris log tetap satu (Review Focus 1)
- `check_book_id` diisi id yang tidak ada di `check_books`, lalu `GET sparepart/stok` membalas 200 (Review Focus 4)

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter SparepartAmbilTest`
Expected: FAIL, route `sparepart.ambil.simpan` tidak terdaftar

- [ ] **Step 3: Implementasi controller**

Pengambilan dibungkus transaksi dengan `lockForUpdate()` atas baris unit, dan hanya berhasil bila status saat dikunci masih `di_lemari` — inilah yang membuat pengambilan bersamaan aman. Status gagal: 409 dengan pesan Indonesia yang menyebut unit mana.

Jenis tak berseri: pilih unit `di_lemari` mana pun milik jenis itu. Jenis berseri: `sparepart_unit_id` wajib dan harus milik jenis yang disebut.

Pembatalan: hanya unit berstatus `keluar` dengan `sebab_keluar = 'dipakai'`; teknisi dibatasi `diambil_oleh = Auth::id()` dan Check Book-nya masih berstatus 1, 2, atau 3; staff dan administrator bebas.

Setiap perubahan status menulis satu baris `sparepart_unit_logs` di dalam transaksi yang sama.

- [ ] **Step 4: Tulis view dua langkah**

Satu halaman, dua panel, Bootstrap 4.6, ditata untuk layar sempit lebih dulu. Panel 1 daftar unit yang dikerjakan plus tombol "Bukan untuk unit pelanggan" yang membuka isian keterangan. Panel 2 daftar jenis part dengan sisa, diurut agar `model_cocok` yang sama dengan unit terpilih muncul lebih dulu.

- [ ] **Step 5: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter SparepartAmbilTest`
Expected: PASS

- [ ] **Step 6: Commit**

```bash
git add -- app/Http/Controllers/SparepartAmbilController.php resources/views/sparepart/ambil.blade.php routes/web.php tests/Feature/SparepartAmbilTest.php
git commit -m "feat(stok): layar ambil part untuk teknisi" -- app resources routes tests
```

---

## Task 5: Pesan, batal pesan, dan terima barang

**Files:**
- Modify: `app/Http/Controllers/SparepartStokController.php`, `resources/views/sparepart/perlu-dipesan.blade.php`, `routes/web.php`
- Test: `tests/Feature/SparepartPesanTerimaTest.php`

**Interfaces:**
- Consumes: `StatusUnit`, `StokQuery`, controller Task 3
- Produces:
  - POST `sparepart/pesan` — `sparepart_type_id`, `jumlah`; membuat `jumlah` baris berstatus `dipesan`
  - DELETE `sparepart/pesan` — `sparepart_type_id`, `jumlah`; memindahkan `jumlah` baris `dipesan` tertua ke `batal`
  - POST `sparepart/terima` — `sparepart_type_id`, `jumlah`, `serial[]` (wajib dan sepanjang `jumlah` untuk jenis berseri), `sisa_pesanan` (`dipesan` atau `batal`)
  - PUT `sparepart/jenis/{id}/batas` — `batas_minimum` (nullable), **hanya administrator**

- [ ] **Step 1: Tulis test**

```php
public function test_menandai_dipesan_membuat_baris_berstatus_dipesan()
public function test_batal_pesan_memindahkan_baris_tertua_ke_batal()
public function test_terima_barang_mengubah_baris_dipesan_menjadi_di_lemari()
public function test_terima_barang_tanpa_pesanan_membuat_baris_baru()
public function test_terima_sebagian_menyisakan_pesanan_sesuai_pilihan_admin()
public function test_jenis_berseri_wajib_mengisi_nomor_seri_sebanyak_jumlah()
public function test_nomor_seri_ganda_ditolak()
public function test_batas_minimum_hanya_boleh_diubah_administrator()
public function test_perlu_dipesan_membisu_setelah_ditandai_dipesan_dan_kembali_setelah_dibatalkan()
```

Asersi yang mengikat:
- `test_nomor_seri_ganda_ditolak`: menerima `mainboard_z2c` dengan serial `S1` (sudah ada di fixture) membalas 422 dan tidak menambah baris (Review Focus 3)
- `test_terima_sebagian...`: 2 dipesan, 1 datang, `sisa_pesanan = 'batal'` → 1 `di_lemari`, 1 `batal`, 0 `dipesan`
- test terakhir memastikan saringan Task 3 benar-benar bisa dibungkam dan dibuka lagi — bukan dibungkam selamanya

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter SparepartPesanTerimaTest`
Expected: FAIL, route tidak terdaftar

- [ ] **Step 3: Implementasi**

Semua aksi dalam transaksi, masing-masing menulis satu baris log per unit yang berpindah. Nomor seri unik divalidasi terhadap `sparepart_units` yang berstatus selain `batal`, bukan unique index di database — unit `batal` boleh berbagi serial dengan unit yang kemudian benar-benar datang.

Route `sparepart/jenis/{id}/batas` memakai `middleware(['auth', 'role:administrator'])`. Ini pemakaian pertama `role:` pada route tulis di repo ini; `DenyViewerWrites` meloloskan staff, jadi `role:` yang menahannya.

- [ ] **Step 4: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter SparepartPesanTerimaTest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add -- app/Http/Controllers/SparepartStokController.php resources/views/sparepart routes/web.php tests/Feature/SparepartPesanTerimaTest.php
git commit -m "feat(stok): pemesanan, pembatalan pesanan, dan penerimaan barang" -- app resources routes tests
```

---

## Task 6: Catat keluar bukan karena perbaikan

**Files:**
- Modify: `app/Http/Controllers/SparepartStokController.php`, `resources/views/sparepart/stok.blade.php`, `routes/web.php`
- Test: `tests/Feature/SparepartKeluarTest.php`

**Interfaces:**
- Consumes: `StatusUnit::sebabKeluar()`, controller Task 3
- Produces: POST `sparepart/keluar` — `sparepart_unit_id`, `sebab` (`hilang`, `rusak`, atau `dikembalikan`), `keterangan` (wajib)

- [ ] **Step 1: Tulis test**

```php
public function test_unit_hilang_keluar_dari_hitungan_stok()
public function test_sebab_dipakai_ditolak_di_jalur_ini()
public function test_keterangan_wajib_diisi()
public function test_unit_yang_belum_datang_tidak_bisa_dinyatakan_hilang()
public function test_pengeluaran_ini_tidak_bisa_dibatalkan_lewat_batal_ambil()
```

`test_sebab_dipakai_ditolak_di_jalur_ini` menjaga satu-satunya pintu `dipakai` tetap di Task 4, supaya pengambilan tanpa pencatatan siapa dan untuk unit apa tidak mungkin lewat sini. Test terakhir mengikat pembatasan `sebab_keluar = 'dipakai'` di Task 4.

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter SparepartKeluarTest`
Expected: FAIL, route tidak terdaftar

- [ ] **Step 3: Implementasi dan tambahkan aksinya ke layar stok**

- [ ] **Step 4: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter SparepartKeluarTest`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add -- app/Http/Controllers/SparepartStokController.php resources/views/sparepart/stok.blade.php routes/web.php tests/Feature/SparepartKeluarTest.php
git commit -m "feat(stok): pencatatan part hilang, rusak, dan dikembalikan" -- app resources routes tests
```

---

## Task 7: Sambungan ke Work Order

**Files:**
- Modify: `app/Http/Controllers/WorkorderController.php`, `resources/views/workorder/edit.blade.php`
- Test: `tests/Feature/WorkorderPartSyncTest.php`

**Interfaces:**
- Consumes: `SparepartUnit`, `SparepartType`, `CheckBook`
- Produces: `WorkorderController::namaPartDariStok(int $checkBookId): array` — sampai empat nama part, urut waktu pengambilan

- [ ] **Step 1: Tulis test**

```php
public function test_nama_part_disalin_dari_stok_saat_work_order_disimpan()
public function test_harga_part_tetap_dari_input_admin()
public function test_part_kelima_tidak_masuk_slot_dan_memberi_pemberitahuan()
public function test_work_order_tanpa_pengambilan_part_tidak_menimpa_nama_lama()
public function test_pencarian_grid_work_order_masih_menemukan_nama_part_yang_disalin()
```

Asersi yang mengikat:
- setelah `PUT /workorder/{id}`, `work_orders.part_1_name` sama dengan nama jenis part yang diambil, sedangkan `part_1_price` sama dengan nilai yang dikirim admin
- lima pengambilan pada satu Check Book: `part_1..4_name` terisi, respons membawa pemberitahuan, dan unit kelima tetap berstatus `keluar` di stok
- Work Order lama tanpa pengambilan: `part_1_name` yang sudah ada tidak berubah — inilah yang melindungi 788 baris lama
- `POST /workorderlist` dengan `search[value]` berisi nama part menemukan barisnya, membuktikan nilainya benar-benar tersimpan di kolom dan bukan turunan

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter WorkorderPartSyncTest`
Expected: FAIL

- [ ] **Step 3: Implementasi di `WorkorderController::update()`**

Setelah `$wo->part_N_name` diisi dari request (baris 220-229), timpa nama dari stok bila Check Book punya pengambilan. Jangan sentuh `part_N_price`, `total_parts`, atau `grand_total`. Jangan ubah `resources/views/pdf/workorder.blade.php`: syarat `part_N_price != ''` di baris 267 tetap benar karena harga tetap diketik admin.

- [ ] **Step 4: Kunci input nama part di form edit**

Empat input nama menjadi `readonly` saat Check Book-nya punya pengambilan, dengan keterangan dari mana nilainya datang. Harga tetap bisa diketik.

- [ ] **Step 5: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter "WorkorderPartSyncTest|Workorder"`
Expected: PASS

- [ ] **Step 6: Commit**

```bash
git add -- app/Http/Controllers/WorkorderController.php resources/views/workorder/edit.blade.php tests/Feature/WorkorderPartSyncTest.php
git commit -m "feat(stok): nama part Work Order disalin dari catatan stok" -- app resources tests
```

---

## Task 8: Impor dari dua workbook Excel

**Files:**
- Create: `app/Support/Sparepart/PembacaWorkbook.php`, `app/Console/Commands/ImporStokSparepart.php`
- Modify: `.gitignore` (folder berkas sumber)
- Test: `tests/Feature/SparepartImporTest.php`

**Interfaces:**
- Consumes: semua model dan `StatusUnit`
- Produces:
  - `PembacaWorkbook::baca(string $path, string $sheet, string $kolomStatus): array` — baris seragam dengan kunci `status`, `nama_jenis`, `serial`, `wo_no`, `serial_unit`, `pelanggan`
  - Perintah `php artisan stok:impor {--coba-dulu} {--berkas=*}`

- [ ] **Step 1: Siapkan berkas sumber**

Salin kedua workbook ke `storage/app/impor-stok/` dan tambahkan `storage/app/impor-stok/` ke `.gitignore`. Berkas aslinya ada di folder Unduhan pengguna dan tidak ada di repositori.

Untuk test, buat dua workbook kecil buatan sendiri di `tests/fixtures/stok/` yang meniru kedua tata letak — jangan pakai berkas nyata, karena isinya nama pelanggan sungguhan.

- [ ] **Step 2: Tulis test**

```php
public function test_baris_label_menjadi_jenis_part_bukan_unit()
public function test_baris_stock_menjadi_unit_di_lemari()
public function test_baris_used_menjadi_unit_keluar_dengan_sebab_dipakai()
public function test_pencocokan_memakai_nomor_wo_bila_wo_itu_ada()
public function test_pencocokan_memakai_nomor_seri_unit_bila_check_book_hanya_satu()
public function test_unit_dengan_banyak_check_book_dilaporkan_tanpa_sambungan()
public function test_spasi_dan_pemisah_baris_di_ujung_tidak_menggandakan_jenis_part()
public function test_mode_coba_dulu_tidak_menulis_apa_pun()
public function test_impor_kedua_kali_tidak_menggandakan_data()
```

Asersi yang mengikat:
- `test_spasi_dan_pemisah_baris...`: dua baris dengan nama `"Mainboard Z2C"` dan `"Mainboard Z2C\r"` menghasilkan **satu** `sparepart_types`
- `test_mode_coba_dulu...`: jumlah baris di ketiga tabel tidak berubah, dan keluaran perintah menyebut berapa yang akan dibuat
- `test_impor_kedua_kali...`: jalankan perintah dua kali, jumlah `sparepart_types` dan `sparepart_units` sama persis setelah yang kedua (Review Focus 5)
- `test_unit_dengan_banyak_check_book...`: unit dengan dua Check Book diimpor sebagai `keluar/dipakai` dengan `check_book_id` null dan muncul di laporan akhir

- [ ] **Step 3: Jalankan dan pastikan gagal**

Run: `vendor/bin/phpunit --filter SparepartImporTest`
Expected: FAIL, perintah `stok:impor` tidak dikenal

- [ ] **Step 4: Tulis `PembacaWorkbook`**

Kolom status berbeda per workbook: Sumitomo memakai J di sheet `Mainboard` dan G di `Sp Z2C`, `Sp Z1C`, `Sp T400S`, `Sp Accessories`; Sendun/Tumtec memakai H di `SP Sendun` dan `SP Tumtec`. Peta sheet-ke-kolom ini konstanta di kelas tersebut, satu tempat.

Hanya baris berstatus `Stock`, `Used`, dan `Label` yang diambil. Pada baris `Label`, nama jenis part ada di kolom Customer. Normalkan setiap nilai teks dengan cara yang sama seperti `CheckbookFilter`: ganti CR, LF, TAB dengan spasi lalu `trim`.

- [ ] **Step 5: Tulis perintah impor**

Idempoten lewat pencocokan alami, bukan penanda: jenis part dicocokkan dengan `nama` yang sudah dinormalkan; unit berseri dengan `(sparepart_type_id, serial)`; unit tak berseri dengan menghitung berapa yang sudah ada per jenis per status dan hanya membuat kekurangannya.

Pencocokan Check Book berurutan: nomor WO di `work_orders` lebih dulu, lalu nomor seri unit bila `check_books` untuk unit itu tepat satu, selebihnya `check_book_id` null. Semua yang tidak tersambung dicetak sebagai daftar kerja di akhir, bukan sebagai kegagalan.

`--coba-dulu` membungkus seluruh pekerjaan dalam transaksi yang di-rollback, lalu mencetak ringkasan yang sama.

- [ ] **Step 6: Jalankan dan pastikan lulus**

Run: `vendor/bin/phpunit --filter SparepartImporTest`
Expected: PASS

- [ ] **Step 7: Jalankan suite penuh**

Run: `vendor/bin/phpunit`
Expected: hanya 5 kegagalan lama. Laporkan apa pun di luar itu, dengan namanya.

- [ ] **Step 8: Commit**

```bash
git add -- app/Support/Sparepart/PembacaWorkbook.php app/Console/Commands/ImporStokSparepart.php tests/Feature/SparepartImporTest.php tests/fixtures/stok .gitignore
git commit -m "feat(stok): perintah impor dari dua workbook sparepart" -- app tests .gitignore
```

- [ ] **Step 9: Jalankan impor sungguhan dengan mode coba-dulu**

```bash
php artisan stok:impor --coba-dulu
```

Expected: ringkasan menyebut sekitar 69 jenis part, 693 unit `di_lemari`, 77 unit `keluar/dipakai`, dan daftar yang tidak tersambung ke Check Book. Laporkan angkanya apa adanya — kalau meleset dari harapan ini, itu temuan tentang data, bukan kegagalan yang harus ditutupi.

---

## Catatan untuk pelaksana

- Rancangan bagian 11 menyebut satu hal yang belum dipastikan: apakah teknisi punya jaringan di depan lemari. Task 4 menghasilkan layar yang mengandaikan ada. Kalau ternyata tidak, layar itu perlu dirancang ulang — jangan menebak-nebak solusi luring di tengah pelaksanaan, laporkan saja.
- Setiap task memakai `repairwo_db_test` yang dihapus bersih tiap jalannya. Satu proses saja pada satu waktu: verifikasi lewat browser dan suite test tidak boleh berjalan bersamaan.
