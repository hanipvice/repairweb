# Checkbook Filter Builder Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mengganti tiga filter tetap di halaman Check Book dengan pembangun filter multi-kondisi atas 26 kolom, yang hasilnya juga diikuti oleh Export.

**Architecture:** Satu registry kolom di server menjadi sumber tunggal untuk penyaringan, pengurutan, dan pencarian global — sekaligus whitelist. Penerjemah filter mengubah baris filter menjadi SQL yang sadar tipe (`STR_TO_DATE` untuk tanggal berbentuk teks, REGEXP + `CAST` untuk angka berbentuk teks). Satu query dasar bersama melayani grid dan Export, sehingga isi berkas tidak bisa menyimpang dari layar.

**Tech Stack:** Laravel 8.83, PHP 7.3.33, MySQL 5.7.44, PHPUnit 9.6, DataTables 1.10.x, Select2, Bootstrap 5, jQuery 3.6, maatwebsite/excel.

**Spec:** `docs/superpowers/specs/2026-12-23-checkbook-filter-builder-design.md` (commit `ed70501`)

## Global Constraints

- **PHP 7.3** — dilarang memakai properti bertipe (7.4+), `match`, operator nullsafe, dan argumen bernama. Return type pada method boleh.
- **Laravel 8** — pola `app/Models`, `app/Exports`, `database/factories`, `database/seeders` yang sudah ada diikuti.
- **MySQL wajib untuk test database.** SQLite tidak bisa dipakai: `STR_TO_DATE`, `REGEXP`, dan `CAST(... AS DECIMAL(15,2))` semuanya khas MySQL.
- **Nilai selalu lewat parameter binding.** Hanya ekspresi kolom yang boleh berasal dari registry. Tidak ada satu pun nilai dari browser yang digabung ke string SQL.
- **Batas 20 baris filter** per permintaan.
- **Debounce 300 ms** sejak ketikan terakhir sebelum permintaan dikirim.
- **Berkas PHP memakai CRLF.** Periksa dengan `file <path>` sebelum menambal lewat skrip; jangan mencampur akhiran baris dalam satu berkas.
- **`check_books` tidak punya baris soft-deleted dan `buildCheckbookListQuery()` tidak menyaring `deleted_at`.** Query dasar bersama **tidak boleh** menambahkan penyaring itu — menambahkannya mengubah perilaku yang ada.
- **Route tidak berubah**: `POST /checkbooklist` (name `checkbooklist`), `GET /checkbook/export` (name `checkbook.export`).
- **Nama berkas Export tetap** `Checkbook.xlsx`.
- Tabel `officers`, `customer_names`, dan `users` memuat data pribadi dan **tidak boleh** masuk seeder maupun fixture dengan nilai nyata. Fixture membuat officer fiktif sendiri.

## Review Focus

Lima kelas masukan yang tersirat di spec tetapi tidak diuji oleh task mana pun, paling mungkin menggigit pengguna lebih dulu. Masing-masing testnya sudah disisipkan ke task yang memiliki kodenya.

1. **Nilai `contain` yang memuat `%` atau `_`** — karakter wildcard LIKE. Pengguna mengetik `50%` dan mengharapkan pencocokan harfiah, bukan "apa saja". → Task 4.
2. **Pencarian global dan filter aktif bersamaan** — keduanya harus digabung AND, bukan saling menimpa. Mudah salah karena keduanya menulis ke query yang sama. → Task 9.
3. **Nilai kolom `list` yang tidak ada di daftar pilihan** — permintaan yang disusun manual. Harus menghasilkan nol baris, bukan error 500. → Task 9.
4. **Lebih dari 20 baris filter** — kelebihannya dibuang dan grid tetap jalan, bukan permintaan yang ditolak. → Task 9.
5. **Export tanpa filter apa pun** — harus tetap mengunduh seluruh baris persis seperti perilaku sekarang, bukan nol baris. → Task 10.

---

## Task 1: Pagar keselamatan database test

Hari ini `phpunit.xml` tidak menetapkan `DB_DATABASE`, jadi test apa pun yang menyentuh database memakai `repairwo_db` berisi 2.044 baris produksi. Belum ada bahaya aktif karena belum ada test yang memakai `RefreshDatabase` — tetapi test pertama yang memakainya akan menghapus data itu. Task ini harus selesai sebelum task lain mana pun.

**Files:**
- Modify: `phpunit.xml`

**Interfaces:**
- Consumes: —
- Produces: koneksi `mysql` yang menunjuk database `repairwo_db_test` selama test berjalan. Seluruh task berikutnya mengandalkan ini.

- [ ] **Step 1: Buat database test secara manual**

```bash
php -r 'require "vendor/autoload.php"; $a = require "bootstrap/app.php"; $a->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); DB::statement("CREATE DATABASE IF NOT EXISTS repairwo_db_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"); echo "ok\n";'
```

- [ ] **Step 2: Tulis test yang membuktikan pagarnya belum ada**

Create `tests/Feature/TestDatabaseIsolationTest.php`:

```php
public function test_test_suite_tidak_memakai_database_produksi()
{
    $this->assertNotSame(
        'repairwo_db',
        config('database.connections.mysql.database'),
        'Test berjalan di database produksi; RefreshDatabase akan menghapus data nyata.'
    );
}

public function test_database_test_memakai_mysql_bukan_sqlite()
{
    // STR_TO_DATE, REGEXP, dan CAST AS DECIMAL hanya ada di MySQL
    $this->assertSame('mysql', config('database.default'));
}
```

- [ ] **Step 3: Jalankan test, pastikan yang pertama GAGAL**

Run: `php artisan test --filter=TestDatabaseIsolationTest`
Expected: `test_test_suite_tidak_memakai_database_produksi` FAIL dengan pesan "Test berjalan di database produksi". Test kedua PASS.

- [ ] **Step 4: Tambahkan `DB_DATABASE` eksplisit ke `phpunit.xml`**

Di dalam blok `<php>`, ganti dua baris SQLite yang dikomentari dengan:

```xml
<server name="DB_CONNECTION" value="mysql"/>
<server name="DB_DATABASE" value="repairwo_db_test"/>
```

Nilainya ditetapkan di `phpunit.xml`, bukan di `.env.testing`, supaya tidak bergantung pada isi `.env` siapa pun.

- [ ] **Step 5: Jalankan test, pastikan keduanya LULUS**

Run: `php artisan test --filter=TestDatabaseIsolationTest`
Expected: 2 passed.

- [ ] **Step 6: Jalankan seluruh suite, pastikan tidak ada yang rusak**

Run: `php artisan test`
Expected: 320 test. Empat kegagalan yang sudah ada sebelumnya tetap ada (`ExampleTest` dan tiga `ProductRegistryIntegrityTest` soal `idbrand` Product20) — catat jumlah persisnya sebagai garis dasar untuk task berikutnya. Tidak boleh ada kegagalan baru.

- [ ] **Step 7: Commit**

```bash
git add phpunit.xml tests/Feature/TestDatabaseIsolationTest.php
git commit -m "test: pagar agar suite tidak pernah menyentuh database produksi"
```

---

## Task 2: Factory dan fixture Check Book

**Files:**
- Create: `database/factories/CheckBookFactory.php`
- Create: `database/factories/AllProductFactory.php`
- Create: `database/factories/OfficerFactory.php`
- Create: `tests/Concerns/SeedsCheckbookFixture.php`
- Test: `tests/Feature/CheckbookFixtureTest.php`

**Interfaces:**
- Consumes: koneksi test dari Task 1.
- Produces:
  - `App\Models\CheckBook::factory()`, `App\Models\AllProduct::factory()`, `App\Models\Officer::factory()`
  - trait `Tests\Concerns\SeedsCheckbookFixture` dengan tiga anggota yang dipakai seluruh test filter:
    - `protected function seedCheckbookFixture(): array` — membuat fixture, mengembalikan peta label => `checkbook_id`, mis. `['tanggal_lama' => 1, 'pic_kosong' => 4]`
    - `protected $ids` — hasil pemanggilan di atas, diisi pada `setUp()`
    - `protected function jalankanFilter(array $filters): array` — menerapkan `CheckbookFilter::apply()` ke `CheckbookQuery::base()` lalu mengembalikan larik `checkbook_id` yang lolos. Baru bisa bekerja setelah Task 4 dan Task 7; sampai saat itu badannya cukup melempar `LogicException`.

- [ ] **Step 1: Tulis test yang menggambarkan fixture yang dibutuhkan**

Create `tests/Feature/CheckbookFixtureTest.php` — pakai `RefreshDatabase`, seed `ReferenceDataSeeder`, lalu `seedCheckbookFixture()`:

```php
public function test_fixture_memuat_tanggal_yang_urutan_hurufnya_berlawanan_dengan_urutan_waktunya()
{
    $ids = $this->seedCheckbookFixture();
    $lama = CheckBook::where('checkbook_id', $ids['tanggal_lama'])->first();
    $baru = CheckBook::where('checkbook_id', $ids['tanggal_baru'])->first();

    $this->assertSame('28-Oct-2020', $lama->check_in_date);
    $this->assertSame('02-Apr-2024', $baru->check_in_date);
    // perangkapnya: secara huruf '02-Apr-2024' < '28-Oct-2020'
    $this->assertTrue($baru->check_in_date < $lama->check_in_date);
}

public function test_fixture_memuat_arc_count_yang_urutan_hurufnya_berlawanan()
{
    $ids = $this->seedCheckbookFixture();
    $this->assertSame('9',   CheckBook::where('checkbook_id', $ids['arc_9'])->first()->arccountsplicer);
    $this->assertSame('100', CheckBook::where('checkbook_id', $ids['arc_100'])->first()->arccountsplicer);
    $this->assertSame('n/a', CheckBook::where('checkbook_id', $ids['arc_bukan_angka'])->first()->arccountsplicer);
}

public function test_fixture_memuat_kolom_kosong_dan_officer_terhapus()
{
    $ids = $this->seedCheckbookFixture();
    $this->assertSame('', CheckBook::where('checkbook_id', $ids['pic_kosong'])->first()->pic_name);
    $this->assertSame(0,  CheckBook::where('checkbook_id', $ids['tanpa_payment_status'])->first()->payment_status_id);

    $cb = CheckBook::where('checkbook_id', $ids['officer_terhapus'])->first();
    $this->assertNotNull(Officer::withTrashed()->find($cb->received_by_id)->deleted_at);
}

public function test_fixture_memuat_officer_dua_posisi()
{
    $this->seedCheckbookFixture();
    $sales = Position::where('nama_jabatan', 'Sales')->first();
    $recv  = Position::where('nama_jabatan', 'Reciever, Preparer')->first();

    $this->assertGreaterThan(0, Officer::where('position_id', $sales->id)->count());
    $this->assertGreaterThan(0, Officer::where('position_id', $recv->id)->count());
}
```

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookFixtureTest`
Expected: FAIL — trait `SeedsCheckbookFixture` dan ketiga factory belum ada.

- [ ] **Step 3: Tulis ketiga factory**

- `CheckBookFactory::definition()` — isi default untuk seluruh kolom di `$fillable`; tanggal dalam format `d-M-Y` (mis. `15-Jun-2023`), `arccountsplicer` berupa digit sebagai string, kolom relasi menunjuk id acuan yang ada.
- `AllProductFactory::definition()` — perhatikan tiga kolom yang namanya memuat spasi: `'NAMA ITEM'`, `'Serial Number'`, `'Warranty Date'`.
- `OfficerFactory::definition()` — `staff_name` dan `staff_email` **fiktif** (gunakan Faker), `position_id` wajib diisi pemanggil.

Tambahkan `protected static $modelClass` / `newFactory()` sesuai kebutuhan agar `Model::factory()` menemukan factory-nya; `CheckBook` dan `AllProduct` sudah memakai `HasFactory`. Periksa `Officer` dan tambahkan trait itu bila belum ada.

- [ ] **Step 4: Tulis trait `SeedsCheckbookFixture`**

`seedCheckbookFixture(): array` membuat, dengan `checkbook_id` yang ditetapkan sendiri (jangan mengandalkan auto-increment):

| Label | Yang membuatnya khas |
|---|---|
| `tanggal_lama` | `check_in_date = '28-Oct-2020'` |
| `tanggal_baru` | `check_in_date = '02-Apr-2024'` |
| `tanggal_kosong` | `check_in_date = ''` |
| `arc_9` | `arccountsplicer = '9'` |
| `arc_100` | `arccountsplicer = '100'` |
| `arc_bukan_angka` | `arccountsplicer = 'n/a'` |
| `pic_budi` | `pic_name = 'Budi'` |
| `pic_lain` | `pic_name = 'Sari'` |
| `pic_kosong` | `pic_name = ''` |
| `tanpa_payment_status` | `payment_status_id = 0` |
| `officer_terhapus` | `received_by_id` menunjuk officer yang `deleted_at`-nya terisi |
| `mitra_persen` | MITRA di `allproduct` bernilai `'Diskon 50% Telkom'` |

Setiap baris punya baris `allproduct` sendiri. Status diambil dari `ReferenceDataSeeder`. Mengembalikan peta label → `checkbook_id`.

- [ ] **Step 5: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookFixtureTest`
Expected: 4 passed.

- [ ] **Step 6: Commit**

```bash
git add database/factories tests/Concerns tests/Feature/CheckbookFixtureTest.php
git commit -m "test: factory dan fixture deterministik untuk Check Book"
```

---

## Task 3: Registry kolom

**Files:**
- Create: `app/Support/Checkbook/ColumnRegistry.php`
- Test: `tests/Feature/CheckbookRegistryIntegrityTest.php`

**Interfaces:**
- Consumes: —
- Produces: `App\Support\Checkbook\ColumnRegistry` dengan method statis:

```php
public static function all(): array               // kunci => definisi
public static function has(string $key): bool
public static function type(string $key): string  // text|list|date|number
public static function sqlExpression(string $key): string
public static function searchExpression(string $key): string
public static function operators(string $key): array
public static function choices(string $key): array        // [] untuk tipe selain list
public static function searchableExpressions(): array     // untuk pencarian global
```

`choices()` mengembalikan nilai **yang benar-benar muncul di hasil join** — `DISTINCT` lewat query dasar, bukan `SELECT` dari tabel acuan yang disaring `deleted_at` (§7.2). Task ini memakai fixture dari Task 2.

> **RULING T3-A (2026-12-23, saat pelaksanaan) — batasan posisi officer DIHAPUS.**
> Teks semula membatasi `pstaff_name` dan `cbstaff_name` per posisi (`Reciever, Preparer` untuk Received By, `Sales` untuk Sales ACC). Itu berbenturan dengan aturan "nilai yang benar-benar muncul di hasil join" di kalimat sebelumnya, dan aturan itu yang menang. Diukur di produksi: 30 baris memakai Received By berposisi `Sales` dan 35 baris memakai Sales ACC berposisi `Reciever, Preparer` — masing-masing satu officer berbeda. Dengan batasan posisi, dua nama itu terlihat di grid tapi mustahil difilter, menyentuh 65 dari 2.044 baris. Ketidakcocokan itu sendiri kemungkinan besar galat entri, dan memfilter nama tersebut justru cara menemukannya; menyembunyikannya membuat masalah kualitas data tak terlihat. `create()` di controller **tetap** memisahkan officer per posisi — untuk entri data pemisahan itu benar, dan tidak boleh diselaraskan dengan yang ini.

Ke-26 kunci, label, ekspresi SQL, dan tipenya disalin dari tabel di §7.2 spec. `searchExpression()` mengembalikan `sqlExpression()` kecuali untuk `id`, yang mengembalikan `CAST(check_books.checkbook_id AS CHAR)` (§7.2). `operators()` mengikuti tabel §7.3.

- [ ] **Step 1: Tulis test keutuhan registry**

Create `tests/Feature/CheckbookRegistryIntegrityTest.php` — pakai `RefreshDatabase` dan trait `SeedsCheckbookFixture` (Task 2), karena test daftar pilihan di Step 1b menyentuh database. Ekspektasi **diambil dari view**, bukan dari registry, supaya tidak sekadar mengulang nilai yang diuji. Baca `resources/views/checkbook/index.blade.php`, buang komentar blade `{{-- --}}` dan baris JS berawalan `//`, lalu ambil nilai `data:` dari array `col`.

```php
public function test_setiap_kolom_data_di_view_punya_entri_registry()
{
    $pengecualian = ['Action', 'Export'];       // kontrol, bukan data
    foreach ($this->kolomDataDariView() as $key) {
        if (in_array($key, $pengecualian, true)) { continue; }
        $this->assertTrue(ColumnRegistry::has($key), "Kolom view '{$key}' tidak ada di registry");
    }
}

public function test_setiap_entri_registry_ada_di_view_kecuali_kolom_panel_details()
{
    $hanyaDiDetails = ['battery_sn', 'adaptors'];   // §7.2
    $kolomView = $this->kolomDataDariView();
    foreach (array_keys(ColumnRegistry::all()) as $key) {
        if (in_array($key, $hanyaDiDetails, true)) { continue; }
        $this->assertContains($key, $kolomView, "Entri registry '{$key}' tidak tampil di view");
    }
}

public function test_registry_menutup_seluruh_kolom_pencarian_global_yang_ada_sekarang()
{
    // 26 ekspresi di $searchableColumns, CheckbookController baris 536-562
    foreach ($this->ekspresiPencarianLama() as $expr) {
        $this->assertContains($expr, ColumnRegistry::searchableExpressions(), "Ekspresi pencarian '{$expr}' hilang");
    }
}

public function test_operator_sesuai_tipe_kolom()
{
    $this->assertContains('contain', ColumnRegistry::operators('mitra'));
    $this->assertNotContains('contain', ColumnRegistry::operators('check_in_date'));
    $this->assertNotContains('>=', ColumnRegistry::operators('mitra'));
    $this->assertContains('>=', ColumnRegistry::operators('arccountsplicer'));
    foreach (array_keys(ColumnRegistry::all()) as $key) {
        $this->assertContains('kosong', ColumnRegistry::operators($key));
        $this->assertContains('tidak kosong', ColumnRegistry::operators($key));
    }
}

public function test_hanya_cbid_yang_ekspresi_pencariannya_berbeda()
{
    $this->assertSame('CAST(check_books.checkbook_id AS CHAR)', ColumnRegistry::searchExpression('id'));
    foreach (array_keys(ColumnRegistry::all()) as $key) {
        if ($key === 'id') { continue; }
        $this->assertSame(ColumnRegistry::sqlExpression($key), ColumnRegistry::searchExpression($key));
    }
}
```

- [ ] **Step 1b: Tulis test daftar pilihan**

Tambahkan ke berkas test yang sama:

```php
public function test_setiap_nama_yang_tampil_di_grid_ada_di_daftar_pilihan()
{
    // §5.4: 510 baris memakai Received By yang sudah soft-deleted, 703 baris Sales ACC.
    // Nama yang terlihat di kolom harus bisa difilter.
    $this->seedCheckbookFixture();
    $terlihat = CheckbookQuery::base()->distinct()->pluck('offcb.staff_name')->filter()->all();
    foreach ($terlihat as $nama) {
        $this->assertContains($nama, ColumnRegistry::choices('pstaff_name'), "Nama '{$nama}' tampil di grid tetapi tidak ada di daftar filter");
    }
}

public function test_daftar_pilihan_memuat_officer_yang_sudah_soft_deleted()
{
    $ids = $this->seedCheckbookFixture();
    $cb = CheckBook::where('checkbook_id', $ids['officer_terhapus'])->first();
    $nama = Officer::withTrashed()->find($cb->received_by_id)->staff_name;

    $this->assertContains($nama, ColumnRegistry::choices('pstaff_name'));
}

// RULING T3-A: test ini DIBALIK. Semula ia menuntut dropdown dibatasi per
// posisi; sekarang ia menuntut officer yang hadir di kolom itu tetap bisa
// dipilih sekalipun posisinya "salah". Kasusnya dibangun di fixture, bukan
// mengandalkan data produksi.
public function test_officer_dengan_posisi_lain_tetap_bisa_dipilih()
{
    $this->seedCheckbookFixture();
    // fixture menaruh satu officer berposisi Sales di kolom Received By
    $this->assertContains(
        'OFFICER_SALES_DI_RECEIVED_BY',
        ColumnRegistry::choices('cbstaff_name'),
        'Nama yang tampak di grid wajib bisa difilter, apa pun posisinya'
    );
}

public function test_kolom_selain_list_tidak_punya_daftar_pilihan()
{
    $this->assertSame([], ColumnRegistry::choices('mitra'));
    $this->assertSame([], ColumnRegistry::choices('check_in_date'));
}
```

Catatan: **hanya kunci yang dicocokkan, bukan tipe.** Atribut `data-type` di `<th>` menandai Received By, Sales ACC, dan Repair Category sebagai `string` sedangkan registry menandainya `list`; menyamakan keduanya bukan bagian dari perubahan ini (§9.3).

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookRegistryIntegrityTest`
Expected: FAIL — kelas `ColumnRegistry` belum ada.

- [ ] **Step 3: Tulis `ColumnRegistry`**

Isi ke-26 entri dari tabel §7.2. Tiap entri memuat `label`, `expr`, `type`, dan untuk tipe `list` juga definisi sumber pilihannya.

`choices()` menjalankan `DISTINCT` atas ekspresi kolom lewat `CheckbookQuery::base()` (Task 7) — sampai task itu ada, cukup rangkai join yang dibutuhkan di dalam `choices()` dan rapikan di Task 7. Buang nilai kosong, urutkan menaik.

- [ ] **Step 4: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookRegistryIntegrityTest`
Expected: 9 passed.

- [ ] **Step 5: Commit**

```bash
git add app/Support/Checkbook/ColumnRegistry.php tests/Feature/CheckbookRegistryIntegrityTest.php
git commit -m "feat(checkbook): registry kolom sebagai sumber tunggal"
```

---

## Task 4: Penerjemah filter — teks dan daftar

**Files:**
- Create: `app/Support/Checkbook/CheckbookFilter.php`
- Test: `tests/Feature/CheckbookFilterTextTest.php`

**Interfaces:**
- Consumes: `ColumnRegistry` (Task 3), fixture (Task 2).
- Produces: `App\Support\Checkbook\CheckbookFilter` dengan:

```php
public static function sanitize($raw): array                      // buang baris cacat, batasi 20
public static function apply($query, array $filters): void        // terapkan ke query builder
```

Task ini mengisi cabang tipe `text` dan `list` saja; Task 5 dan 6 menambahkan `date` dan `number`.

- [ ] **Step 1: Tulis test**

Create `tests/Feature/CheckbookFilterTextTest.php`. Setiap test menyusun query dasar, menerapkan filter, lalu memeriksa **baris mana yang muncul** — bukan bentuk SQL-nya.

```php
public function test_contain_mencocokkan_sebagian_nilai()
public function test_sama_dengan_mencocokkan_tepat()

public function test_tidak_sama_dengan_tidak_meloloskan_baris_yang_kolomnya_kosong()
{
    // §7.4: 1.690 baris pic_name kosong tidak boleh ikut
    $hasil = $this->jalankanFilter([['column' => 'pic_name', 'operator' => '<>', 'value' => 'Budi']]);
    $this->assertNotContains($this->ids['pic_kosong'], $hasil);
    $this->assertContains($this->ids['pic_lain'], $hasil);
    $this->assertNotContains($this->ids['pic_budi'], $hasil);
}

public function test_kosong_meloloskan_tepat_baris_yang_belum_diisi()
public function test_tidak_kosong_adalah_pelengkap_dari_kosong()

public function test_list_kosong_mencakup_baris_tanpa_payment_status()
{
    // payment_status_id = 0 menghasilkan NULL dari leftJoin
    $hasil = $this->jalankanFilter([['column' => 'payment_status', 'operator' => 'kosong', 'value' => '']]);
    $this->assertContains($this->ids['tanpa_payment_status'], $hasil);
}

public function test_contain_memperlakukan_persen_sebagai_karakter_biasa()
{
    // Review Focus #1 — '%' adalah wildcard LIKE
    $hasil = $this->jalankanFilter([['column' => 'mitra', 'operator' => 'contain', 'value' => '50%']]);
    $this->assertContains($this->ids['mitra_persen'], $hasil);
    $this->assertCount(1, $hasil, "'%' diperlakukan sebagai wildcard, bukan karakter harfiah");
}

public function test_contain_memperlakukan_garis_bawah_sebagai_karakter_biasa()
```

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookFilterTextTest`
Expected: FAIL — kelas `CheckbookFilter` belum ada.

- [ ] **Step 3: Implementasi cabang `text` dan `list`**

Ekspresi SQL persis seperti §7.4. Dua hal yang tidak ditentukan oleh signature:

- `contain` harus meng-escape karakter wildcard pada nilai sebelum dibungkus `%...%`, lalu menyebut karakter escape-nya pada klausa LIKE.

> **RULING T4-A (2026-12-23, saat pelaksanaan) — karakter escape-nya `|`, bukan `\`.**
> Teks semula menyuruh meng-escape `%`, `_`, dan `\` lalu memakai `ESCAPE '\\'`. Itu bergantung pada `sql_mode`: di bawah `NO_BACKSLASH_ESCAPES` literal tersebut jadi dua backslash alih-alih satu karakter escape, dan **seluruh** filter `contain` error. Mode itu laten di MySQL 5.7 default, tapi ikut dalam `ANSI` dan diaktifkan sebagian penyedia hosting, sehingga kegagalannya berupa matinya seluruh pencarian `contain` di lingkungan yang tak terpikir diperiksa. Yang berlaku sekarang: escape `|`, `%`, dan `_` pada nilai dengan `|` diganti **lebih dulu**, lalu `ESCAPE '|'`. Backslash kini karakter biasa dan testnya dipertahankan atas dasar itu. **Jangan "kembalikan" bentuk lama.**
- `<>`, `kosong`, dan `tidak kosong` memakai penjaga `IS NOT NULL AND TRIM(...) <> ''` seperti di §7.4 — bukan `COALESCE`.

- [ ] **Step 4: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookFilterTextTest`
Expected: semua passed.

- [ ] **Step 5: Commit**

```bash
git add app/Support/Checkbook/CheckbookFilter.php tests/Feature/CheckbookFilterTextTest.php
git commit -m "feat(checkbook): penerjemah filter untuk kolom teks dan daftar"
```

---

## Task 5: Penerjemah filter — tanggal

Inti masalah yang memicu seluruh rancangan ini: tujuh kolom tanggal disimpan sebagai `text` berformat `dd-Mmm-yyyy`, sehingga `>=` apa adanya membandingkan urutan huruf dan diam-diam salah.

**Files:**
- Modify: `app/Support/Checkbook/CheckbookFilter.php`
- Test: `tests/Feature/CheckbookFilterDateTest.php`

**Interfaces:**
- Consumes: `CheckbookFilter::apply()` (Task 4).
- Produces: cabang tipe `date` pada `apply()`.

- [ ] **Step 1: Tulis test**

```php
public function test_lebih_besar_sama_dengan_memakai_urutan_waktu_bukan_urutan_huruf()
{
    // '02-Apr-2024' < '28-Oct-2020' secara huruf, tetapi lebih baru secara waktu
    $hasil = $this->jalankanFilter([['column' => 'check_in_date', 'operator' => '>=', 'value' => '2024-01-01']]);
    $this->assertContains($this->ids['tanggal_baru'], $hasil);
    $this->assertNotContains($this->ids['tanggal_lama'], $hasil);
}

public function test_lebih_kecil_sama_dengan_memakai_urutan_waktu()
public function test_sama_dengan_mencocokkan_satu_hari()

public function test_rentang_pada_kolom_yang_sama_digabung_and()
{
    // §7.1: >= dan <= pada satu kolom membentuk rentang, bukan OR
    $hasil = $this->jalankanFilter([
        ['column' => 'check_in_date', 'operator' => '>=', 'value' => '2020-01-01'],
        ['column' => 'check_in_date', 'operator' => '<=', 'value' => '2020-12-31'],
    ]);
    $this->assertContains($this->ids['tanggal_lama'], $hasil);
    $this->assertNotContains($this->ids['tanggal_baru'], $hasil);
}

public function test_tanggal_kosong_tidak_lolos_perbandingan_apa_pun()
public function test_kosong_menangkap_tanggal_kosong_dan_tak_terbaca()
public function test_nilai_yang_bukan_format_iso_diabaikan()
{
    // '31-Des-2024' bukan YYYY-MM-DD: baris filter dibuang, hasil tidak tersaring
    $hasil = $this->jalankanFilter([['column' => 'check_in_date', 'operator' => '>=', 'value' => '31-Des-2024']]);
    $this->assertContains($this->ids['tanggal_lama'], $hasil);
}
```

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookFilterDateTest`
Expected: FAIL — tipe `date` belum ditangani.

- [ ] **Step 3: Implementasi cabang `date`**

Bungkus ekspresi kolom dengan `NULLIF(COALESCE(STR_TO_DATE(<expr>, '%d-%b-%Y'), STR_TO_DATE(<expr>, '%Y-%m-%d')), '0000-00-00')` lalu bandingkan.

> **RULING T5-A (2026-12-23, saat pelaksanaan) — pembungkus `NULLIF` wajib.**
> Teks semula berhenti di `COALESCE`. Itu bergantung pada `sql_mode`: di bawah `sql_mode=''`, `STR_TO_DATE('', '%d-%b-%Y')` mengembalikan `'0000-00-00'` dan bukan NULL, lalu `'0000-00-00' <= '2024-01-01'` bernilai **true** — sehingga setiap baris bertanggal kosong diam-diam ikut terjaring filter rentang. Ini **lebih berbahaya daripada T4-A**, karena T4-A error keras sedangkan ini mengembalikan baris salah tanpa suara. Diukur di kedua mode: dengan `NULLIF`, nilai kosong dan spasi kembali jadi NULL di mode longgar, dan di mode ketat pembungkusnya tidak berefek. Ada test yang memaku ketidakbergantungan mode ini; **jangan sederhanakan ekspresinya kembali.** Keempat operator dan kedua operator keberadaan persis seperti §7.4. Nilai yang tidak cocok `^\d{4}-\d{2}-\d{2}$` sudah dibuang oleh `sanitize()`.

- [ ] **Step 4: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookFilterDateTest`
Expected: semua passed.

- [ ] **Step 5: Commit**

```bash
git add app/Support/Checkbook/CheckbookFilter.php tests/Feature/CheckbookFilterDateTest.php
git commit -m "feat(checkbook): filter tanggal yang benar secara waktu, bukan huruf"
```

---

## Task 6: Penerjemah filter — angka, dan aturan penggabungan

**Files:**
- Modify: `app/Support/Checkbook/CheckbookFilter.php`
- Test: `tests/Feature/CheckbookFilterNumberTest.php`
- Test: `tests/Feature/CheckbookFilterCombiningTest.php`

**Interfaces:**
- Consumes: `CheckbookFilter::apply()` (Task 4, 5).
- Produces: cabang tipe `number`, dan pengelompokan OR/AND yang lengkap (§7.1).

- [ ] **Step 1: Tulis test angka**

```php
public function test_lebih_besar_sama_dengan_memakai_nilai_bukan_urutan_huruf()
{
    // '9' > '100' secara huruf
    $hasil = $this->jalankanFilter([['column' => 'arccountsplicer', 'operator' => '>=', 'value' => '100']]);
    $this->assertContains($this->ids['arc_100'], $hasil);
    $this->assertNotContains($this->ids['arc_9'], $hasil);
}

public function test_nilai_bukan_angka_tidak_lolos_perbandingan()
public function test_nilai_bukan_angka_terhitung_tidak_kosong()
public function test_cbid_dibandingkan_langsung_tanpa_cast()
```

- [ ] **Step 2: Tulis test aturan penggabungan**

```php
public function test_dua_kondisi_sama_dengan_pada_kolom_yang_sama_digabung_or()
public function test_kolom_yang_berbeda_selalu_digabung_and()
public function test_dua_kondisi_tidak_sama_dengan_pada_kolom_yang_sama_digabung_and()
{
    // §7.1: OR akan selalu benar dan membuat filternya tak berguna
    $hasil = $this->jalankanFilter([
        ['column' => 'pic_name', 'operator' => '<>', 'value' => 'Budi'],
        ['column' => 'pic_name', 'operator' => '<>', 'value' => 'Sari'],
    ]);
    $this->assertNotContains($this->ids['pic_budi'], $hasil);
    $this->assertNotContains($this->ids['pic_lain'], $hasil);
}

public function test_campuran_or_dan_and_pada_satu_kolom_digabung_and()
public function test_filter_duplikat_identik_tidak_mengubah_hasil()
```

- [ ] **Step 3: Jalankan kedua test, pastikan GAGAL**

Run: `php artisan test --filter='CheckbookFilterNumberTest|CheckbookFilterCombiningTest'`
Expected: FAIL.

- [ ] **Step 4: Implementasi cabang `number` dan pengelompokan**

Angka: penjaga `REGEXP '^[0-9]+([.][0-9]+)?$'` sebelum `CAST(... AS DECIMAL(15,2))` persis seperti §7.4; `id` dibandingkan langsung sebagai `bigint` tanpa REGEXP dan `CAST`.

> **RULING T6-A (2026-12-23, saat pelaksanaan) — pola REGEXP memakai `[.]`, bukan `\.`.**
> Sebagai **literal di dalam string SQL**, MySQL mem-parse `'^[0-9]+(\.[0-9]+)?$'` menjadi `^[0-9]+(.[0-9]+)?$`: backslash-nya dibuang dan titik telanjang cocok dengan karakter apa pun. Terukur: `1a5`, `1-5`, `1 5`, dan `1x5` semuanya lolos sebagai "angka", lalu `CAST` menjadikannya `1`. Bentuk `[.]` menolak keempatnya. Catatan penting: bila polanya **di-bind sebagai parameter**, bug ini tidak muncul — jadi menguji lewat binding akan keliru menyimpulkan tidak ada masalah. Dampak produksi saat ini **nol baris** (dari 2.044: 1.812 NULL, 231 angka sah), jadi ini bug laten, bukan aktif. `CheckbookController.php` baris 592, 595, dan 640 ikut diperbaiki.


Pengelompokan: kelompokkan baris per kolom; dalam tiap kolom pisahkan operator OR (`=`, `contain`) dari operator AND (`<=`, `>=`, `<>`, `kosong`, `tidak kosong`); kelompok OR jadi satu `where(function ($q) { ... orWhere ... })`; kelompok AND dirangkai langsung; seluruh kelompok dirangkai AND.

- [ ] **Step 5: Jalankan kedua test, pastikan LULUS**

Run: `php artisan test --filter='CheckbookFilterNumberTest|CheckbookFilterCombiningTest'`
Expected: semua passed.

- [ ] **Step 6: Commit**

```bash
git add app/Support/Checkbook/CheckbookFilter.php tests/Feature/CheckbookFilterNumberTest.php tests/Feature/CheckbookFilterCombiningTest.php
git commit -m "feat(checkbook): filter angka dan aturan penggabungan AND/OR"
```

---

## Task 7: Query dasar bersama

**Files:**
- Create: `app/Support/Checkbook/CheckbookQuery.php`
- Modify: `app/Http/Controllers/CheckbookController.php`
- Test: `tests/Feature/CheckbookBaseQueryTest.php`

**Interfaces:**
- Consumes: —
- Produces: `App\Support\Checkbook\CheckbookQuery::base()` yang mengembalikan `Illuminate\Database\Eloquent\Builder` atas `CheckBook` dengan **gabungan kesepuluh join** (sembilan dari query list ditambah `types` dari query Export). Dipakai Task 9 dan Task 10.

- [ ] **Step 1: Tulis test**

```php
public function test_query_dasar_tidak_menggandakan_baris()
{
    // leftJoin work_orders memakai checkbook_id dan berpotensi menggandakan
    $this->seedCheckbookFixture();
    $this->assertSame(CheckBook::count(), CheckbookQuery::base()->count());
}

public function test_query_dasar_tetap_menggandakan_apabila_satu_checkbook_punya_dua_work_order()
{
    // menjaga agar asumsi 1:1 tidak diam-diam berubah: bila ini mulai gagal,
    // work_orders harus di-join lewat subquery, bukan leftJoin langsung
    $ids = $this->seedCheckbookFixture();
    // tidak ada WorkOrderFactory; sisipkan langsung
    DB::table('work_orders')->insert([
        ['checkbook_id' => $ids['pic_budi']],
        ['checkbook_id' => $ids['pic_budi']],
    ]);
    $this->assertGreaterThan(CheckBook::count(), CheckbookQuery::base()->count());
}

public function test_query_dasar_menyediakan_seluruh_alias_join_yang_dipakai_registry()
{
    // offcb, offsales, ws, allproduct, types
    foreach (array_keys(ColumnRegistry::all()) as $key) {
        CheckbookQuery::base()->selectRaw(ColumnRegistry::sqlExpression($key) . ' as nilai')->limit(1)->get();
    }
    $this->assertTrue(true, 'tidak ada ekspresi registry yang merujuk alias join yang tidak ada');
}

public function test_query_dasar_tidak_menyaring_deleted_at()
{
    $ids = $this->seedCheckbookFixture();
    DB::table('check_books')->where('checkbook_id', $ids['pic_budi'])->update(['deleted_at' => now()]);

    $this->assertContains(
        $ids['pic_budi'],
        CheckbookQuery::base()->pluck('check_books.checkbook_id')->all(),
        'Query dasar mulai menyaring deleted_at; itu mengubah perilaku yang ada sekarang.'
    );
}
```

Test kedua mendokumentasikan batas asumsi, bukan perilaku yang diinginkan — bila kelak satu check book boleh punya dua work order, test itu yang akan memberi tahu.

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookBaseQueryTest`
Expected: FAIL — kelas `CheckbookQuery` belum ada.

- [ ] **Step 3: Tulis `CheckbookQuery::base()`**

Salin kesembilan `leftJoin` dari `buildCheckbookListQuery()` (baris 525–533) dan tambahkan `leftJoin('types', 'check_books.type_id', '=', 'types.id')` dari `CheckbookExport`. Jangan menambahkan penyaring `deleted_at`.

- [ ] **Step 4: Alihkan `buildCheckbookListQuery()` memakai `CheckbookQuery::base()`**

Ganti rangkaian `leftJoin` di awal method dengan panggilan ke `CheckbookQuery::base()`. Jangan ubah apa pun yang lain di method itu pada langkah ini.

- [ ] **Step 5: Jalankan test dan seluruh suite**

Run: `php artisan test --filter=CheckbookBaseQueryTest && php artisan test`
Expected: test baru passed; jumlah kegagalan sama dengan garis dasar Task 1.

- [ ] **Step 6: Commit**

```bash
git add app/Support/Checkbook/CheckbookQuery.php app/Http/Controllers/CheckbookController.php tests/Feature/CheckbookBaseQueryTest.php
git commit -m "refactor(checkbook): satu query dasar bersama untuk grid dan export"
```

---

## Task 8: Registry mengambil alih pengurutan dan pencarian global

**Files:**
- Modify: `app/Http/Controllers/CheckbookController.php`
- Test: `tests/Feature/CheckbookSortSearchTest.php`

**Interfaces:**
- Consumes: `ColumnRegistry` (Task 3), `CheckbookQuery` (Task 7).
- Produces: `applyCheckbookSorting()` dan pencarian global yang keduanya membaca dari registry. `$sortableMap`, `$dateColumns`, dan `$searchableColumns` dihapus.

- [ ] **Step 1: Tulis test yang mengunci perilaku yang ada sekarang**

```php
public function test_pengurutan_tanggal_memakai_urutan_waktu()
public function test_pengurutan_arc_count_memakai_nilai_angka()
public function test_pengurutan_kolom_tak_dikenal_jatuh_ke_checkbook_id()
public function test_pencarian_global_menemukan_cbid_sebagai_teks()
public function test_pencarian_global_menemukan_kolom_panel_details()
{
    // battery_sn dan adaptors tidak tampil di grid tetapi tetap tercari
}
public function test_pengurutan_punya_tie_breaker_yang_deterministik()
```

- [ ] **Step 2: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookSortSearchTest`
Expected: semua passed — ini mengunci perilaku yang **sudah benar** sebelum direfaktor. Bila ada yang gagal di sini, itu bug yang sudah ada; laporkan dan jangan lanjut.

- [ ] **Step 3: Alihkan pengurutan dan pencarian ke registry**

- `applyCheckbookSorting()` membaca tipe kolom dari `ColumnRegistry::type()` dan ekspresinya dari `ColumnRegistry::sqlExpression()`; cabang `date` dan `number` memakai pembungkus yang sama seperti §7.4. Pertahankan fallback ke `check_books.checkbook_id` dan tie-breaker-nya.
- Pencarian global memakai `ColumnRegistry::searchableExpressions()`.
- Hapus `$sortableMap`, `$dateColumns`, dan `$searchableColumns`.

- [ ] **Step 4: Jalankan test lagi, pastikan tetap LULUS**

Run: `php artisan test --filter=CheckbookSortSearchTest && php artisan test`
Expected: sama seperti Step 2; tidak ada kegagalan baru di suite.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/CheckbookController.php tests/Feature/CheckbookSortSearchTest.php
git commit -m "refactor(checkbook): registry jadi sumber pengurutan dan pencarian global"
```

---

## Task 9: Endpoint grid menerima filter

**Files:**
- Modify: `app/Http/Controllers/CheckbookController.php`
- Test: `tests/Feature/CheckbookFilterEndpointTest.php`

**Interfaces:**
- Consumes: `CheckbookFilter::sanitize()` dan `apply()` (Task 4–6), `CheckbookQuery` (Task 7).
- Produces: `POST /checkbooklist` menerima parameter `filters` berbentuk array `[{column, operator, value}]` (§7.5). Parameter lama `repair_status_ids`, `check_in_from`, `check_in_to`, `arc_min`, `arc_max` dihapus.

- [ ] **Step 1: Tulis test**

```php
public function test_filter_menyaring_hasil_dan_iTotalDisplayRecords_ikut_turun()
public function test_iTotalRecords_tetap_menghitung_seluruh_baris()

public function test_pencarian_global_dan_filter_digabung_and()
{
    // Review Focus #2 — keduanya menulis ke query yang sama
    $hasil = $this->postList([
        'search'  => ['value' => 'Budi'],
        'filters' => [['column' => 'check_in_date', 'operator' => '>=', 'value' => '2024-01-01']],
    ]);
    // hanya baris yang memenuhi keduanya
}

public function test_kolom_di_luar_registry_dibuang_tanpa_menggagalkan_permintaan()
public function test_operator_yang_tidak_berlaku_untuk_tipe_itu_dibuang()

public function test_nilai_list_yang_tidak_ada_di_daftar_menghasilkan_nol_baris()
{
    // Review Focus #3
    $hasil = $this->postList(['filters' => [
        ['column' => 'crstatus', 'operator' => '=', 'value' => 'Status Yang Tidak Ada'],
    ]]);
    $this->assertSame(0, $hasil['iTotalDisplayRecords']);
}

public function test_lebih_dari_dua_puluh_baris_filter_dipotong_dan_grid_tetap_jalan()
{
    // Review Focus #4
    $this->postList(['filters' => array_fill(0, 25, [
        'column' => 'pic_name', 'operator' => 'contain', 'value' => 'a',
    ])])->assertOk();
}

public function test_viewer_tetap_mendapat_baris_ketika_filter_aktif()
{
    // DenyViewerWrites::$bacaSaja mencocokkan path '*list', bukan parameter
}

public function test_permintaan_non_ajax_tetap_ditolak()
```

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookFilterEndpointTest`
Expected: FAIL — parameter `filters` belum dibaca.

- [ ] **Step 3: Sambungkan filter di `buildCheckbookListQuery()`**

Baca `filters`, jalankan `CheckbookFilter::sanitize()`, lalu `CheckbookFilter::apply()`. Hapus blok Column A/B/C (Repair Status multi-select, rentang Check In Date, rentang Arc Count) berikut parameternya.

- [ ] **Step 4: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookFilterEndpointTest && php artisan test`
Expected: semua passed; tidak ada kegagalan baru.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/CheckbookController.php tests/Feature/CheckbookFilterEndpointTest.php
git commit -m "feat(checkbook): endpoint grid menerima filter tersusun"
```

---

## Task 10: Export mengikuti filter

**Files:**
- Modify: `app/Exports/CheckbookExport.php`
- Modify: `app/Http/Controllers/CheckbookController.php`
- Test: `tests/Feature/CheckbookExportFilterTest.php`

**Interfaces:**
- Consumes: `CheckbookQuery` (Task 7), `CheckbookFilter` (Task 4–6).
- Produces: `CheckbookExport::__construct(array $filters = [], string $search = '', string $sortKey = 'id', string $sortDir = 'desc')`. `CheckbookController@export(Request $request)` meneruskan parameter dari query string.

- [ ] **Step 1: Tulis test**

```php
public function test_export_mengembalikan_himpunan_id_yang_sama_dengan_grid()
{
    // test paling berharga di rencana ini: menjaga kedua jalur tidak menyimpang
    $filters = [['column' => 'check_in_date', 'operator' => '>=', 'value' => '2024-01-01']];
    $this->assertSame($this->idsDariGrid($filters), $this->idsDariExport($filters));
}

public function test_export_tanpa_filter_mengunduh_seluruh_baris()
{
    // Review Focus #5 — perilaku sekarang tidak boleh berubah
    $this->assertSame(CheckBook::count(), count($this->idsDariExport([])));
}

public function test_export_mengikuti_pencarian_global()
public function test_export_mengikuti_urutan_grid()
public function test_whitelist_pada_jalur_get_sama_ketatnya_dengan_jalur_post()
{
    // jalur GET tidak boleh lebih longgar
}
public function test_nama_berkas_export_tidak_berubah()
public function test_viewer_tetap_bisa_export()
```

- [ ] **Step 2: Jalankan test, pastikan GAGAL**

Run: `php artisan test --filter=CheckbookExportFilterTest`
Expected: FAIL — `CheckbookExport` belum menerima argumen.

- [ ] **Step 3: Ubah `CheckbookExport`**

Terima keempat argumen di konstruktor. Di `view()`, ganti query yang dibangun sendiri dengan `CheckbookQuery::base()`, pertahankan daftar `select()` yang ada (28 kolom, termasuk `types.type_unit`, `allproduct.MERK`, `allproduct.NAMA ITEM`, `allproduct.Warranty Date`), lalu terapkan `CheckbookFilter::apply()` dan pengurutan yang sama dengan grid.

- [ ] **Step 4: Ubah `CheckbookController@export()`**

Terima `Request $request`, baca `filters`, `search`, dan parameter urutan dari query string, jalankan `CheckbookFilter::sanitize()`, lalu teruskan ke `CheckbookExport`. Nama berkas tetap `Checkbook.xlsx`.

- [ ] **Step 5: Jalankan test, pastikan LULUS**

Run: `php artisan test --filter=CheckbookExportFilterTest && php artisan test`
Expected: semua passed; tidak ada kegagalan baru.

- [ ] **Step 6: Commit**

```bash
git add app/Exports/CheckbookExport.php app/Http/Controllers/CheckbookController.php tests/Feature/CheckbookExportFilterTest.php
git commit -m "feat(checkbook): export mengikuti filter, pencarian, dan urutan grid"
```

---

## Task 11: UI pembangun filter

**Files:**
- Modify: `resources/views/checkbook/index.blade.php`
- Modify: `app/Http/Controllers/CheckbookController.php` (meneruskan metadata kolom ke view)

**Interfaces:**
- Consumes: `ColumnRegistry` (Task 3), endpoint dari Task 9 dan 10.
- Produces: `index()` meneruskan metadata kolom ke view — kunci, label, tipe, operator yang berlaku, dan daftar pilihan untuk tipe `list`. Daftar pilihan diambil dari **nilai yang benar-benar muncul di hasil join** (§7.2), bukan dari tabel acuan yang disaring `deleted_at`.

**Catatan pengujian:** task ini dan Task 12 diverifikasi lewat browser, bukan test otomatis. Repo ini tidak punya harness test JavaScript (`package.json` tidak memuat satu pun test runner), dan menambahkannya di luar lingkup perubahan ini. Perilaku server yang mendasari UI ini sudah tertutup Task 9 dan Task 10; yang diperiksa di sini khusus lapisan tampilannya.

- [ ] **Step 1: Ukur dulu ukuran daftar pilihan**

Jalankan `ColumnRegistry::choices()` (Task 3) untuk setiap kolom bertipe `list` di database produksi dan jumlahkan nilainya:

```bash
php -r 'require "vendor/autoload.php"; $a = require "bootstrap/app.php"; $a->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); $t=0; foreach (App\Support\Checkbook\ColumnRegistry::all() as $k=>$d) { if ($d["type"]!=="list") continue; $n=count(App\Support\Checkbook\ColumnRegistry::choices($k)); $t+=$n; printf("%-16s %d\n",$k,$n); } printf("TOTAL %d\n",$t);'
```

Bila totalnya di bawah ~200 nilai, kirim bersama halaman; bila jauh lebih besar, buat endpoint terpisah. Catat angkanya dan keputusannya di commit message. *(§8 menyerahkan ini ke pelaksana; ukur, jangan terka.)*

- [ ] **Step 2: Ganti tiga kontrol filter tetap dengan daftar baris filter**

Hapus `#cb-filter-repair-status`, `#cb-date-from`, `#cb-date-to`, `#cb-arc-min`, `#cb-arc-max`. Tambahkan wadah baris filter dan tombol `+ Tambah filter`. Pertahankan `#cb-search`, `#cb-filter-chips`, tombol Reset, empty state, dan `#cb-live-status`.

Satu baris filter memuat empat kontrol: kolom, operator, nilai, dan tombol hapus — bentuknya seperti sketsa §7.6.

- [ ] **Step 3: Sambungkan perilaku baris filter**

- mengganti kolom mengosongkan nilai dan menyetel ulang daftar operator;
- kontrol nilai mengikuti tipe: Select2 untuk `list`, `<input type="date">` untuk `date`, `<input type="number">` untuk `number`, teks biasa untuk `text`; disembunyikan untuk `kosong` / `tidak kosong`;
- baris yang belum lengkap **tidak dikirim** dan tidak memicu permintaan;
- permintaan dikirim setelah jeda 300 ms;
- baris dengan kolom yang sama ditampilkan berdampingan dengan penghubung **"atau"**; kolom berbeda dipisahkan **"dan"** — teks ini keterangan hasil bacaan, bukan pilihan.

- [ ] **Step 4: Kirim filter ke kedua jalur**

Di `ajax.data`, ganti kelima parameter lama dengan `d.filters`. Susun ulang `href` tautan Export setiap kali filter, pencarian, atau urutan berubah.

- [ ] **Step 5: Perbarui chip filter aktif**

Chip untuk kolom yang sama digabung dalam satu chip (mis. `Repair Status: On Progress, Waiting Part`). Menutup chip menghapus seluruh baris filter kolom itu.

- [ ] **Step 6: Verifikasi di browser**

Jalankan aplikasi, buka `/checkbook`, dan periksa dengan mata:

| Yang diperiksa | Harapan |
|---|---|
| dua baris Repair Status | penghubung "atau", hasil gabungan keduanya |
| Check In Date `>=` dan `<=` | penghubung "dan", hasil berupa rentang |
| Mitra `contain` | menyaring, dan jumlah di `#cb-live-status` ikut berubah |
| operator `kosong` | kontrol nilai hilang, hasil berisi baris kosong saja |
| Export setelah filter | isi berkas sama dengan layar |
| baris filter kosong | tidak memicu permintaan |

- [ ] **Step 7: Commit**

```bash
git add resources/views/checkbook/index.blade.php app/Http/Controllers/CheckbookController.php
git commit -m "feat(checkbook): UI pembangun filter multi-kondisi"
```

---

## Task 12: Panel yang bisa diciutkan

Dengan sampai 20 baris filter, tanpa ini panel mendorong tabel jauh ke bawah — persis anti-sasaran di §4.

**Files:**
- Modify: `resources/views/checkbook/index.blade.php`

**Interfaces:**
- Consumes: panel dari Task 11.
- Produces: —

- [ ] **Step 1: Tambahkan kontrol ciutkan**

Tombol pada kepala panel dengan `aria-expanded` dan `aria-controls` yang benar. Saat terciutkan, ringkasan jumlah filter aktif tetap terlihat supaya pengguna tahu grid sedang tersaring.

- [ ] **Step 2: Simpan kondisinya di `localStorage`**

Kunci khusus halaman ini, mis. `cb-filter-panel-collapsed`. Kondisinya dipulihkan saat halaman dimuat.

- [ ] **Step 3: Verifikasi di browser**

Ciutkan, muat ulang halaman, pastikan tetap terciutkan dan ringkasan filter aktif masih terbaca. Periksa juga dengan keyboard: tombolnya bisa dicapai Tab dan ditekan Enter.

- [ ] **Step 4: Commit**

```bash
git add resources/views/checkbook/index.blade.php
git commit -m "feat(checkbook): panel filter bisa diciutkan"
```

---

## Task 13: Pemeriksaan mutasi

Test yang ditulis setelah kode tidak terbukti bisa menangkap apa pun sampai terlihat gagal. Task ini membuktikan suite-nya benar-benar menjaga.

**Files:**
- Tidak ada perubahan permanen. Setiap mutasi diterapkan, diuji, lalu dikembalikan dengan `git checkout --`.

- [ ] **Step 1: Catat garis dasar**

Run: `php artisan test`
Expected: catat jumlah Failures **dan** Errors. PHPUnit melaporkan kerusakan SQL sebagai Errors, bukan Failures — keduanya harus dijumlahkan, kalau tidak mutasi akan terlihat lolos padahal tertangkap.

- [ ] **Step 2: Jalankan keenam mutasi satu per satu**

| # | Mutasi | Harus tertangkap oleh |
|---|---|---|
| 1 | tukar OR jadi AND di satu kelompok | `CheckbookFilterCombiningTest` |
| 2 | buang pembungkus `STR_TO_DATE` | `CheckbookFilterDateTest` |
| 3 | buang penjaga REGEXP sebelum `CAST` | `CheckbookFilterNumberTest` |
| 4 | buang penjaga `IS NOT NULL` pada `<>` | `CheckbookFilterTextTest` |
| 5 | hapus satu entri whitelist | `CheckbookFilterEndpointTest` |
| 6 | terapkan filter ke grid tapi tidak ke Export | `CheckbookExportFilterTest` |

Untuk tiap mutasi: terapkan, jalankan suite, catat Failures + Errors, kembalikan dengan `git checkout -- <path>`.

- [ ] **Step 3: Laporkan hasilnya**

Keenam mutasi harus tertangkap. Yang lolos berarti ada lubang di test — tulis test yang menangkapnya, lalu ulangi mutasi itu.

- [ ] **Step 4: Jalankan seluruh suite sekali lagi dan pastikan pohon kerja bersih**

Run: `git status --short && php artisan test`
Expected: tidak ada berkas yang termodifikasi; jumlah kegagalan sama dengan garis dasar Task 1.
