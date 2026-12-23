# Rancangan: Pembangun Filter Halaman Check Book

- Tanggal: 2026-12-23
- Halaman: `/checkbook` (`resources/views/checkbook/index.blade.php`)
- Endpoint: `POST /checkbooklist` dan `GET` export (`CheckbookController`)

---

## 1. Maksud dan alasan

Halaman Check Book menampilkan 2.044 baris dengan 24 kolom data. Filter
yang ada sekarang bersifat tetap: pencarian global, satu dropdown Repair
Status, satu rentang Check In Date, dan satu rentang Arc Count Splicer.
Kolom lain tidak bisa difilter sama sekali.

Akibatnya, pertanyaan yang sedikit saja menyimpang dari ketiga filter itu
tidak bisa dijawab di halaman ini. Contoh yang jadi pemicu permintaan
ini: *"unit yang masuk sebelum Maret, statusnya belum selesai, dan PIC-nya
bukan orang tertentu."* Hari ini jawabannya hanya bisa didapat dengan
mengekspor ke Excel lalu memfilter di sana.

Tujuan perubahan: pengguna bisa menyusun sendiri kombinasi filter atas
kolom mana pun di tabel, tanpa keluar dari halaman — dan hasil Export
mengikuti apa yang terlihat di layar.

## 2. Sasaran

- Pengguna dapat menambah beberapa baris filter. Satu baris = kolom +
  operator + nilai.
- Kolom yang bisa dipilih mencakup seluruh kolom data yang tampil di
  tabel.
- Operator yang tersedia: `contain`, `=`, `<=`, `>=`, `<>`, ditambah
  `kosong` dan `tidak kosong`, dengan pilihan yang menyesuaikan tipe
  kolom.
- Beberapa baris filter digabung dengan AND dan OR menurut aturan di
  bagian 7.1.
- Filter tetap diproses di sisi server, meneruskan mekanisme
  `serverSide: true` yang sudah berjalan.
- Hasil perbandingan tanggal dan angka benar secara nilai, bukan secara
  urutan huruf.
- Pencarian global yang sudah ada tetap berfungsi berdampingan dengan
  filter.
- **Export mengikuti filter dan pencarian yang sedang aktif.**

## 3. Bukan sasaran

Hal berikut sengaja tidak dikerjakan dalam perubahan ini. Masing-masing
bisa diminta terpisah nanti.

- **OR antar kolom yang berbeda.** Sudah dikonfirmasi tidak pernah
  dibutuhkan di halaman ini. Lihat bagian 7.1 untuk batas yang
  ditimbulkannya dan jalur perluasannya.
- **Grup bertingkat** pada kondisi filter.
- **Menyimpan filter** untuk dipakai lagi, atau membagikannya lewat URL.
- **Memfilter keempat kolom yang hanya ada di Export** — Type, Brand
  (`MERK`), Model (`NAMA ITEM`), dan Warranty Date. Keempatnya tidak
  tampil sebagai kolom grid, dan menawarkan kolom filter yang tabelnya
  tidak menampilkan justru membingungkan. Keempatnya ada di tabel
  `allproduct` dan `types` yang sudah ikut di-join, jadi menambahkannya
  nanti murah.
- **Mengubah daftar kolom atau urutan kolom** di grid maupun di Export.
- **Halaman lain.** Pola ini bisa dipakai ulang di katalog Product atau
  Loan Book, tetapi tidak dalam perubahan ini.

## 4. Anti-sasaran

Hal yang membuat perubahan ini gagal meskipun fiturnya tampak jalan.

- **Nama kolom atau operator diterima mentah dari browser lalu masuk ke
  SQL.** Kode di repo ini sudah punya satu celah injeksi pada endpoint
  publik `GET /caricompany` (`HelpdeskController:54`); fitur ini tidak
  boleh menambah yang kedua.
- **Perbandingan tanggal atau angka yang diam-diam salah.** Lebih buruk
  daripada error, karena pengguna mengambil keputusan dari hasil yang
  keliru tanpa tahu.
- **Filter yang mengembalikan terlalu banyak baris tanpa pengguna
  curiga.** Lihat bagian 5.2 soal kolom kosong: ini anti-sasaran yang
  paling mudah terlewat, karena hasilnya tetap "masuk akal" di layar.
- **Hasil Export berbeda dari yang terlihat di layar.** Setelah bagian
  7.8, satu-satunya cara mencegahnya adalah memakai satu sumber query,
  bukan menjaga dua query tetap sinkron.
- **Grid kosong untuk role viewer.** Endpoint `checkbooklist` adalah
  operasi baca yang memakai metode POST. *Sudah aman tanpa kerja
  tambahan:* pola `'*list'` di `DenyViewerWrites::$bacaSaja` mencocokkan
  **path**, bukan parameter, jadi menambah `filters` tidak bisa membuat
  `checkbooklist` tertolak. Tetap diuji (bagian 9).
- **AND/OR yang hasilnya mengejutkan pengguna.** Filter yang tidak
  dipercaya tidak akan dipakai.
- **Satu halaman penuh kontrol filter** yang membuat tabelnya sendiri
  terdorong jauh ke bawah.
- **Test yang menghapus data nyata.** Lihat bagian 9.1: hari ini
  `php artisan test` akan memakai `repairwo_db` yang berisi 2.044 baris
  produksi. Ini harus dibereskan sebelum satu pun test yang menyentuh
  database ditulis.

## 5. Kendala dari data yang ada

Ini kendala nyata di basis data, sudah diverifikasi, dan paling banyak
menentukan bentuk rancangan.

### 5.1 Tanggal dan angka disimpan sebagai teks

**Hampir semua kolom `check_books` bertipe `text`**, termasuk yang
isinya tanggal dan angka:

| Kolom | Tipe | Isi nyata |
|---|---|---|
| `check_in_date` dan 6 kolom tanggal lain | `text` | `28-Oct-2020`, `29-Jan-2026` |
| `arccountsplicer` | `text` | 232 baris terisi, 1 di antaranya bukan angka |

Konsekuensinya:

- `>=` dan `<=` apa adanya membandingkan **urutan huruf**.
  `'02-Apr-2024' <= '28-Oct-2020'` bernilai benar secara leksikografis
  dan salah secara kronologis.
- Pada angka berbentuk teks, `'9' > '100'`.
- Satu nilai `arccountsplicer` bukan angka, jadi `CAST` harus dijaga
  agar tidak menghasilkan `0` yang menyesatkan.

Kode yang ada **sudah menangani ini dengan benar**, tetapi per kolom dan
terduplikasi di **tiga** tempat:

- `buildCheckbookListQuery()` memakai
  `NULLIF(COALESCE(STR_TO_DATE(col, '%d-%b-%Y'), STR_TO_DATE(col, '%Y-%m-%d')), '0000-00-00')`
  *(pembungkus `NULLIF` ditambahkan saat pelaksanaan — **RULING T5-A**: tanpa itu, tanggal kosong jadi `'0000-00-00'` di bawah `sql_mode` longgar dan lolos filter rentang.)*
  untuk rentang tanggal, dan
  `col REGEXP '^[0-9]+([.][0-9]+)?$' AND CAST(col AS DECIMAL(15,2))`

*(Pola memakai `[.]` dan bukan `\.` — **RULING T6-A**: sebagai literal di dalam string SQL, MySQL membuang backslash-nya sehingga titik telanjang cocok dengan karakter apa pun, dan `1a5`, `1-5`, `1 5`, `1x5` lolos sebagai angka. Bug ini **tidak muncul** bila polanya di-bind sebagai parameter.)*

  untuk Arc Count.
- `applyCheckbookSorting()` memakai ekspresi yang sama persis untuk
  pengurutan, dengan peta kolom tersendiri.
- `$searchableColumns` di `buildCheckbookListQuery()` memuat 26 ekspresi
  kolom yang sama lagi untuk pencarian global.

### 5.2 Banyak kolom kosong

Ini yang paling mudah membuat filter salah tanpa terlihat salah:

| Kolom | Baris kosong / tanpa nilai | dari 2.044 |
|---|---:|---:|
| `pic_name` | 1.690 | 83% |
| Payment Status (`payment_status_id` = 0) | 94 | 5% |

Tanpa penanganan khusus, `LOWER(COALESCE(col,'')) <> 'budi'` meloloskan
seluruh 1.690 baris yang PIC-nya memang belum diisi — persis contoh
pemicu di bagian 1, dan pengguna tidak akan curiga karena hasilnya
tampak wajar. Penanganannya di bagian 7.4.

### 5.3 Kolom status adalah foreign key yang ditampilkan sebagai nama

Repair Status, WO Status, Payment Status, Warranty Status, Repair
Category, Received By, dan Sales ACC semuanya di-`leftJoin`. Filter pada
kolom-kolom itu bekerja pada kolom hasil join, bukan pada kolom id di
`check_books`.

### 5.4 Banyak baris merujuk officer yang sudah dihapus

`leftJoin` ke `officers` **tidak** memfilter `deleted_at`, jadi grid
tetap menampilkan nama officer yang sudah soft-deleted:

| | Jumlah |
|---|---:|
| `officers` seluruhnya | 17 |
| masih hidup | 14 |
| sudah soft-deleted | 3 |
| baris `check_books` yang Received By-nya sudah dihapus | 510 (25%) |
| baris `check_books` yang Sales ACC-nya sudah dihapus | 703 (34%) |

Kalau daftar pilihan hanya berisi officer yang hidup, seperempat sampai
sepertiga baris menampilkan nama di grid yang tidak ada di filternya.
Penanganannya di bagian 7.2.

Lima tabel acuan lain (`repair_statuses`, `work_order_statuses`,
`payment_statuses`, `warranty_statuses`, `repair_categories`) tidak punya
baris terhapus sama sekali, jadi masalah ini khusus `officers`.

### 5.5 Sebaran nilai

Menentukan bentuk kontrol masukan:

| Kolom | Jumlah nilai berbeda |
|---|---:|
| Payment Status, Repair Category | 3 |
| Warranty Status, WO Status | 6–7 |
| Repair Status | 9 |
| Received By (officer posisi `Reciever, Preparer`) | 7 |
| Sales ACC (officer posisi `Sales`) | 7 |
| PIC Name | 119 |
| Mitra | 624 |

Kolom dengan nilai sedikit cocok sebagai daftar pilihan; kolom dengan
nilai banyak butuh `contain`. Perhatikan Received By dan Sales ACC: dari
14 officer hidup, 7 berposisi `Sales` dan 7 berposisi
`Reciever, Preparer`, tanpa tumpang tindih — jadi sebaran sebenarnya 7,
bukan 14, dan `create()` di controller yang sama sudah memisahkan
keduanya.

### 5.6 Kendala teknis lain

- DataTables yang terpasang versi **1.10.x**. Ekstensi resmi
  SearchBuilder butuh 1.11+, jadi tidak tersedia tanpa upgrade.
- Project berjalan di **PHP 7.3** dan **Laravel 8**. Tidak boleh memakai
  properti bertipe (PHP 7.4+), `match`, atau operator nullsafe.
- Grid memakai tombol urut sendiri (`.cb-sort-btn`) dan menonaktifkan
  handler bawaan DataTables. Jangan diubah.
- Berkas PHP di repo ini memakai CRLF, kecuali beberapa berkas. Periksa
  dengan `file` sebelum menambal lewat skrip.
- `officers`, `customer_names`, dan `users` sengaja tidak masuk seeder
  karena memuat data pribadi. Fixture test harus membuat officer sendiri,
  bukan memakai data nyata.

## 6. Cara yang dipertimbangkan

**A. DataTables SearchBuilder.** Ekstensi resmi yang persis mengerjakan
fitur ini. Ditolak: butuh upgrade DataTables dari 1.10 ke 1.11+, dan
tidak menyelesaikan bagian yang sulit — ia hanya mengirim pohon kondisi
ke server, sedangkan penerjemahan ke SQL yang benar untuk tanggal
berbentuk teks tetap harus ditulis sendiri. Menambah dependensi frontend
baru ke project yang framework-nya sudah EOL juga menambah beban
upgrade nanti.

**B. Daftar datar dengan pilihan AND/OR di tiap baris.** Bentuk yang
mula-mula diminta. Ditolak: `A AND B OR C` ambigu — SQL membacanya
`(A AND B) OR C` sedangkan pengguna kerap mengira `A AND (B OR C)` — dan
meski ambigu, ia tetap tidak bisa menyatakan `A AND (B OR C)` tanpa
grup. Jadi bentuk ini menanggung kebingungannya tanpa memperoleh
kekuatannya.

**C. Grup bertingkat.** Paling ekspresif. Ditolak sebagai berlebihan:
UI-nya paling berat, dan OR antar kolom yang berbeda sudah
dikonfirmasi tidak pernah dibutuhkan.

**D. AND antar kolom, OR dalam kolom yang sama. — DIPILIH**

Dipilih karena tidak ada yang bisa salah tafsir, cocok dengan sebaran
data di bagian 5.5 (kebutuhan OR yang nyata selalu berupa "status A atau
B", yaitu satu kolom beberapa nilai), dan merupakan pola yang sudah
dikenal pengguna dari Excel AutoFilter, Airtable, dan Jira mode dasar.
Pemetaan ke SQL-nya juga langsung: kelompokkan baris per kolom, tiap
kelompok jadi satu `where(function ($q) { ... })`, lalu dirangkai AND.

## 7. Rancangan

### 7.1 Aturan penggabungan

AND/OR tidak dipilih pengguna per baris. Ia diturunkan dari kolom dan
operator, lalu **ditampilkan** supaya pengguna melihat hasil bacaannya.

Aturannya dua tingkat:

1. **Antar kolom yang berbeda: selalu AND.**
2. **Dalam kolom yang sama: ditentukan operator.**

| Operator | Digabung | Alasan |
|---|---|---|
| `=`, `contain` | **OR** | "status A atau B" adalah maksud yang wajar |
| `<=`, `>=` | **AND** | membentuk rentang: `>= 01-Mar AND <= 31-Mar` |
| `<>` | **AND** | "bukan A dan bukan B". Kalau OR, hasilnya selalu benar dan filternya tak berguna |
| `kosong`, `tidak kosong` | **AND** | pemeriksaan keberadaan; lebih dari satu per kolom tidak bermakna |

Bila satu kolom memuat campuran keduanya, kelompok OR dan kelompok AND
digabung dengan AND:

```
(kondisi OR … OR kondisi) AND kondisi AND … AND kondisi
```

Contoh lengkap. Baris filter:

```
Repair Status  =        On Progress
Repair Status  =        Waiting Part
Check In Date  >=       2026-03-01
Check In Date  <=       2026-03-31
Mitra          contain  telkom
PIC Name       <>       budi
```

menghasilkan:

```sql
(repair_statuses.status = 'On Progress' OR repair_statuses.status = 'Waiting Part')
AND STR_TO_DATE_EXPR(check_books.check_in_date) >= '2026-03-01'
AND STR_TO_DATE_EXPR(check_books.check_in_date) <= '2026-03-31'
AND LOWER(COALESCE(allproduct.MITRA,'')) LIKE '%telkom%'
AND (check_books.pic_name IS NOT NULL AND TRIM(check_books.pic_name) <> ''
     AND LOWER(check_books.pic_name) <> 'budi')
```

**Batas yang ditimbulkan:** tidak bisa menyatakan OR antar kolom yang
berbeda, misalnya "Mitra mengandung telkom ATAU PIC Name mengandung
budi". Sudah dikonfirmasi tidak dibutuhkan. Bila kelak diperlukan,
jalur perluasannya adalah menambah satu tingkat grup di atas struktur
ini, bukan mengganti aturan di atas.

### 7.2 Registry kolom

Satu daftar definisi kolom di server menjadi sumber tunggal untuk
**penyaringan, pengurutan, dan pencarian global**. Ini menghapus
duplikasi ekspresi SQL yang sekarang ada di tiga tempat (bagian 5.1).

Tiap entri memuat:

| Bagian | Guna |
|---|---|
| kunci | nama `data` pada kolom DataTables, mis. `check_in_date`, `crstatus` |
| label | teks yang dilihat pengguna, mis. "Check In Date" |
| ekspresi SQL | kolom atau ekspresi yang dibandingkan |
| ekspresi pencarian | opsional; dipakai pencarian global bila berbeda |
| tipe | `text`, `list`, `date`, atau `number` |
| sumber pilihan | untuk tipe `list`: tabel, kolom nama, dan penyaring posisi |

Registry menjalankan lima hal sekaligus:

1. mengisi dropdown kolom di UI;
2. menentukan operator yang boleh dipakai (bagian 7.3);
3. memilih ekspresi SQL yang benar per tipe (bagian 7.4);
4. menyediakan ekspresi untuk pencarian global;
5. menjadi **whitelist** — kunci kolom yang tidak ada di registry
   ditolak, sehingga tidak ada nama kolom dari browser yang pernah masuk
   ke SQL.

**Ekspresi pencarian terpisah** diperlukan karena satu kolom memang
berbeda: CBID dibandingkan sebagai `bigint` untuk filter, tetapi
pencarian global memakai `CAST(check_books.checkbook_id AS CHAR)`.
Hanya `id` yang memerlukannya; entri lain memakai ekspresi yang sama
untuk keduanya. *(Keputusan saya.)*

Isi registry, diturunkan dari definisi kolom DataTables di
`index.blade.php` baris 701–738 dan dari `select()` di
`checkbooklist()`:

| Kunci | Label | Ekspresi SQL | Tipe |
|---|---|---|---|
| `id` | CBID | `check_books.checkbook_id` | number |
| `check_in_date` | Check In Date | `check_books.check_in_date` | date |
| `mitra` | Mitra | `allproduct.MITRA` | text |
| `serialnumber` | Serial Number | `` allproduct.`Serial Number` `` | text |
| `pstaff_name` | Received By | `offcb.staff_name` | list |
| `wsstatus` | Warranty Status | `ws.status` | list |
| `battery_sn` | Additional Battery SN | `check_books.battery_sn` | text |
| `adaptors` | Additional Adaptor | `check_books.adaptors` | text |
| `others` | Others | `check_books.others` | text |
| `cbstaff_name` | Sales ACC | `offsales.staff_name` | list |
| `pic_name` | PIC Name | `check_books.pic_name` | text |
| `pic_no` | PIC Mobile No | `check_books.pic_no` | text |
| `problem_desc` | Problem Description | `check_books.problem_desc` | text |
| `action_plan` | Action Plan | `check_books.action_plan` | text |
| `arccountsplicer` | Arc Count Splicer | `check_books.arccountsplicer` | number |
| `category` | Repair Category | `repair_categories.category` | list |
| `target_date_completion` | Target Date of Completion | `check_books.target_date_completion` | date |
| `date_departure` | Date of Departure to Principal | `check_books.date_departure` | date |
| `date_arrival` | Date of Arrival from Principal | `check_books.date_arrival` | date |
| `proggress_remark` | Progress Remark | `check_books.proggress_remark` | text |
| `actual_date_completion` | Actual Date of Completion | `check_books.actual_date_completion` | date |
| `check_out_date` | Check Out Date | `check_books.check_out_date` | date |
| `work_order_approved_date` | WO Approved Date | `check_books.work_order_approved_date` | date |
| `crstatus` | Repair Status | `repair_statuses.status` | list |
| `payment_status` | Payment Status | `payment_statuses.status` | list |
| `wstatus` | WO Status | `work_order_statuses.status` | list |

26 kolom. `battery_sn` dan `adaptors` tidak tampil sebagai kolom grid —
keduanya ada di panel Details — tetapi **harus** ada di registry karena
pencarian global sudah mencarinya, dan registry kini menjadi sumber
tunggal untuk pencarian itu. Keduanya karena itu juga tersedia sebagai
kolom filter. *(Keputusan saya.)*

Kolom `Details`, `Action`, dan `Repair Service` tidak difilter: ketiganya
kontrol, bukan data.

**Sumber daftar pilihan untuk tipe `list`:** diambil dari **nilai yang
benar-benar muncul di hasil join**, bukan dari tabel acuan yang disaring
`deleted_at`. Sebabnya bagian 5.4: 510 baris memakai Received By yang
sudah soft-deleted dan 703 baris memakai Sales ACC yang sudah
soft-deleted. Kalau dropdown hanya berisi officer yang hidup, nama yang
terlihat di kolom tidak akan ada di filternya. Mengambil nilai yang
betul-betul muncul membuat setiap nama yang terlihat pasti bisa
difilter, dan daftarnya terpelihara sendiri. *(Keputusan saya.)*

~~**Received By dan Sales ACC dibatasi per posisi**, mengikuti yang sudah
dilakukan `create()` di controller yang sama: Sales ACC dari officer
berposisi `Sales`, Received By dari `Reciever, Preparer`.~~
*(Keputusan saya — **dibatalkan saat pelaksanaan, lihat RULING T3-A**.)*

**RULING T3-A (2026-12-23):** batasan posisi dihapus; daftar pilihan
officer memuat officer yang benar-benar hadir di kolom tersebut, apa pun
posisinya. Alasan: diukur di produksi, 30 baris memakai Received By
berposisi `Sales` dan 35 baris memakai Sales ACC berposisi
`Reciever, Preparer` (masing-masing satu officer berbeda). Batasan posisi
membuat dua nama itu terlihat di grid tapi mustahil difilter — 65 dari
2.044 baris. Ketidakcocokan itu sendiri kemungkinan besar galat entri,
dan menyembunyikan namanya justru membuat masalah kualitas data tak
terlihat. Entri registry tipe `list` tetap memuat penyaring sumber (nilai
yang hadir di hasil join), bukan sekadar nama tabel. `create()` di
controller tetap memisahkan per posisi: untuk entri data itu benar.

### 7.3 Operator per tipe

| Tipe | Operator |
|---|---|
| `text` | contain, =, <>, kosong, tidak kosong |
| `list` | =, <>, kosong, tidak kosong |
| `date` | =, <=, >=, <>, kosong, tidak kosong |
| `number` | =, <=, >=, <>, kosong, tidak kosong |

Untuk `text` pilihan awalnya `contain`; untuk tipe lain `=`. Pada tipe
`list` nilainya dipilih dari dropdown, bukan diketik.

`contain` tidak muncul pada tanggal dan angka, dan `<=` / `>=` tidak
muncul pada teks dan daftar, karena di sana keduanya tidak bermakna.
`kosong` dan `tidak kosong` tidak memerlukan nilai — kontrol nilainya
disembunyikan saat salah satunya dipilih.

### 7.4 Penerjemahan ke SQL per tipe

Nilai **selalu** lewat parameter binding. Yang berasal dari registry
hanyalah ekspresi kolomnya.

**`text`** — bandingkan dalam huruf kecil agar tidak bergantung pada
collation:

```
contain      : LOWER(COALESCE(<expr>, '')) LIKE ?          -- %nilai%
=            : LOWER(COALESCE(<expr>, '')) = ?
<>           : <expr> IS NOT NULL AND TRIM(<expr>) <> ''
               AND LOWER(<expr>) <> ?
kosong       : <expr> IS NULL OR TRIM(<expr>) = ''
tidak kosong : <expr> IS NOT NULL AND TRIM(<expr>) <> ''
```

**`<>` sengaja tidak meloloskan baris kosong.** Tanpa penjaga
`IS NOT NULL AND TRIM(...) <> ''`, filter "PIC Name <> budi"
mengembalikan 1.690 baris yang PIC-nya memang belum diisi (bagian 5.2) —
83% isi tabel, dan pengguna tidak akan curiga. `<>` berarti "terisi, dan
isinya bukan itu". Baris yang belum diisi dicari dengan operator
`kosong` tersendiri.

**`list`** — sama seperti `text` untuk `=`, `<>`, `kosong`, dan
`tidak kosong`, dibandingkan pada kolom nama hasil join. Baris yang
`payment_status_id`-nya `0` menghasilkan NULL dari join, jadi terhitung
`kosong` — itulah 94 baris di bagian 5.2.

**`date`** — ubah teks jadi tanggal lebih dulu, memakai ekspresi yang
sudah terbukti di kode sekarang:

```
<dateExpr> = COALESCE(
    STR_TO_DATE(<expr>, '%d-%b-%Y'),
    STR_TO_DATE(<expr>, '%Y-%m-%d')
)
```

lalu:

```
=, <=, >=    : <dateExpr> <op> ?                 -- nilai YYYY-MM-DD
<>           : <dateExpr> IS NOT NULL AND <dateExpr> <> ?
kosong       : <dateExpr> IS NULL
tidak kosong : <dateExpr> IS NOT NULL
```

Nilai yang tidak cocok pola `^\d{4}-\d{2}-\d{2}$` diabaikan, seperti
perilaku sekarang. Baris yang tanggalnya kosong atau tak terbaca
menghasilkan `NULL`, jadi `kosong` menangkap keduanya sekaligus —
konsisten dengan perlakuan `text`.

**`number`** — jaga dengan REGEXP sebelum `CAST`, seperti sekarang:

```
=, <=, >=    : <expr> REGEXP '^[0-9]+([.][0-9]+)?$'
               AND CAST(<expr> AS DECIMAL(15,2)) <op> ?
<>           : <expr> REGEXP '^[0-9]+([.][0-9]+)?$'
               AND CAST(<expr> AS DECIMAL(15,2)) <> ?
kosong       : <expr> IS NULL OR TRIM(<expr>) = ''
tidak kosong : <expr> IS NOT NULL AND TRIM(<expr>) <> ''
```

Satu nilai `arccountsplicer` bukan angka (bagian 5.1): ia tidak lolos
perbandingan apa pun, dan terhitung `tidak kosong`. Untuk `id` (CBID)
yang memang kolom `bigint`, bandingkan langsung tanpa REGEXP dan `CAST`.

### 7.5 Bentuk permintaan

Filter dikirim lewat `ajax.data` yang sudah ada di `index.blade.php`
baris 775–782, menambah satu parameter `filters` berupa array:

```js
d.filters = [
  { column: 'crstatus',      operator: '=',       value: 'On Progress' },
  { column: 'crstatus',      operator: '=',       value: 'Waiting Part' },
  { column: 'check_in_date', operator: '>=',      value: '2026-03-01' },
  { column: 'mitra',         operator: 'contain', value: 'telkom' },
  { column: 'pic_name',      operator: 'kosong',  value: '' }
];
```

Pencarian global tetap dikirim lewat `d.search.value` seperti sekarang
dan digabung dengan AND terhadap seluruh hasil filter.

Parameter lama `repair_status_ids`, `check_in_from`, `check_in_to`,
`arc_min`, dan `arc_max` dihapus; ketiga filter tetap itu digantikan
oleh pembangun filter. Tidak ada pemakai lain di repo — sudah diperiksa.

**Validasi di server** — setiap baris filter yang tidak lolos salah satu
syarat berikut **dibuang diam-diam**, tidak menggagalkan permintaan:

- `column` ada di registry;
- `operator` termasuk yang diizinkan untuk tipe kolom itu;
- `value` bukan string kosong, kecuali untuk `kosong` dan
  `tidak kosong` yang memang tidak memakai nilai;
- untuk `date`, `value` cocok `^\d{4}-\d{2}-\d{2}$`;
- untuk `number`, `value` lolos `is_numeric()`.

Membuang diam-diam dipilih supaya grid tidak pernah rusak oleh parameter
cacat. Agar kesalahan tidak tersembunyi, UI tidak pernah mengirim baris
yang belum lengkap (bagian 7.6). Batas jumlah baris filter: **20**, cukup
jauh di atas kebutuhan nyata dan mencegah permintaan yang dibuat-buat.

### 7.6 Tampilan

Panel filter yang ada sekarang (`<section class="cb-filter-panel">`)
dipertahankan kerangkanya: kotak pencarian global, lalu area filter, lalu
baris chip filter aktif dan tombol Reset. Yang diganti adalah isi area
filter — dari tiga kontrol tetap menjadi daftar baris yang bisa
ditambah.

Satu baris filter:

```
┌──────────────────┬─────────────┬──────────────────────────┬───┐
│ Repair Status  ▾ │ =         ▾ │ On Progress            ▾ │ × │
└──────────────────┴─────────────┴──────────────────────────┴───┘
```

Keseluruhan panel saat terisi:

```
┌─ Search & Filter ───────────────────────────────── [ciutkan ▲] ─┐
│  🔍 Cari di semua kolom…                                    [×] │
│                                                                 │
│  Repair Status  ▾ │ =        ▾ │ On Progress           ▾ │ ×   │
│      atau                                                       │
│  Repair Status  ▾ │ =        ▾ │ Waiting Part          ▾ │ ×   │
│      dan                                                        │
│  Check In Date  ▾ │ >=       ▾ │ 2026-03-01              │ ×   │
│      dan                                                        │
│  Mitra          ▾ │ contain  ▾ │ telkom                  │ ×   │
│                                                                 │
│  [+ Tambah filter]                                              │
│                                                                 │
│  Repair Status: On Progress, Waiting Part ×                     │
│  Check In ≥ 2026-03-01 ×   Mitra berisi "telkom" ×              │
│                                    Reset filters                │
└─────────────────────────────────────────────────────────────────┘
```

Perilaku:

- **Kata "dan" / "atau" muncul di antara baris**, bukan sebagai pilihan
  melainkan sebagai keterangan hasil bacaan. Inilah yang membuat aturan
  7.1 kasatmata dan mencegah salah tafsir.
- Baris dengan kolom yang sama ditampilkan **berdampingan** dan diberi
  penghubung "atau"; pindah kolom otomatis mengelompokkan ulang.
- Kontrol nilai mengikuti tipe kolom: dropdown Select2 untuk `list`,
  `<input type="date">` untuk `date`, `<input type="number">` untuk
  `number`, teks biasa untuk `text`. Untuk `kosong` dan `tidak kosong`
  kontrol nilai disembunyikan.
- Mengganti kolom akan mengosongkan nilai dan menyetel ulang daftar
  operator, karena operator dan bentuk masukannya ikut berubah.
- **Baris yang belum lengkap tidak dikirim** dan tidak memicu
  permintaan. Baris baru karena itu tidak mengubah hasil sampai
  nilainya diisi.
- Permintaan dikirim setelah jeda **300 ms** sejak ketikan terakhir,
  mengikuti pola debounce yang sudah dipakai kotak pencarian.
- Chip filter aktif dan tombol Reset meneruskan mekanisme yang sudah
  ada; chip untuk kolom yang sama digabung dalam satu chip seperti
  contoh di atas.
- Atribut aksesibilitas yang sudah ada dipertahankan: pengumuman
  `#cb-live-status` diperbarui saat jumlah hasil berubah, dan tombol
  hapus baris punya label yang menyebut kolomnya.

**Panel yang bisa diciutkan termasuk lingkup dan harus dibangun.** Hari
ini kemampuan itu belum ada sama sekali di `index.blade.php` — tidak ada
kontrol collapse maupun state tersimpan. Dengan sampai 20 baris filter
ini kebutuhan, bukan hiasan: tanpanya panel mendorong tabel jauh ke
bawah, yang persis anti-sasaran di bagian 4. Kondisi terciutkan
disimpan di `localStorage` supaya bertahan antar reload. *(Keputusan
saya.)*

### 7.7 Alur di server

`checkbooklist()` tetap menjadi satu-satunya pintu untuk grid.
Urutannya:

1. baca `filters` dari request;
2. validasi dan buang baris cacat (7.5);
3. kelompokkan baris per kolom;
4. untuk tiap kelompok, pisahkan operator OR (`=`, `contain`) dari
   operator AND (`<=`, `>=`, `<>`, `kosong`, `tidak kosong`);
5. operator OR jadi satu `where(function ($q) { … orWhere … })`;
   operator AND dirangkai langsung;
6. rangkai seluruh kelompok dengan AND ke query dasar bersama (7.8);
7. pencarian global digabung AND seperti sekarang, memakai ekspresi
   pencarian dari registry.

Perhitungan `iTotalRecords` dan `iTotalDisplayRecords` tidak berubah
bentuknya: yang pertama menghitung seluruh baris, yang kedua menghitung
hasil setelah filter.

### 7.8 Export mengikuti filter

Hari ini `CheckbookController@export()` membuat `new CheckbookExport`
tanpa argumen, dan `CheckbookExport::view()` **membangun query-nya
sendiri** — bukan memakai query list. Kedua query itu tidak sama:

| | Query list | Query export |
|---|---|---|
| join `work_orders` | ada | **tidak ada** |
| join `types` | **tidak ada** | ada |
| kolom tambahan | — | Type, Brand (`MERK`), Model (`NAMA ITEM`), Warranty Date |
| urutan | `check_books.checkbook_id` | `check_books.id desc` |

Jadi daftar join halaman ini ditulis dua kali dengan isi yang berbeda
sedikit. Menjaga dua query tetap sinkron adalah cara yang pasti gagal;
yang dipakai adalah **satu query dasar bersama**.

**Sudah diverifikasi aman.** Join `work_orders` memakai `checkbook_id`,
yang berpotensi menggandakan baris bila satu check book punya lebih dari
satu work order. Hasil pemeriksaan di data nyata:

| | Baris |
|---|---:|
| `check_books` aktif | 2.044 |
| setelah `leftJoin work_orders` | 2.044 |
| `checkbook_id` dengan lebih dari satu work order | **0** |
| gabungan kesepuluh join (list + export) | **2.044** |

*(Pengukuran di atas dilakukan saat join `work_orders` masih ada. **RULING
T9-E** kemudian membuangnya, menyisakan **sembilan** join; jumlah barisnya
tetap 2.044, karena join itu sendiri sudah terbukti tidak menggandakan.)*

Jadi gabungan join dari kedua query tidak menggandakan baris, dan satu
query dasar bisa melayani keduanya.

Rancangannya:

- **Satu query dasar bersama** memuat gabungan ~~kesepuluh~~ **kesembilan**
  join (lihat **RULING T9-E**), dipakai
  `checkbooklist()` dan `CheckbookExport`. Masing-masing tetap memilih
  kolomnya sendiri: grid 24 kolom, Export 28 kolom.
- **`CheckbookExport` menerima filter dan pencarian** sebagai argumen
  konstruktor, lalu menerapkan penerjemah filter yang sama persis
  (7.4) dan aturan penggabungan yang sama (7.1). Karena penerjemahnya
  satu, hasil Export tidak bisa menyimpang dari layar — bukan karena
  dijaga, tapi karena memang satu sumber.
- **Filter berjalan ke Export lewat query string** pada tautan Export
  yang sudah ada, yang memang `GET`. UI menyusun ulang tautan itu setiap
  kali filter berubah. Dengan batas 20 baris filter, panjang URL-nya
  masih jauh di bawah batas praktis.
- **Validasi di server identik** dengan 7.5, termasuk whitelist. Jalur
  `GET` tidak boleh lebih longgar daripada jalur `POST`.
- **Export juga mengikuti urutan yang sedang aktif di grid**, dikirim
  lewat query string yang sama. Alasannya sama dengan filter: berkasnya
  harus cocok dengan layar. Ini sekaligus menyeragamkan urutan Export
  yang sekarang berbeda dari grid. *(Keputusan saya; mudah dilepas
  kalau tidak diinginkan.)*
- **Nama berkas tidak berubah.**

Keempat kolom khusus Export tetap tidak bisa difilter (bagian 3).

## 8. Yang diserahkan ke pelaksana

- Nama kelas dan berkas untuk registry, penerjemah filter, dan query
  dasar bersama, serta pembagiannya ke berapa berkas. Yang penting:
  registry menjadi sumber tunggal untuk filter, pengurutan, dan
  pencarian global, sehingga `$sortableMap`, `$dateColumns`, dan
  `$searchableColumns` yang sekarang bisa dihapus.
- Struktur data persisnya untuk entri registry (array asosiatif atau
  objek kecil), termasuk bentuk penyaring sumber pilihan.
- Penataan CSS di dalam panel, mengikuti kelas `cb-*` yang sudah ada,
  termasuk tampilan kontrol ciutkan.
- Apakah daftar nilai untuk tipe `list` dikirim bersama halaman atau
  diambil lewat permintaan terpisah. Karena sumbernya kini `DISTINCT`
  dari hasil join (7.2), ukurannya tidak lagi sekecil tabel acuan —
  ukur dulu sebelum memutuskan.
- Teks pesan pada empty state ketika filter tidak menghasilkan apa pun.
- Nama database test dan cara membuatnya (bagian 9.1).

## 9. Pengujian

Halaman Check Book hari ini **tidak punya satu pun test fungsional**.
Perubahan ini menyentuh jalur baca yang dipakai setiap hari, jadi
pengujian ditulis lebih dulu.

### 9.1 Yang harus dibereskan sebelum menulis test apa pun

**`phpunit.xml` tidak menetapkan koneksi database, dan tidak ada
`.env.testing`.** Artinya test apa pun yang menyentuh database akan
memakai `.env`, yaitu `repairwo_db` yang berisi 2.044 baris nyata — dan
`RefreshDatabase` di sana akan **menghapus data produksi**. Ini harus
diperbaiki sebagai langkah pertama, sebelum satu pun test database
ditulis:

- tambahkan koneksi test tersendiri yang menunjuk database terpisah
  (mis. `repairwo_db_test`), ditetapkan **eksplisit di `phpunit.xml`**
  supaya tidak bergantung pada isi `.env` siapa pun;
- skemanya dibangun dari migration yang sudah lengkap
  (`php artisan migrate`), bukan dari dump `.sql`;
- tabel acuan diisi `ReferenceDataSeeder` yang sudah ada.

SQLite bukan jalan keluar: bagian 7.4 bergantung pada `STR_TO_DATE`,
`REGEXP`, dan `CAST(... AS DECIMAL(15,2))`, yang semuanya khas MySQL.
Pengujian kebenaran tanggal dan angka **harus** jalan di MySQL.

### 9.2 Fixture

Belum ada factory untuk `CheckBook` maupun `allproduct` —
`database/factories/` hanya berisi `UserFactory.php`. Keduanya perlu
dibuat, bersama seeder fixture yang nilainya **ditentukan sendiri**,
bukan diambil dari data nyata. Dua test yang polanya dirujuk
(`ProductGridContractTest`, `ProductWriteMappingTest`) murni Reflection
dan regex atas isi blade — keduanya tidak menyentuh database sama
sekali, jadi tidak memberi pola untuk assertion berbasis baris.

Fixture harus memuat, secara sengaja:

- tanggal yang **urutan hurufnya berlawanan dengan urutan waktunya**,
  misalnya `28-Oct-2020` dan `02-Apr-2024`;
- `arccountsplicer` bernilai `9` dan `100`, plus satu yang bukan angka;
- baris dengan `pic_name` kosong dan baris tanpa Payment Status;
- officer yang sudah soft-deleted tetapi masih dirujuk baris;
- officer dengan posisi `Sales` dan `Reciever, Preparer`.

Officer dan nama pelanggan di fixture **dibuat sendiri**, bukan disalin
dari data nyata — ketiga tabel itu sengaja tidak masuk seeder karena
memuat data pribadi (bagian 5.6).

### 9.3 Yang harus tertutup

Seluruhnya hanya membaca.

- **Aturan penggabungan (7.1).** Dua kondisi `=` pada kolom yang sama
  menghasilkan OR; `>=` dan `<=` pada kolom yang sama menghasilkan
  rentang AND; dua `<>` pada kolom yang sama menghasilkan AND; kolom
  berbeda selalu AND. Diperiksa dari baris mana yang muncul pada
  fixture, bukan dari bentuk SQL-nya.
- **Kebenaran tanggal.** Inilah inti masalahnya: filter
  `check_in_date >= 2026-03-01` tidak boleh meloloskan `28-Oct-2020`.
- **Kebenaran angka.** `arccountsplicer >= 100` tidak boleh meloloskan
  `9`, dan baris yang nilainya bukan angka tidak ikut.
- **Perlakuan kolom kosong (7.4).** `pic_name <> 'budi'` **tidak**
  meloloskan baris yang `pic_name`-nya kosong; `kosong` meloloskan
  tepat baris-baris itu; `tidak kosong` adalah pelengkapnya. Sama untuk
  Payment Status yang `id`-nya `0`.
- **Whitelist.** Kunci kolom di luar registry ditolak; operator di luar
  daftar untuk tipe itu ditolak; keduanya tanpa menggagalkan permintaan.
  Diuji pada jalur `POST` **dan** jalur `GET` Export.
- **Registry utuh.** Setiap kunci di registry benar-benar ada sebagai
  kolom `data` pada definisi DataTables di view, kecuali `battery_sn`
  dan `adaptors` yang memang tidak tampil di grid (7.2); dan setiap
  kolom data di view punya entri registry kecuali Details, Action, dan
  Repair Service. Ekspektasinya diambil dari view, bukan dari registry,
  supaya pengujiannya tidak sekadar mengulang nilai yang diuji.
  **Hanya kunci yang dicocokkan, bukan tipe:** atribut `data-type` di
  `<th>` menandai Received By, Sales ACC, dan Repair Category sebagai
  `string` sedangkan registry menandai ketiganya `list`, dan menyamakan
  keduanya bukan bagian dari perubahan ini. *(Keputusan saya.)*
- **Daftar pilihan `list`.** Setiap nama yang muncul di kolom grid ada
  di daftar pilihan kolom itu — termasuk nama officer yang sudah
  soft-deleted (5.4). ~~Dan daftar Received By tidak memuat officer
  berposisi `Sales`, begitu pula sebaliknya.~~
  *(Kalimat terakhir **dibatalkan saat pelaksanaan, lihat RULING T3-A**:
  pembatasan per posisi dihapus, jadi tidak ada test yang menuntutnya.)*
- **Export mengikuti filter.** Dengan filter yang sama, himpunan
  `checkbook_id` di hasil Export **identik** dengan yang dikembalikan
  `checkbooklist` tanpa pagination. Ini test yang paling berharga di
  daftar ini: ia yang menjaga agar kedua jalur tidak pernah menyimpang
  lagi.
- **Query dasar bersama tidak menggandakan baris.** Tanpa filter apa
  pun, jumlah baris sama dengan jumlah `check_books` aktif. Ini menjaga
  agar penambahan join di kemudian hari tidak diam-diam menggelembungkan
  hitungan.
- **Role.** Viewer tetap menerima 200 dan tetap mendapat baris dari
  `checkbooklist` ketika filter aktif, dan tetap bisa Export.

### 9.4 Pemeriksaan mutasi

Setelah hijau, jalankan pemeriksaan mutasi seperti pada katalog Product:
rusak satu hal secara sengaja dan pastikan suite berubah merah.
Minimal:

| Mutasi | Harus tertangkap oleh |
|---|---|
| tukar OR jadi AND di satu kelompok | test aturan penggabungan |
| buang pembungkus `STR_TO_DATE` | test kebenaran tanggal |
| buang penjaga REGEXP sebelum `CAST` | test kebenaran angka |
| buang penjaga `IS NOT NULL` pada `<>` | test perlakuan kolom kosong |
| hapus satu entri whitelist | test whitelist |
| terapkan filter ke list tapi tidak ke Export | test Export mengikuti filter |

Test yang ditulis setelah kode tidak terbukti bisa menangkap apa pun
sampai terlihat gagal.

---

## Lampiran: keputusan yang saya ambil sendiri

Dicatat terpisah supaya mudah ditinjau. Semuanya bisa dibatalkan.

| # | Keputusan | Bagian |
|---|---|---|
| 1 | Pencarian global ikut disatukan ke registry; `id` punya ekspresi pencarian tersendiri | 7.2 |
| 2 | `battery_sn` dan `adaptors` tetap di registry, dan karena itu bisa difilter | 7.2 |
| 3 | Daftar pilihan diambil dari nilai yang benar-benar muncul, bukan dari tabel acuan | 7.2 |
| 4 | Received By dan Sales ACC dibatasi per posisi officer | 7.2 |
| 5 | Panel yang bisa diciutkan masuk lingkup, state di `localStorage` | 7.6 |
| 6 | Export juga mengikuti urutan grid, bukan hanya filter | 7.8 |
| 7 | Test keutuhan registry mencocokkan kunci saja, bukan tipe | 9.3 |

## Jawaban yang diputuskan pengguna

| Pertanyaan | Jawaban |
|---|---|
| Apakah `<>` meloloskan baris yang kolomnya kosong? | Tidak, plus operator `kosong` / `tidak kosong` (7.3, 7.4) |
| Sejauh mana pengujiannya? | Database test terpisah di MySQL, dengan factory dan fixture (9.1, 9.2) |
| Apakah Export ikut tersaring? | Ya (7.8) |
| Pernahkah butuh OR antar kolom berbeda? | Tidak pernah (3, 7.1) |
