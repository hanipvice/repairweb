# Rancangan: Stok Sparepart

**Tanggal:** 2026-12-24
**Status:** disetujui, siap disusun rencananya

---

## 1. Maksud dan alasannya

Stok sparepart hari ini hidup di dua berkas Excel yang diisi tangan:
`MAP - Spareparts SUMITOMO 2026.xlsx` dan
`Sparepart Splicer Sendun Tumtec 2026.xlsx`. Teknisi mengambil part dari
lemari, lalu mencatatnya sendiri di berkas itu. Jumlah stok dihitung dengan
`COUNTIF` atas rentang baris yang ditulis manual.

Cara itu sudah mulai meleset, dan bisa dibuktikan. Di sheet `Mainboard`,
kelompok Z2C dihitung dua kali dengan rentang berbeda:

| sel | rumus | hasil |
|---|---|---|
| `M3` (Used) | `=COUNTIF(J5:J15,"Used")` | 5 |
| `N3` (Remaining Stock) | `=COUNTIF(J4:J15,"Stock")` | benar |

`J4` berisi `"Used"`, tetapi rentang Used mulai dari `J5`. Jadi angka terpakai
menunjukkan 5 padahal sebenarnya 6. Dua kolom bersebelahan, dua rentang
berbeda, satu di antaranya salah. Tidak ada yang akan menyadarinya sampai
seseorang menghitung ulang isi lemari.

Yang diminta: satu tempat untuk mencatat stok, diisi oleh orang yang benar-benar
memegang barangnya, dengan angka yang tidak bisa menyimpang dari catatannya.

### Yang sudah ada di aplikasi, dan yang belum

Separuh persoalan ini sebenarnya sudah tercatat di aplikasi, oleh orang lain,
belakangan:

- `work_orders` punya `part_1_name` sampai `part_4_name`. Terisi pada **788 dari
  1.809** Work Order.
- Sampel yang dicocokkan: `WO.RPR.MAP.26.0012` tercatat
  `part_1_name = "Main Circuit Board Z2C"` — persis sama dengan baris Used di
  sheet `Mainboard`.

Jadi "part apa yang terpakai" dicatat dua kali. Yang sama sekali belum ada di
aplikasi adalah **sisi stoknya**: berapa yang masih di lemari.

Tabel `parts` (1 baris contoh bernama "tes") dan `detail_work_orders` (0 baris)
sudah ada sejak lama tetapi tidak pernah dipakai.

---

## 2. Tujuan

- Teknisi mencatat pengambilan part saat mengambilnya, dari ponsel, di tempat.
- Sisa stok tiap jenis part selalu bisa dilihat tanpa membuka Excel.
- Tiap jenis part punya batas minimum sendiri; saat tersentuh, aplikasi
  menandainya untuk admin.
- Riwayat tiap unit fisik tetap utuh: part ini pergi ke splicer mana, untuk
  pelanggan mana, kapan, diambil siapa — atau, kalau bukan dipakai, ke mana
  perginya.
- Rentang waktu "sudah dipesan, belum datang" terlihat, sehingga angka stok
  rendah tidak pernah dibaca tanpa konteks.

## 3. Bukan tujuan

- Aplikasi tidak mengirim apa pun ke principal. Pemesanan tetap dilakukan admin
  lewat jalur yang sudah ada sekarang.
- **Stok tidak menyimpan harga.** Harga part di Work Order tetap diketik admin
  seperti sekarang (lihat 7.4).
- Tidak ada nilai persediaan atau akuntansi stok.
- Tidak ada lokasi rak atau denah lemari.
- Tidak menyentuh katalog produk (Product1–Product20) maupun Loan Book.
- Tidak memindahkan Check Book atau Work Order ke bentuk lain.

## 4. Anti-tujuan

Hal-hal yang membuat fitur ini gagal meskipun berjalan secara teknis:

- **Teknisi kembali ke Excel.** Kalau mencatat di aplikasi lebih lambat atau
  lebih merepotkan daripada mengetik satu baris di spreadsheet, fitur ini mati
  dalam dua minggu dan menyisakan catatan setengah jadi yang lebih buruk
  daripada keadaan sekarang.
- **Pencatatan mensyaratkan Work Order.** Dari 62 nomor WO yang ada di kedua
  workbook, hanya **19** yang sudah ada di tabel `work_orders`; **43 belum**.
  Teknisi memang rutin mengambil part sebelum WO dibuat. Kalau WO disyaratkan,
  dua pertiga kejadian nyata tidak bisa dicatat.
- **Pencatatan mensyaratkan Check Book.** Alasan yang sama, satu tingkat lebih
  halus: part kadang diambil untuk unit pinjaman, unit kantor sendiri, atau
  stok meja kerja yang tidak punya Check Book. Kalau dipaksa, teknisi akan
  mencatatnya di luar aplikasi.
- **Angka stok disimpan sebagai angka.** Begitu ada bilangan yang bisa diperbarui
  terpisah dari kejadiannya, penyimpangan yang sama seperti `COUNTIF` tadi akan
  terjadi lagi — kali ini tanpa spreadsheet untuk diperiksa ulang.
- **Satu-satunya jalan keluar dari lemari adalah "terpakai".** Part juga hilang,
  rusak, dan dikembalikan ke principal. Tanpa cara mencatatnya, orang akan
  menyunting basis data langsung begitu angka tidak cocok dengan isi lemari.
- **Peringatan stok yang bisa dibungkam selamanya.** Pesanan yang batal atau
  datang kurang harus bisa dikoreksi; kalau tidak, satu tanda "dipesan" yang
  basi akan menutupi kekurangan stok part itu untuk seterusnya.
- **Dua catatan untuk satu kejadian.** Kalau nama part tetap diketik manual di
  Work Order sementara pengambilannya juga dicatat, masalah lama cuma pindah
  tempat.

---

## 5. Batasan

**Teknis.** Laravel 8, PHP 7.3, MySQL 5.7, AdminLTE 3 di atas Bootstrap 4.6,
DataTables 1.10.x server-side. PHP 7.3 berarti: tanpa typed property, tanpa
`match`, tanpa nullsafe, tanpa named argument. Tipe kembalian method boleh.
`maatwebsite/excel` sudah terpasang dan dipakai untuk impor/ekspor.

**Otorisasi — ini jebakan utamanya.** Penegak otorisasi yang sebenarnya adalah
`App\Http\Middleware\DenyViewerWrites`, dan ia bertanya satu hal saja:
`User::canModifyData()` (app/Models/User.php:48), yang mengizinkan
`administrator` dan `staff`.

Diukur langsung di `routes/web.php`: `role:administrator,staff` muncul di **54
tempat, dan ke-54-nya `Route::get`** — halaman form belaka. Setiap penulisan
sungguhan (`checkbook.store` di baris 78, `checkbook.destroy` 80,
`checkbook.update` 81, `workorder.update`, seluruh tulis katalog produk dan
master data) hanya dijaga `auth` plus `DenyViewerWrites`.

**Akibatnya: menambahkan `teknisi` ke `canModifyData()` memberi teknisi akses
tulis ke seluruh aplikasi.** Jangan lakukan itu. Yang benar: buat
`DenyViewerWrites` sadar-wilayah — teknisi hanya lolos pada route stok, dan
ditolak di semua jalur tulis lain. Middleware itu sudah mencegat setiap
`POST/PUT/PATCH/DELETE`, jadi tidak perlu menyentuh route satu per satu.

`tests/Feature/RoleAccessTest.php:64` memakai kata `'teknisi'` sebagai contoh
**peran tak dikenal** (`$unknown`) untuk membuktikan daftar putih menolak apa
pun yang tidak dikenali. Test itu akan gagal dan harus disesuaikan; maksud
aslinya — peran tak dikenal ditolak — harus tetap terjaga.

**Peran yang ada sekarang.** Kolom `users.role` adalah
`enum('administrator','staff','viewer')` — 6 administrator, 1 staff, 7 viewer.
`UserManagementController` memvalidasi `in:administrator,staff,viewer` di baris
84 dan 111. Jabatan di `positions` hanya tiga: Reciever/Preparer, Sales,
Approval. **Tidak ada teknisi di mana pun.** Menambah nilai ke enum berarti
migration yang mengubah definisi kolom, dan validasi di kedua baris itu ikut
berubah. Akun teknisi dibuat admin lewat User Management setelah migration.

**Data uji.** Ikuti pola yang sudah ada: database test terpisah
`repairwo_db_test`, dipatok di `phpunit.xml:25` dan dijaga `tests/TestCase.php:25`.
Tabel `officers`, `customer_names`, dan `users` berisi data pribadi nyata dan
tidak boleh masuk seeder — fixture membuat orang fiktif lewat factory.

**Data kotor.** `allproduct.MITRA` membawa carriage return di ujung pada
**4.494 dari 8.064** baris. Impor apa pun yang mencocokkan teks dengan tabel itu
harus menormalkan dulu; `CheckbookFilter::ekspresiTeks()` sudah melakukan hal
yang sama dan bisa dipakai ulang.

**Kode mati yang membatasi 7.4.** `WorkorderController::store()` menulis
`total_parts_price`, `shipment_address`, `insurance_price`, `officer_id`,
`shipment_type` — kolom yang tidak ada di tabel `work_orders`. Jadi pembuatan WO
lewat jalur itu memang sudah tidak jalan. Bagian 7.4 realistis hanya menyangkut
form edit, grid, dan PDF.

---

## 6. Pendekatan yang dipertimbangkan

### A. Satu baris per unit fisik — **dipilih**

Tiap mainboard, tiap LCD, tiap baterai punya barisnya sendiri. Nomor seri
menjadi kolom yang boleh kosong: part Sumitomo mengisinya, Sendun/Tumtec tidak.
Stok bukan angka yang disimpan melainkan hasil `COUNT` atas baris berstatus
tersedia.

Dipilih karena penyakit yang dibawa ke sini adalah angka yang meleset dari
kenyataan. Dengan bentuk ini penyimpangan itu mustahil secara struktur, bukan
dicegah dengan kehati-hatian. Riwayat tiap unit utuh, dan impor dari Excel
lurus: baris menjadi baris.

Harganya: menerima 20 kabel LCD membuat 20 baris yang isinya sama. Ditangani di
layar penerimaan — admin mengisi jumlah sekali, aplikasi yang membuat barisnya.
Jumlah baris awal 687 dan tumbuh pelan; tidak relevan bagi MySQL pada skala ini.

### B. Kartu stok dengan jumlah

Tiap jenis part menyimpan satu angka; tiap kejadian masuk-keluar menjadi baris
pergerakan. Lebih ringkas untuk barang tak berseri.

Ditolak karena identitas tiap unit hilang, dan justru di situlah data Sumitomo
paling rapi: `S/N Part` tercatat bersama WO dan nomor seri splicer. Hubungan itu
harus ditempel lewat tabel tambahan, yang akhirnya mengembalikan rancangan ke
bentuk A lewat jalan memutar. Impor dari Excel juga tidak lurus: 687 baris harus
dirombak menjadi jumlah plus riwayat.

### C. Campuran

Part berseri memakai A, yang tak berseri memakai B, ditentukan per jenis part.

Ditolak karena setiap layar dan setiap aturan jadi punya dua jalur: dua cara
menampilkan stok, dua cara mengambil, dua cara menerima, dua kali test. Untuk
katalog 92 jenis part, itu mesin yang jauh lebih besar daripada masalahnya.

---

## 7. Rancangan

### 7.1 Data

**Jenis part (data induk).** Satu baris per jenis, 92 baris awal. Isinya: nama,
merek, model splicer yang cocok (Z2C, Z1C, T400S, FST-16S, SD-400S, SD-600S,
Accessories), penanda berseri atau tidak, dan **batas minimum**. Tidak ada
harga.

Batas minimum kosong berarti "tidak usah ditandai". Admin mengisinya bertahap;
fitur tetap berguna sejak hari pertama meski batasnya belum lengkap.

**Unit part (stok fisik).** Satu baris per barang. Isinya: jenis part, nomor seri
(boleh kosong), status, dan kapan masuk. Perjalanan satu baris:

```
dipesan ──(barang datang)──→ di lemari ──(keluar)──→ keluar
   │
   └──(pesanan batal / datang kurang)──→ batal
```

- **dipesan** — sudah dipesan ke principal, belum datang. Belum bisa diambil,
  tetapi terlihat. Kata "Ordered" sebenarnya sudah ada di keterangan tiap sheet
  Excel tetapi **tidak pernah dipakai satu kali pun** sebagai status baris.
- **batal** — pesanan yang tidak jadi atau datang kurang. Baris mati, tidak
  dihitung di mana pun, tetapi jejaknya tinggal.
- **di lemari** — tersedia. **Hanya status inilah yang dihitung sebagai stok.**
- **keluar** — tidak lagi di lemari, dengan **sebab** yang wajib diisi: dipakai,
  hilang, rusak, atau dikembalikan ke principal.

Menyatukan empat sebab itu di bawah satu status berarti satu jalan keluar, satu
tempat memeriksa, dan satu perhitungan stok. Menambah sebab baru nanti tidak
mengubah bentuk datanya.

**Pengambilan (sebab "dipakai").** Dicatat: siapa yang mengambil, kapan, dan
untuk **Check Book mana** — tetapi Check Book itu **boleh kosong**. Kalau kosong,
keterangan wajib diisi (unit pinjaman, unit kantor, stok meja kerja). Nomor WO
tidak disimpan di sini; ia dibaca lewat Check Book saat dibutuhkan, sehingga
tetap benar meski WO baru dibuat seminggu kemudian.

Pengambilan bisa dibatalkan: unit kembali ke status di lemari, dan
pembatalannya meninggalkan jejak. Teknisi boleh membatalkan pengambilannya
sendiri selama Check Book-nya masih dalam perbaikan; staff dan administrator
boleh membatalkan yang mana pun.

**Koreksi hitungan awal.** Impor memuat 687 baris "Stock" sebagai kebenaran awal,
padahal premis seluruh pekerjaan ini adalah bahwa spreadsheet itu sudah meleset
dari isi lemari. Tidak perlu layar khusus: setelah hitung fisik pertama,
selisihnya dirapikan dengan dua tindakan yang sudah ada — **keluar dengan sebab
hilang** untuk yang kurang, dan **terima barang** untuk yang lebih.

### 7.2 Peran

Peran baru: **teknisi**. Boleh melihat stok dan mencatat pengambilan. Tidak boleh
menyentuh Check Book, Work Order, katalog produk, atau pengaturan apa pun —
ditegakkan di server lewat `DenyViewerWrites` yang sadar-wilayah (bagian 5),
bukan dengan menambahkannya ke `canModifyData()`.

| | lihat stok | catat ambil | batal ambil | terima barang | tandai dipesan | batal pesan | catat hilang/rusak/kembali | kembalikan ke lemari | atur batas | kelola jenis |
|---|---|---|---|---|---|---|---|---|---|---|
| teknisi | ya | ya | miliknya sendiri | tidak | tidak | tidak | tidak | tidak | tidak | tidak |
| staff | ya | ya | ya | ya | ya | ya | ya | ya | tidak | tidak |
| administrator | ya | ya | ya | ya | ya | ya | ya | ya | ya | ya |
| viewer | ya | tidak | tidak | tidak | tidak | tidak | tidak | tidak | tidak | tidak |

"kembalikan ke lemari" adalah koreksi atas catat keluar (part yang dikira hilang
ketemu lagi), bukan pengembalian ke principal yang ada di kolom sebelumnya.
"kelola jenis" adalah tambah dan sunting jenis part, termasuk merek dan model
cocok yang tidak pernah diisi impor.

### 7.3 Layar

**Ambil part (teknisi, ponsel).** Dua langkah.

Langkah pertama menampilkan unit yang sedang dikerjakan — Check Book berstatus
*On Progress by TME* (**64 baris** saat ini), *Wait Approval* (15), dan *On
Progress by Principal* (3): ketiganya unit yang masih di tangan bengkel. Tiap
baris menunjukkan CBID, merek dan model, nomor seri unit, dan nama pelanggan.
Ada pencarian untuk CBID atau nomor seri, yang juga menjangkau status lain —
perbaikan ulang pada unit yang sudah selesai tetap bisa ditemukan. Daftar tidak
disaring per teknisi: aplikasi belum tahu siapa mengerjakan apa, dan 64 baris
masih terbaca di satu layar.

Di langkah ini juga ada jalan keluar **"bukan untuk unit pelanggan"**, yang
meminta keterangan bebas alih-alih Check Book.

```
┌──────────────────────────────┐
│ Unit yang saya kerjakan      │
├──────────────────────────────┤
│ > 2046 · Sumitomo Z2C        │
│   844911509051               │
│   PT. Hasina Karya Sejahtera │
│                              │
│ > 2041 · Tumtec FST-16S      │
│   844916616004               │
│   PT. Tritama Aji Laksana    │
├──────────────────────────────┤
│   Tambah part ke unit ini    │
│   Bukan untuk unit pelanggan │
└──────────────────────────────┘
```

Langkah kedua memilih partnya. Daftar diurutkan agar part yang cocok dengan
model unit itu muncul lebih dulu — teknisi yang sedang memegang Z2C hampir
selalu mencari part Z2C. Tiap baris menunjukkan sisa di lemari. Part berseri
menanyakan unit mana; yang tidak berseri cukup "ambil satu".

**Daftar stok (semua peran).** Satu baris per jenis part: nama, merek, sisa di
lemari, jumlah yang sedang dipesan, batas minimum. Yang sudah menyentuh batas
ditandai. Ini layar untuk menjawab "masih ada tidak?" tanpa bermaksud mengambil
apa pun — kebutuhan yang terpisah dari alur ambil, dan sengaja tidak digabung.

**Perlu dipesan (admin).** Saringan dari daftar stok: jenis part yang sisanya
sudah menyentuh atau di bawah batas **dan** belum ada yang berstatus dipesan.
Dari sini admin menandai "sudah saya pesan" beserta jumlahnya, yang membuat
sejumlah baris berstatus dipesan — dan bisa membatalkannya kembali, seluruhnya
atau sebagian.

**Terima barang (admin).** Memilih jenis part dan jumlah yang datang. Kalau ada
baris berstatus dipesan, baris itu yang berubah menjadi di lemari; sisanya yang
tidak ikut datang dibiarkan dipesan atau ditandai batal, admin yang memutuskan.
Kalau tidak ada baris dipesan sama sekali, baris baru dibuat — barang bisa saja
datang tanpa pernah tercatat dipesan, dan itu tidak boleh menghalangi
pencatatan. Part berseri meminta nomor serinya satu per satu di langkah ini.

**Catat keluar (admin/staff).** Untuk part yang hilang, rusak, atau dikembalikan
ke principal: pilih unitnya, pilih sebabnya, beri keterangan.

### 7.4 Sambungan ke Work Order

Kolom `part_1_name` sampai `part_4_name` berhenti diketik manual: namanya
**disalin dari catatan stok saat Work Order disimpan**, dan di form tampil
terkunci. **Harganya tetap diketik admin** di sebelahnya, seperti sekarang.

Disalin, bukan dibaca ulang setiap kali, karena dua alasan yang terukur:

- `WorkorderController::workorderlist()` **mencari dan mengurutkan grid langsung
  di SQL** atas `work_orders.part_1_name`, `part_1_price`, dan `total_parts`
  (baris 309, 317, 363, 371, 390–392). Nilai yang murni turunan akan merusak
  pencarian dan pengurutan server-side itu.
- Kutipan PDF dikirim ke pelanggan (`work_orders.email_to`, route `sendemail`).
  Dokumen yang sudah terkirim tidak boleh berubah sendiri karena ada
  pencatatan stok menyusul.

Di resources/views/pdf/workorder.blade.php:267 baris part hanya dicetak kalau
`part_N_price` tidak kosong dan bukan `'0'`. Karena harga tetap diketik admin,
perilaku itu tidak berubah dan templat PDF tidak disentuh.

Hanya ada **empat slot**, dan PDF punya empat baris. Rata-rata di Excel sekitar
1,2 part per WO, jadi ini kasus ujung. Dua unit dari jenis yang sama mengisi dua
slot; part kelima dan seterusnya tetap tercatat lengkap di stok tetapi tidak
muncul di Work Order, dan form menampilkan pemberitahuan saat itu terjadi.
Menambah slot di luar lingkup pekerjaan ini.

788 Work Order lama yang sudah terisi dibiarkan apa adanya — tidak diubah, tidak
dihapus, tetap tampil. Yang berubah hanya cara pengisian ke depan.

### 7.5 Perpindahan dari Excel

Impor dijalankan lewat perintah artisan, bukan lewat layar — ini dijalankan
oleh yang memasang, bukan oleh pengguna. Perintahnya **bisa dijalankan ulang
tanpa menggandakan data** (percobaan pertama hampir pasti perlu percobaan kedua)
dan punya mode **coba-dulu** yang melaporkan hasil tanpa menulis apa pun.

Kedua workbook harus disalin dulu ke dalam repo di tempat yang tidak ikut
ter-commit; aslinya ada di folder Unduhan dan tidak ada di repositori.

Yang diambil: baris berstatus `Stock` dan `Used` (687 + 75). Baris `Label`
adalah kepala kelompok, bukan barang, dan nama di kolom Customer pada baris itu
adalah nama jenis part — dari situlah 92 jenis part dibentuk.

Bentuk kedua workbook tidak sama dan harus diperlakukan terpisah:

| | Sumitomo | Sendun/Tumtec |
|---|---|---|
| sheet | Mainboard, Sp Z2C, Sp Z1C, Sp T400S, Sp Accessories | SP Sendun, SP Tumtec |
| kolom status | J (Mainboard), G (lainnya) | H |
| nomor seri part | ada, kolom `S/N Part` | `------`, tidak ada |
| baris terisi | 605 | 265 |

Baris `Stock` menjadi unit berstatus **di lemari**. Baris `Used` menjadi unit
berstatus **keluar** dengan sebab **dipakai**, dan dicocokkan ke Check Book
dengan urutan ini:

1. Kalau nomor WO-nya ada di `work_orders`, pakai Check Book milik WO itu (19
   dari 62 nomor WO).
2. Kalau tidak, cocokkan lewat nomor seri unit — tapi hanya kalau unit itu
   punya **tepat satu** Check Book. Diukur: `check_books` berisi 2.044 baris atas
   1.473 unit, dan **413 unit pernah masuk lebih dari sekali**. Untuk unit-unit
   itu tebakan mana yang benar tidak punya dasar.
3. Selebihnya tetap diimpor sebagai keluar/dipakai **tanpa sambungan Check
   Book**, dan dilaporkan di akhir impor untuk dirapikan manual.

Impor yang menolak data tidak sempurna akan menolak hampir semuanya. Yang
dilaporkan harus bisa dibaca sebagai daftar kerja, bukan sebagai kegagalan.

Nilai teks dari Excel dinormalkan dulu seperti pada `CheckbookFilter` —
spasi dan pemisah baris di ujung dibuang — kalau tidak, nama jenis part akan
berkembang biak persis seperti 625 nama mitra yang sebenarnya hanya 451.

Excel lama tetap disimpan sebagai arsip. Tidak dipakai lagi setelah impor.

---

## 8. Keputusan Anda

1. Teknisi sendiri yang mencatat, supaya stok terkumpul di satu tempat.
2. Satu baris per unit fisik.
3. Aplikasi hanya menandai; admin yang menghubungi principal.
4. Tiap sparepart punya batas minimumnya sendiri, dan batas itu yang memicu
   penandaan.
5. Mengambil part dimulai dari unit yang sedang diperbaiki.
6. Harga part di Work Order tetap diketik admin; stok tidak menyimpan harga.
7. Part pernah hilang, rusak, atau dikembalikan ke principal — harus bisa
   dicatat.
8. Pesanan pernah batal atau datang kurang — harus bisa dikoreksi.
9. Part pernah diambil untuk sesuatu yang tidak punya Check Book — pengambilan
   tanpa Check Book harus boleh, dengan keterangan.
10. Nama jenis part tetap boleh diganti kapan saja, termasuk untuk jenis yang
    sudah punya unit. Pilihan ini diambil sadar risiko, setelah risikonya
    diperagakan: nama jenis adalah kunci sambungan di dua tempat, jadi
    menggantinya pada jenis yang sedang terpakai berakibat
    (a) Work Order yang memuat nama lama menampilkannya sebagai baris part
        terpisah di samping nama baru — satu barang fisik jadi dua baris, dan
        penandanya justru mengajak admin memberi harga pada baris kedua, yang
        berarti pelanggan bisa tertagih dua kali untuk satu barang; dan
    (b) menjalankan ulang `stok:impor` sesudahnya membuat jenis kedua beserta
        seluruh unitnya — mode `--coba-dulu` menyebut angka itu sebelum apa pun
        disimpan, jadi selalu jalankan mode itu lebih dulu sesudah mengganti
        nama.
    Alternatif yang ditolak: mengunci nama untuk jenis yang sudah punya unit.
    Ditolak karena akan mengunci selamanya ~30 nama berakhiran mesin dari
    keputusan §9.14, yang justru perlu dirapikan belakangan.

## 9. Keputusan saya, bukan Anda

Diputuskan sendiri karena tidak mengubah apa yang Anda minta, dan Anda bisa
membatalkannya:

1. Nomor seri sekadar kolom yang boleh kosong, bukan dua sistem terpisah.
2. Nomor WO tidak disimpan pada pengambilan; dibaca lewat Check Book.
3. Nama part di Work Order **disalin saat disimpan**, bukan dibaca ulang tiap
   kali — demi pencarian grid dan keutuhan kutipan yang sudah terkirim (7.4).
4. Teknisi dijaga lewat `DenyViewerWrites` yang sadar-wilayah, bukan lewat
   `canModifyData()`; `RoleAccessTest` disesuaikan tanpa melepas maksud aslinya.
5. Empat sebab keluar (dipakai, hilang, rusak, dikembalikan) disatukan di bawah
   satu status `keluar`, bukan empat status terpisah.
6. Koreksi hitungan awal tidak dapat layar sendiri; memakai "keluar: hilang" dan
   "terima barang" yang sudah ada.
7. Pengambilan bisa dibatalkan: teknisi hanya miliknya sendiri dan hanya selama
   Check Book masih dalam perbaikan; staff dan admin bebas.
8. Daftar langkah pertama mencakup tiga status perbaikan dan tidak disaring per
   teknisi.
9. Batas minimum boleh kosong; fitur tetap jalan sebelum 92 batas terisi.
10. Daftar stok berdiri sendiri sebagai layar lihat-saja, terpisah dari alur
    ambil.
11. Part kelima dan seterusnya pada satu Work Order tetap tercatat di stok tapi
    tidak masuk ke empat slot; form memberi tahu. Menambah slot di luar lingkup.
12. Impor lewat perintah artisan, bisa diulang, punya mode coba-dulu, dan
    melaporkan yang tidak cocok alih-alih menolaknya.
13. Tabel `parts` dan `detail_work_orders` yang telantar tidak dipakai ulang dan
    tidak dihapus dalam pekerjaan ini. Bentuknya tidak cocok, dan menghapusnya
    adalah pekerjaan tersendiri.
14. Part sheet `SP Sendun` dan `SP Tumtec` dipisah per mesin lewat akhiran nama
    (`PembacaWorkbook::AKHIRAN_MESIN`), bukan disatukan menurut nama partnya.
    Keputusan pengguna: part kedua mesin itu tidak bisa saling menggantikan,
    jadi satu nama yang sama di dua sheet adalah dua barang. Akhiran diberikan
    ke semua jenis dari kedua sheet, bukan hanya yang sekarang kembar, supaya
    nama kembar yang datang kemudian tidak mengubah nama jenis yang sudah
    diimpor. Karena itulah jumlah jenis menjadi 92, bukan 68.

## 10. Diserahkan ke pembangun

- Nama tabel, kolom, dan migration.
- Bentuk route dan controller, mengikuti pola yang sudah ada di repo.
- Cara `DenyViewerWrites` mengenali wilayah stok (daftar pola route, atau
  pemeriksaan kemampuan per peran).
- Apakah daftar stok memakai DataTables server-side atau cukup render biasa
  (92 baris).
- Tata letak layar ponsel teknisi dalam Bootstrap 4.6.
- Cara menyusun fixture test tanpa menyentuh data pribadi.

## 11. Belum terjawab

Teknisi diasumsikan bisa membuka aplikasi dari ponsel saat berdiri di depan
lemari. Kalau di sana tidak ada jaringan yang andal, anti-tujuan pertama di
bagian 4 langsung berlaku dan alur dua langkah itu perlu dirancang ulang —
pekerjaan yang berbeda dari sekadar tata letak responsif. Perlu dipastikan
sebelum pembangunan dimulai.
