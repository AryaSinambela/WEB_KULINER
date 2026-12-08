# SYSTEM REQUIREMENTS SPECIFICATION (SyRS)

## Sistem Informasi Ensiklopedia Etnogastronomi, Pemetaan Spasial, dan Komunitas Kuliner Kaldera Danau Toba (**Toba Kuliner**)

---

### Kontrol Dokumen

| Atribut | Keterangan |
|---|---|
| **Nama Sistem** | Toba Kuliner |
| **Judul Dokumen** | System Requirements Specification (SyRS) |
| **Standar Acuan** | ISO/IEC/IEEE 29148:2018 |
| **Versi Dokumen** | 2.0 (Penyelarasan Arsitektur 2 Peran & Ekosistem Komunitas) |
| **Tanggal Penyusunan** | 3 Desember 2026 |
| **Institusi** | Institut Teknologi Del, Fakultas Informatika dan Teknik Elektro, Program Studi Sistem Informasi (T.A. 2026/2027) |
| **Tim Penyusun (Kelompok 03)** | 12S24017 Arya Pratama Sinambela; 12S24027 Grasia Simanullang; 12S24031 Amelia Lumbanbatu; 12S24039 Jody Siahaan |
| **Basis Implementasi** | Repositori `d:\kuliner-app` (Laravel 13.17, PHP 8.3+, Bootstrap 5.3.3, Leaflet 1.9.4) |

#### Riwayat Revisi

| Versi | Tanggal | Ringkasan Perubahan |
|---|---|---|
| 1.0 | Sebelumnya | Konsep awal 3 peran (Wisatawan, Portal Mitra UMKM, Admin) untuk pemetaan kuliner dan Dual Rating. |
| 2.0 | 3 Des 2026 | Penyusunan SyRS menyeluruh mengikuti implementasi aktual: model 2 peran aktif (Pengguna Komunitas & Dewan Kurator Admin), Atlas Hidangan Pusaka, Pencocok Rasa, Kalender Pasar Onan, Paspor Jejak Rasa, Kontribusi Terbuka/Wiki-Edit, Komunitas Tanya Warga Lokal & Jurnal Cerita, Perencana Kunjungan + Kalkulator Biaya Rombongan, serta Konsol Dewan Kurator. |

---

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen *System Requirements Specification* (SyRS) ini mendefinisikan secara lengkap, terukur, dan dapat ditelusuri seluruh kebutuhan fungsional, kebutuhan non-fungsional, antarmuka eksternal, model data, dan aturan bisnis dari aplikasi web **Toba Kuliner**. Dokumen ini menjadi acuan tunggal bagi tim pengembang, penguji kualitas (QA/QC), dosen/penguji akademik, serta pemangku kepentingan terkait (Dewan Kurator dan kontributor lokal) untuk memverifikasi kesesuaian sistem (*conformance to requirements*) dan kelayakan pakai (*fitness for use*).

### 1.2 Ruang Lingkup Sistem

**Toba Kuliner** adalah platform web ensiklopedia etnogastronomi, pemetaan geospasial, dan kolaborasi komunitas yang mencakup **7 kabupaten lingkar Kaldera Danau Toba** (Toba, Samosir, Simalungun, Tapanuli Utara, Humbang Hasundutan, Karo, dan Dairi).

Sistem menyelesaikan lima permasalahan utama wisata kuliner kawasan Danau Toba:
1. **Kesenjangan informasi budaya:** Menyajikan asal-usul, makna adat *Dalihan Na Tolu*, istilah lokal, dan anatomi rempah Batak secara terstruktur melalui **Atlas Hidangan Pusaka** dan **Cerita Budaya**.
2. **Ketidakjelasan status kehalalan:** Memberikan klasifikasi kehalalan eksplisit (`100% Halal`, `Halal-Friendly`, `Non-Halal`) pada level hidangan pusaka maupun kedai penyaji.
3. **Bias penilaian wisatawan luar:** Menerapkan sistem penilaian berbobot (**Skor Berbobot**) yang memisahkan ulasan **Warga Lokal (bobot 1.5x)** dan **Wisatawan (bobot 1.0x)**.
4. **Keterbatasan navigasi dan perencanaan perjalanan lintas kabupaten:** Menyediakan peta budaya interaktif dengan filter radius Haversine, status buka real-time WIB, perutean OSRM A ke B maupun multi-persinggahan, penggabungan kedai kuliner dan wisata alam, serta kalkulator estimasi biaya rombongan.
5. **Pemeliharaan akurasi data lapangan secara berkelanjutan:** Mengganti portal pengelola sepihak dengan mekanisme **Kontribusi Terbuka & Wiki-Edit** berbasis reputasi komunitas (**Penjelajah Rasa** -> **Penjaga Rasa**) yang dikurasi oleh **Dewan Kurator Admin**.

### 1.3 Definisi, Akronim, dan Singkatan

| Istilah / Akronim | Definisi dalam Sistem Toba Kuliner |
|---|---|
| **SyRS** | *System Requirements Specification*, spesifikasi kebutuhan sistem secara menyeluruh. |
| **Hidangan Pusaka** | Entitas ensiklopedia hidangan tradisional Batak Toba yang memuat cerita induk, anatomi rempah, tingkat andaliman, karakter rasa, status kehalalan, dan keterkaitan dengan kedai penyaji. |
| **Kedai / Destinasi** | Tempat makan (kedai, warung, lapo, atau rumah makan) di kawasan Kaldera Danau Toba yang terdaftar di tabel `destinasi` dan tampil publik setelah berstatus `disetujui`. |
| **Skor Berbobot** | Nilai rating gabungan kedai yang menghitung rata-rata terbobot dengan bobot `1.5x` untuk ulasan berlabel `lokal` dan `1.0x` untuk ulasan berlabel `wisatawan`. |
| **Label Otentik Batak** | Tanda kurasi khusus (`is_otentik_batak = true`) yang diterbitkan oleh Dewan Kurator bagi kedai yang memenuhi standar keotentikan resep dan rempah Batak Toba. |
| **Pasar Onan** | Pasar pekan tradisional di kawasan Danau Toba yang beroperasi pada hari pekan tertentu (mis. Senin, Rabu, Jumat, Sabtu) dan menjadi pusat kuliner lokal. |
| **Paspor Jejak Rasa** | Fitur pencatatan pribadi pengguna terhadap Hidangan Pusaka yang telah dicicipi, lengkap dengan rating pribadi, tanggal coba, catatan, dan persentase progres koleksi. |
| **Wiki-Edit** | Mekanisme penyuntingan informasi kedai (`sunting_kedai`: jam buka, harga, alamat, deskripsi) oleh komunitas, baik melalui validasi minimal 2 pengguna lain maupun penerapan langsung oleh Penjaga Rasa/pemilik. |
| **Penjelajah Rasa** | Pangkat awal akun Pengguna Komunitas (`poin_kontribusi < 3` untuk wisatawan atau `0` untuk warga lokal). |
| **Penjaga Rasa** | Pangkat kontributor tepercaya (`poin_kontribusi >= 3`, atau `tipe_penilai = lokal` dengan `poin_kontribusi >= 1`, atau Admin) yang memiliki hak penerapan langsung *Wiki-Edit*. |
| **Dewan Kurator Admin** | Peran otoritas (`role = admin`) yang bertanggung jawab atas verifikasi usulan/kedai, pengelolaan cerita induk Hidangan Pusaka, moderasi komunitas, manajemen data master, dan pengelolaan pengguna. |
| **OSRM** | *Open Source Routing Machine*, layanan eksternal penghitung rute jalan raya dan petunjuk belokan (*turn-by-turn*). |
| **Nominatim** | Layanan geocoding dan reverse-geocoding berbasis OpenStreetMap untuk mengubah nama alamat ke koordinat lintang/bujur dan sebaliknya. |
| **WIB** | Waktu Indonesia Barat (`Asia/Jakarta`, UTC+7) yang menjadi acuan operasional jam buka kedai dan hari aktif Pasar Onan. |

### 1.4 Referensi

1. ISO/IEC/IEEE 29148:2018, *Systems and software engineering - Life cycle processes - Requirements engineering*.
2. Dokumentasi Proyek PPW & Manajemen Kualitas Kelompok 03 IT Del (*12S3103 MPSI - Proyek PPW Toba Kuliner*).
3. Basis kode aplikasi Toba Kuliner (`d:\kuliner-app`: `routes/web.php`, `app/Models/*`, `app/Http/Controllers/*`, `app/Services/TobaPlatformBootstrap.php`, `resources/views/*`).

### 1.5 Ikhtisar Dokumen

- **Bab 2** memaparkan arsitektur umum, siklus aktivitas terpadu, peran pengguna, lingkungan operasi, batasan, dan asumsi.
- **Bab 3** merinci kebutuhan fungsional (`FR-01` s.d. `FR-12`).
- **Bab 4** menjelaskan kebutuhan antarmuka eksternal (UI, sensor/GPS, API pihak ketiga, dan komunikasi).
- **Bab 5** mendefinisikan kebutuhan non-fungsional (`NFR-01` s.d. `NFR-07`).
- **Bab 6** memaparkan kebutuhan data, 31 tabel basis data, dan diagram ERD.
- **Bab 7** menyajikan Matriks Ketertelusuran Kebutuhan (*Requirements Traceability Matrix*).
- **Bab 8** merangkum strategi verifikasi dan catatan celah kualitas aktual.

---

## 2. Deskripsi Umum Sistem

### 2.1 Perspektif Sistem dan Arsitektur Teknis

**Toba Kuliner** adalah aplikasi web monolitik berbasis server-side rendering (SSR) dengan komponen interaktif sisi klien:
- **Backend:** PHP `^8.3` dengan framework **Laravel `^13.17`** (pola MVC, Eloquent ORM, Blade template engine, session authentication berbasis database).
- **Frontend:** **Vite `^8.0`**, **Tailwind CSS `^4.0`**, desain kustom `resources/css/toba.css`, **Bootstrap `5.3.3`**, **Bootstrap Icons `1.11.3`**, **Google Fonts** (`Epilogue` & `Plus Jakarta Sans`), **Leaflet `1.9.4`**, dan **Leaflet.markercluster `1.5.3`**.
- **Basis Data:** Mendukung **SQLite** (default pengembangan pada `database/database.sqlite` dengan *foreign key constraints* aktif) serta **MySQL/MariaDB/PostgreSQL** untuk produksi.
- **Bootstrap Otomatis:** Pada request non-konsol, `AppServiceProvider` memanggil `TobaPlatformBootstrap::ensureReady()` yang memastikan keberadaan tabel/kolom ekstensi komunitas, memigrasikan akun warisan `role = 'umkm'` ke peran komunitas lokal, dan menyiapkan data inti bila belum tersedia.

### 2.2 Siklus Aktivitas Terpadu (*Closed-Loop Workflow*)

Seluruh modul aplikasi beroperasi dalam satu siklus tertutup sehingga setiap interaksi pengguna memperkaya data bagi pengunjung berikutnya:

```mermaid
flowchart TD
    S1["1. Penemuan Budaya: Beranda, Atlas Pusaka, Pencocok Rasa, Kalender Onan"]
    S2["2. Eksplorasi & Spasial: Jelajah Kedai, Bandingkan 2-3 Kedai, Peta Leaflet & OSRM"]
    S3["3. Diskusi & Rencana: Tanya Warga Lokal, Jurnal Cerita, Rencana Kunjungan & Kalkulator Biaya"]
    S4["4. Kunjungan & Umpan Balik: Rute Google Maps, Kabar Lapangan, Paspor Rasa, Ulasan 1.5x/1.0x"]
    S5["5. Kontribusi & Reputasi: 5 Jenis Usulan, Wiki-Edit, Validasi >=2 User, Pangkat Penjaga Rasa"]
    S6["6. Kurasi Dewan Kurator: Verifikasi, Label Otentik, Moderasi, Master Data, Ekspor Log CSV"]

    S1 --> S2
    S2 --> S3
    S3 --> S4
    S4 --> S5
    S5 --> S6
    S6 --> S1
```

### 2.3 Karakteristik Pengguna dan Hak Akses

#### Evolusi Arsitektur Peran
Pada versi spesifikasi awal (v1.0), direncanakan 3 peran terpisah (Wisatawan, Portal Mitra UMKM `/mitra/*`, dan Admin). Berdasarkan evaluasi kemudahan operasional di lapangan, arsitektur v2.0 menyederhanakan akses menjadi **2 Peran Aktif** (`Pengguna Komunitas` dan `Dewan Kurator Admin`) ditambah akses **Tamu (Publik)**. Akun lama ber-`role = 'umkm'` secara otomatis dimigrasikan oleh `TobaPlatformBootstrap` menjadi `role = 'wisatawan'` dengan `tipe_penilai = 'lokal'` agar tetap dapat berkontribusi tanpa hambatan portal terpisah.

#### Matriks Peran Pengguna

| Aktor / Peran | Identifikasi Sistem | Hak Akses & Tanggung Jawab Utama |
|---|---|---|
| **Tamu (Pengunjung Publik)** | Belum terautentikasi (`guest`) | Menjelajahi Beranda, Atlas Hidangan Pusaka, Pencocok Rasa, Kalender Onan, Direktori Jelajah, Bandingkan Kedai, Peta Budaya + Rute OSRM, Detail Kedai, Forum Komunitas (baca), Rencana Kunjungan publik (baca), Tentang, serta mendaftar/masuk akun. |
| **Pengguna Komunitas (Wisatawan)** | `role = 'wisatawan'`, `tipe_penilai = 'wisatawan'` | Seluruh hak Tamu ditambah: menandai Paspor Jejak Rasa, menulis/mengedit/menghapus ulasan (bobot `1.0x`), membalas & bereaksi pada ulasan, melapor Kabar Lapangan 1-klik, bertanya/menjawab/vote di Komunitas, menulis Jurnal Cerita, mengirim 5 jenis Kontribusi, memvalidasi usulan lain, membuat/mengelola/menduplikasi Rencana Kunjungan, mengelola Profil/Sandi, dan menerima Notifikasi. |
| **Pengguna Komunitas (Warga Lokal)** | `role = 'wisatawan'`, `tipe_penilai = 'lokal'` | Seluruh hak Pengguna Komunitas dengan **bobot ulasan `1.5x`** pada Skor Berbobot kedai dan ambang kenaikan pangkat lebih cepat ke **Penjaga Rasa** (`poin_kontribusi >= 1`, dibanding `>= 3` untuk wisatawan). |
| **Penjaga Rasa (Tingkat Reputasi)** | `isPenjagaRasa() === true` | Pangkat kontributor tepercaya yang memperoleh hak **Direct Wiki-Edit** (suntingan `sunting_kedai` langsung diterapkan ke data kedai dan dicatat pada Riwayat Suntingan tanpa menunggu antrean kurator). |
| **Dewan Kurator Admin** | `role = 'admin'` | Seluruh kemampuan pengguna ditambah akses penuh Konsol `/admin`: ringkasan metrik kurasi, menyetujui/menolak/merevisi destinasi & usulan komunitas, menerbitkan/mencabut Label Otentik Batak, menambah kedai/menu langsung, CRUD penuh Hidangan Pusaka, moderasi ulasan/cerita/diskusi, peta sebaran kurasi, CRUD data master Wilayah & Kategori, manajemen pengguna (tambah/edit/hapus/blokir), dan ekspor log kurasi CSV. |

### 2.4 Lingkungan Operasi

- **Server:** PHP 8.3+, ekstensi PDO (SQLite/MySQL/PostgreSQL), OpenSSL, Mbstring, Fileinfo, GD/Image support; Web server (Nginx/Apache/PHP built-in); Composer 2.x; Node.js 20+ & NPM untuk build aset Vite.
- **Klien (Pengguna Akhir):** Browser web modern (Chrome, Edge, Firefox, Safari versi mutakhir) pada perangkat desktop, tablet, dan ponsel pintar (lebar viewport mulai `360px` ke atas) dengan dukungan JavaScript, `localStorage`, dan Geolocation API (opsional).
- **Jaringan:** Koneksi internet untuk memuat peta tile (OSM/Esri/CartoDB/OpenTopoMap), perutean OSRM, geocoding Nominatim, dan CDN pustaka frontend.

### 2.5 Batasan Desain dan Implementasi

1. Aplikasi beroperasi sebagai web responsif tanpa aplikasi native Android/iOS terpisah.
2. Pengiriman email reset sandi bergantung pada konfigurasi `MAIL_MAILER` (default lokal `log`, produksi memerlukan konfigurasi SMTP/layanan email).
3. Batas unggah gambar dibatasi maksimal **2 MB per berkas** dengan format raster `jpg`, `jpeg`, `png`, atau `webp` (maksimal **5 foto** per ulasan).
4. Satu akun pengguna dibatasi hanya dapat memiliki **1 ulasan aktif** per kedai (pengiriman ulang diarahkan ke pembaruan ulasan yang ada).
5. Rute publik hanya menampilkan kedai dengan `status_verifikasi = 'disetujui'` dan ulasan dengan `status_moderasi = 'tampil'`.

### 2.6 Asumsi dan Ketergantungan

1. Layanan eksternal publik (OSRM, Nominatim, OpenStreetMap, Esri, CartoDB, OpenTopoMap, Google Maps, jsDelivr/unpkg CDN) tersedia saat pengguna mengakses fitur peta dan rute; bila OSRM gagal dijangkau, aplikasi menampilkan garis rute lurus putus-putus sebagai *fallback* beserta tautan Google Maps.
2. Pengguna mengaktifkan izin lokasi (GPS) pada browser apabila ingin menggunakan fitur pencarian titik awal otomatis dan filter radius dari posisi saat ini.
3. Waktu server dapat berada pada UTC, namun seluruh perhitungan operasional jam buka dan hari Onan secara eksplisit dikonversi ke zona waktu **WIB (`Asia/Jakarta`)**.

---

## 3. Kebutuhan Fungsional (*Functional Requirements*)

### FR-01: Autentikasi, Registrasi 2 Langkah, Keamanan Sesi, dan Reset Kata Sandi
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Tamu, Pengguna Komunitas, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-01.1`: Sistem menyediakan alur pendaftaran 2 langkah (`/daftar` -> `/daftar/akun`) di mana pengguna memilih profil penilai (`wisatawan` atau `lokal`) lalu mengisi nama (maks 255 karakter), email unik, nomor telepon/WhatsApp (opsional, maks 20 karakter), dan kata sandi minimal 8 karakter beserta konfirmasi. Akun baru dibuat dengan `role = 'wisatawan'`, `poin_kontribusi = 0`, dan otomatis login.
  - `FR-01.2`: Sistem menyediakan autentikasi masuk terpisah untuk Pengguna Komunitas (`/masuk`) dan Dewan Kurator Admin (`/admin/masuk`) dengan opsi *Remember Me* dan regenerasi ID sesi setelah berhasil masuk.
  - `FR-01.3`: Sistem menolak autentikasi akun dengan `is_aktif = false` (dinonaktifkan/diblokir), memaksa keluar, menginvalidasi sesi, dan meregenerasi CSRF token. Pada `/admin/masuk`, akun selain `role = 'admin'` wajib ditolak dengan invalidasi sesi yang sama.
  - `FR-01.4`: Sistem menyediakan fitur keluar (`POST /keluar`) yang menghapus sesi autentikasi dan meregenerasi token CSRF.
  - `FR-01.5`: Sistem menyediakan alur lupa dan atur ulang kata sandi (`/lupa-sandi`, `/atur-sandi/{token}`): menghasilkan token acak 64 karakter, menyimpan hash token di `password_reset_tokens`, mengirim tautan reset keluar jalur HTTP melalui `Mail::raw`, mengembalikan pesan sukses seragam untuk mencegah enumerasi email, memvalidasi `Hash::check()` dan masa berlaku **60 menit**, memperbarui kata sandi (min 8 karakter, terkonfirmasi), lalu menghapus token (sekali pakai).

### FR-02: Beranda, Atlas Hidangan Pusaka, Pencocok Rasa, Anatomi Rempah, dan Kalender Pasar Onan
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Tamu, Pengguna Komunitas, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-02.1`: Halaman Beranda (`/`) menampilkan ringkasan statistik nyata dari basis data (jumlah kedai disetujui, hidangan pusaka, ulasan tampil, anggota komunitas), pilihan kurator, sorotan kedai Otentik Batak, Pencocok Rasa cepat, Radar Pasar Pekan (Hari Onan) berdasarkan hari aktif WIB, serta cuplikan diskusi Tanya Warga Lokal.
  - `FR-02.2`: Halaman Atlas Hidangan Pusaka (`/pusaka`) menampilkan seluruh entri `hidangan_pusaka` beserta filter interaktif **Pencocok Rasa** sisi klien berdasarkan 4 dimensi: status kehalalan (`halal|halal_friendly|non_halal`), level andaliman (`1` s.d. `3`), karakter rasa (`kuah_hangat|asam_segar|bakar_panggang|kudapan_kopi`), dan waktu terbaik (`pagi|siang|sore`), lengkap dengan penghitung hasil cocok dan tombol atur ulang.
  - `FR-02.3`: Halaman Detail Hidangan Pusaka (`/pusaka/{slug}`) menampilkan cerita induk kurasi (asal-usul, makna adat, istilah lokal), bedah **Anatomi Rempah** interaktif (dari JSON `anatomi_rempah`), penghitung penjelajah Paspor Jejak Rasa, catatan variasi daerah dari kontribusi `lengkapi_cerita` yang disetujui, serta daftar kedai penyaji terkurasi yang tertaut melalui `menu_destinasi.hidangan_pusaka_id` atau kesesuaian nama menu.
  - `FR-02.4`: Sistem menampilkan **Kalender Pasar Onan** lintas kabupaten (`pasar_onan`) dengan penyorotan hari pekan aktif sesuai zona waktu `Asia/Jakarta` (WIB) dan filter chip per hari.

### FR-03: Direktori Jelajah Kedai dan Pembandingan Kedai
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Tamu, Pengguna Komunitas, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-03.1`: Halaman Jelajah Kedai (`/jelajah`) menampilkan daftar kedai berstatus `disetujui` dengan paginasi Bootstrap 5 dan dukungan filter kombinasi: pencarian kata kunci (`q`), kabupaten (lintas 7 kabupaten), kategori makanan, status kehalalan, filter khusus Otentik Batak, serta pengurutan (rekomendasi, harga, dsb.).
  - `FR-03.2`: Setiap kartu kedai menampilkan foto utama (atau fallback aman bila belum tersedia foto raster valid), wilayah, kategori, badge kehalalan, badge Otentik Batak (jika ada), Skor Berbobot, kisaran harga, serta badge Kabar Lapangan terkini bila tersedia.
  - `FR-03.3`: Sistem menyediakan fitur **Bandingkan Kedai** sisi klien yang memungkinkan pengguna memilih **2 hingga 3 kedai** dan menampilkannya berdampingan dalam modal perbandingan (Wilayah, Status Halal, Kisaran Harga, Skor Berbobot, Jam Buka, dan Menu Andalan).

### FR-04: Peta Budaya Interaktif, Pencarian Spasial Haversine, dan Navigasi Rute A-B
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Tamu, Pengguna Komunitas, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-04.1`: Halaman Peta Budaya (`/peta`) menampilkan peta Leaflet interaktif dengan 3 pilihan lapisan dasar (*Peta Jalan OSM*, *Satelit + Nama Jalan Esri/CartoDB*, dan *Topografi Kaldera OpenTopoMap*) serta 2 overlay (*Pin Kedai Kuliner* dengan `MarkerClusterGroup` `maxClusterRadius: 42` dan *Wisata Alam Kaldera*).
  - `FR-04.2`: Endpoint JSON `GET /peta/data` menyaring kedai berstatus `disetujui` berdasarkan `q`, `otentik`, `status_halal`, `kategori`, `wilayah_id`, `kabupaten`, `harga_max`, `buka_sekarang` (mengacu WIB `Asia/Jakarta`, termasuk jam lintas tengah malam `jam_buka > jam_tutup`), dan filter jarak radius menggunakan rumus **Haversine** (`R = 6.371 km`) dari koordinat `(lat, lng, radius)`, sekaligus mengembalikan titik `wisata_alam` yang sesuai filter wilayah/kabupaten.
  - `FR-04.3`: Pengguna dapat menentukan Titik Awal (A) melalui GPS browser, klik peta, atau daftar pilihan dan memilih Kedai Tujuan (B) untuk menghitung rute jalan raya melalui **OSRM** beserta jarak (km), estimasi waktu tempuh (menit), petunjuk belokan yang dapat diklik, fallback garis lurus putus-putus saat OSRM tidak terjangkau, dan tautan navigasi Google Maps.

### FR-05: Halaman Detail Kedai, Statistik Kunjungan, Kabar Lapangan, dan Riwayat Suntingan
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Tamu, Pengguna Komunitas, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-05.1`: Halaman `/destinasi/{destinasi}` hanya dapat diakses publik bila `status_verifikasi === 'disetujui'`; kedai belum disetujui hanya dapat diakses oleh `admin` atau pemilik/kontributornya (selain itu `404`).
  - `FR-05.2`: Setiap kunjungan halaman detail kedai yang disetujui menambah counter harian `statistik_kunjungan.profil_dilihat`, dan setiap klik tautan `GET /destinasi/{destinasi}/rute` menambah `statistik_kunjungan.klik_rute` sebelum mengarahkan pengguna ke Google Maps.
  - `FR-05.3`: Detail kedai menyajikan 5 tab terstruktur: **Daftar Menu** (terhubung ke Hidangan Pusaka terkait), **Cerita Budaya**, **Ulasan & Balasan**, **Riwayat Suntingan** (daftar `sunting_kedai` yang disetujui), dan **Peta & Rute Jalan** (Leaflet + OSRM + reverse geocoding Nominatim).
  - `FR-05.4`: Pengguna terautentikasi dapat mengirim **Kabar Lapangan 1-Klik** (`POST /destinasi/{destinasi}/kabar`) dari 5 status baku (`Masih Buka & Lengkap`, `Menu Utama Hampir Habis`, `Sudah Habis Hari Ini`, `Antrean Cukup Ramai`, `Buka Khusus Hari Onan`), yang langsung memperbarui `kabar_lapangan`, `kabar_oleh`, dan `kabar_pada` di seluruh tampilan kedai.

### FR-06: Ulasan Multi-Aspek, Skor Berbobot (1.5x Lokal / 1.0x Wisatawan), Balasan, dan Reaksi
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Pengguna Komunitas, Dewan Kurator Admin (Moderasi)
- **Rincian Kebutuhan:**
  - `FR-06.1`: Pengguna terautentikasi dapat menulis ulasan untuk kedai berstatus `disetujui` (`/destinasi/{destinasi}/ulasan/baru`, `POST /destinasi/{destinasi}/ulasan`) mencakup `rating_umum` (wajib 1-5), `rating_rasa`, `rating_harga`, `rating_keotentikan` (opsional 1-5), `komentar` (10-1000 karakter), dan unggahan maksimal **5 foto** (`jpg/jpeg/png/webp`, maks 2 MB/file) dalam satu `DB::transaction()`.
  - `FR-06.2`: Sistem menegakkan aturan **1 ulasan per pengguna per kedai**; bila pengguna sudah pernah mengulas kedai tersebut, halaman pembuatan otomatis mengarahkan ke halaman edit (`/ulasan/{ulasan}/edit`).
  - `FR-06.3`: Sistem menghitung `rating_lokal`, `rating_wisatawan`, `rating_rasa`, `rating_harga`, `rating_keotentikan`, serta **`skor_berbobot`** dengan rumus bobot `1.5x` untuk ulasan ber-`tipe_penilai = 'lokal'` dan `1.0x` untuk `tipe_penilai = 'wisatawan'`, hanya dari ulasan berstatus `status_moderasi = 'tampil'`.
  - `FR-06.4`: Pemilik ulasan dapat mengedit atau menghapus ulasannya sendiri (`403` untuk selain pemilik). Pengeditan ulasan **wajib mempertahankan `status_moderasi` sebelumnya** agar pengguna tidak dapat melewati moderasi admin. Penghapusan ulasan turut menghapus berkas `FotoUlasan` pada disk `public`.
  - `FR-06.5`: Pengguna terautentikasi dapat membalas ulasan (`POST /ulasan/{ulasan}/balas`, 3-600 karakter, mengirim notifikasi ke penulis ulasan) serta menekan toggle 3 reaksi (`membantu`, `otentik`, `ingin_coba`) yang unik per `(ulasan_id, user_id, jenis)`.

### FR-07: Paspor Jejak Rasa dan Pengelolaan Profil Pengguna
- **Prioritas:** Sedang
- **Aktor:** Pengguna Komunitas
- **Rincian Kebutuhan:**
  - `FR-07.1`: Pengguna terautentikasi dapat mencatat atau memperbarui cap hidangan pusaka (`POST /pusaka/{pusaka}/jejak`) berisi `rating_pribadi` (1-5), `catatan_pribadi` (maks 255 karakter), dan `tanggal_coba`, serta menghapus cap (`DELETE /pusaka/{pusaka}/jejak`).
  - `FR-07.2`: Halaman `/profil/paspor` menampilkan koleksi cap pengguna, persentase progres terhadap total Hidangan Pusaka, pangkat reputasi (`Penjelajah Rasa` / `Penjaga Rasa` / `Dewan Kurator`), dan total `poin_kontribusi`.
  - `FR-07.3`: Pengguna dapat memperbarui nama, nomor telepon, dan preferensi peran penilai (`wisatawan|lokal`) di `/profil`, melihat riwayat ulasan di `/profil/ulasan`, melihat rencana pribadi di `/profil/rencana`, serta mengganti kata sandi di `/profil/keamanan` dengan verifikasi `password_lama` melalui `Hash::check()`.

### FR-08: Ruang Komunitas (Tanya Warga Lokal dan Jurnal Cerita)
- **Prioritas:** Sedang
- **Aktor:** Tamu (Baca), Pengguna Komunitas (Interaksi), Dewan Kurator Admin (Moderasi)
- **Rincian Kebutuhan:**
  - `FR-08.1`: Halaman `/komunitas` menampilkan forum **Tanya Warga Lokal** (dapat disaring berdasarkan topik `Rekomendasi|Status Halal|Adat & Budaya|Hari Onan & Waktu`, kabupaten, atau kata kunci), **Jurnal Cerita Pengalaman Kuliner** (hanya berstatus `tampil`), serta daftar usulan komunitas terbuka untuk validasi bersama.
  - `FR-08.2`: Pengguna terautentikasi dapat membuat, menyunting, dan menghapus pertanyaan sendiri (atau oleh admin); menjawab pertanyaan (mengirim notifikasi ke penanya); melakukan toggle upvote jawaban (`diskusi_vote`, unik per pengguna-jawaban); serta menandai 1 jawaban terbaik (`is_terbaik = true`, mengubah `diskusi_tanya.is_terjawab = true`, khusus penanya atau admin).
  - `FR-08.3`: Pengguna terautentikasi dapat menerbitkan, menyunting, dan menghapus Jurnal Cerita (`cerita_komunitas`, dapat ditautkan ke kedai dan/atau hidangan pusaka beserta `tips_singkat`), serta menyukai cerita (`suka_count`).

### FR-09: Pusat Kontribusi Terbuka, Wiki-Edit, Validasi Kolektif, dan Sistem Reputasi
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Pengguna Komunitas, Penjaga Rasa, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-09.1`: Halaman `/kontribusi` menyediakan 5 tab pengiriman usulan ke tabel `usulan_kontribusi`:
    1. `tambah_kedai` (identitas kedai baru + opsi menu awal)
    2. `tambah_menu` (menu baru untuk kedai + foto opsional maks 2 MB + catatan cerita budaya)
    3. `sunting_kedai` (*Wiki-Edit*: harga min/max, jam buka/tutup, alamat, tambahan deskripsi)
    4. `lengkapi_cerita` (variasi daerah/istilah lokal pada Hidangan Pusaka)
    5. `nominasi_otentik` (nominasi kedai untuk Label Otentik Batak)
  - `FR-09.2`: Pengusul dapat menyunting (mengembalikan status ke `menunggu`) atau menghapus usulannya selama `status !== 'disetujui'`.
  - `FR-09.3`: **Jalur Direct Wiki-Edit:** Untuk `jenis = 'sunting_kedai'`, apabila pengusul berstatus `isPenjagaRasa()` atau pemilik kedai (`pemilik_id === user.id`), perubahan langsung diterapkan ke `Destinasi` dengan status `disetujui` dan tampil di tab Riwayat Suntingan.
  - `FR-09.4`: **Jalur Validasi Kolektif:** Pengguna lain (bukan pengusul sendiri) dapat memvalidasi usulan (`POST /kontribusi/{usulan}/dukung`, unik per `(usulan_id, user_id)`). Untuk `sunting_kedai`, saat `jumlah_dukungan >= 2`, sistem otomatis menerapkan perubahan ke `Destinasi`, mengubah status menjadi `disetujui`, menambah **`+1 poin_kontribusi`** pengusul, dan mengirim `Notifikasi`.
  - `FR-09.5`: Sistem menaikkan pangkat pengguna ke **Penjaga Rasa** secara otomatis saat `poin_kontribusi >= 3` (wisatawan), atau `poin_kontribusi >= 1` (warga lokal), atau `role = 'admin'`.

### FR-10: Perencana Kunjungan Multi-Hari, Rute Multi-Persinggahan, dan Kalkulator Biaya Rombongan
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Tamu (Baca rencana publik), Pengguna Komunitas (CRUD penuh)
- **Rincian Kebutuhan:**
  - `FR-10.1`: Halaman `/rencana` menampilkan daftar rencana kunjungan milik pengguna sendiri serta rencana publik (`is_publik = true`, `status != 'draf'`) dengan filter status, moda, dan pencarian. Rencana berstatus `draf` atau `is_publik = false` wajib terlindungi dari akses dan duplikasi oleh pengguna lain.
  - `FR-10.2`: Pengguna terautentikasi dapat membuat rencana (`/rencana/baru` atau formulir cepat) dengan judul, tanggal kunjungan, moda transportasi (`Mobil|Motor|Kapal Feri & Darat`), jumlah rombongan (`1-50` orang), status (`draf|aktif|selesai`), visibilitas publik/pribadi, Titik Awal (A) beserta koordinat lintang/bujur tervalidasi (`between:-90,90` & `between:-180,180`), serta persinggahan awal (Kedai atau Wisata Alam).
  - `FR-10.3`: Pada halaman detail `/rencana/{itinerary}`, pemilik dapat mengedit metadata, mengubah status, menghapus rencana, menambah/menghapus persinggahan multi-hari (`Destinasi` maupun `WisataAlam`), menggeser urutan persinggahan naik/turun (termasuk pertukaran `hari` dan `urutan` lintas hari), serta memperbarui Titik Awal (A) lewat GPS, geser pin peta, atau pencarian alamat **Nominatim** (`PATCH /rencana/{itinerary}/posisi-awal`).
  - `FR-10.4`: Peta rencana menampilkan penanda bernomor dan menghitung rute jalan raya multi-persinggahan (Titik Awal A -> Persinggahan 1 -> ... -> N) melalui **OSRM** lengkap dengan jarak dan waktu tempuh per segmen.
  - `FR-10.5`: **Kalkulator Biaya Rombongan** menjumlahkan kisaran `harga_min` dan `harga_max` seluruh persinggahan kuliner pada rencana dan mengalikannya secara dinamis dengan input jumlah peserta (1-50 orang).
  - `FR-10.6`: Pengguna terautentikasi dapat menduplikasi rencana publik/pribadi (`POST /rencana/{itinerary}/duplikat`, tersimpan sebagai salinan pribadi berjarak +7 hari) serta mengirim komentar tips komunitas (`POST /rencana/{itinerary}/komentar` + notifikasi ke pemilik rencana).

### FR-11: Pusat Notifikasi In-App
- **Prioritas:** Sedang
- **Aktor:** Pengguna Komunitas, Dewan Kurator Admin
- **Rincian Kebutuhan:**
  - `FR-11.1`: Sistem mencatat notifikasi di tabel `notifikasi` untuk peristiwa kunci: persetujuan/penolakan destinasi, pembaruan status Label Otentik, persetujuan/revisi usulan kontribusi, auto-terbit validasi komunitas, balasan ulasan, jawaban diskusi tanya, dan komentar pada rencana kunjungan.
  - `FR-11.2`: Navbar menampilkan badge jumlah notifikasi belum dibaca (`belumDibaca()`), halaman `/notifikasi` menampilkan riwayat notifikasi pengguna, dan `POST /notifikasi/baca-semua` menandai seluruh notifikasi pengguna sebagai sudah dibaca (`dibaca_pada = now()`).

### FR-12: Konsol Dewan Kurator Admin
- **Prioritas:** Tinggi (Wajib)
- **Aktor:** Dewan Kurator Admin (`middleware(['auth', 'role:admin'])`)
- **Rincian Kebutuhan:**
  - `FR-12.1`: **Ringkasan Kurasi (`/admin`):** Menampilkan rekap metrik nyata (total kedai disetujui, menunggu, antrean usulan, antrean label otentik, total kedai otentik disetujui, rata-rata rating ulasan tampil, sebaran per wilayah, dan kategori terpopuler).
  - `FR-12.2`: **Meja Kurator & Hidangan Pusaka (`/admin/verifikasi`):** Memproses persetujuan, penolakan/revisi destinasi (wajib catatan minimal 5 karakter + notifikasi bila `pemilik_id` ada), penerbitan/penolakan/pencabutan Label Otentik Batak secara terpisah, persetujuan usulan komunitas (`setujuiUsulan`: langsung menerapkan payload, memberi `+1 poin_kontribusi`, dan notifikasi), revisi usulan (`revisiUsulan`: wajib catatan 5-500 karakter + notifikasi), penambahan kedai/menu langsung, serta CRUD penuh cerita induk **Hidangan Pusaka**.
  - `FR-12.3`: **Moderasi Komunitas (`/admin/ulasan`):** Mengubah `status_moderasi` ulasan (`tampil|ditahan|dihapus`), mengubah `status_moderasi` cerita komunitas (`tampil|ditahan`), dan menghapus topik diskusi beserta seluruh jawabannya.
  - `FR-12.4`: **Peta Sebaran Spasial (`/admin/peta`):** Menampilkan seluruh kedai (termasuk menunggu/ditolak/otentik) dengan kode warna status di atas klaster Leaflet (`maxClusterRadius: 38`) bersama titik Wisata Alam dan filter sisi klien.
  - `FR-12.5`: **Master Data Wilayah & Kategori (`/admin/master`):** CRUD kategori makanan (validasi unik pada tambah dan ubah) dan wilayah kecamatan/kabupaten, dengan perlindungan integritas yang menolak penghapusan apabila masih direferensikan oleh `destinasi` atau `wisata_alam`.
  - `FR-12.6`: **Manajemen Pengguna (`/admin/pengguna`):** Melihat, menambah, menyunting role/tipe penilai/status aktif, memblokir/mengaktifkan (`blokir`), dan menghapus akun pengguna, dengan proteksi keras melarang admin menghapus, memblokir, atau menurunkan role akunnya sendiri.
  - `FR-12.7`: **Profil & Ekspor Log Kurasi (`/admin/profil`, `/admin/profil/log/export`):** Menampilkan riwayat verifikasi destinasi dan menyediakan unduhan CSV (`log-kurasi-toba-kuliner.csv`, UTF-8) menggunakan `fputcsv()` serta sanitasi awalan formula (`=`, `+`, `-`, `@`, `\t`, `\r`) untuk mencegah *CSV Formula Injection*.

---

## 4. Kebutuhan Antarmuka Eksternal

### 4.1 Antarmuka Pengguna (*User Interface*)
- **Sistem Desain:** Palet warna etnis Batak Toba (Maroon Ulos `#8B1E2D`, Maroon Gelap `#6B0119`, Emas Gorga `#C9A24B` / `#FDD275`, Krem Hangat `#FAF5EA`) dengan garis aksen Gorga tiga warna (`.gorga-trim`) dan tipografi `Epilogue` (judul) serta `Plus Jakarta Sans` (teks isi).
- **Mode Tampilan:** Mendukung peralihan **Mode Terang / Gelap** yang tersimpan pada `localStorage('toba-theme')` dengan fallback `prefers-color-scheme: dark`.
- **Responsivitas:** Tata letak adaptif dari ponsel (`360px`) hingga layar lebar (`1340px+`), dilengkapi bilah navigasi bawah khusus mobile (`d-lg-none`: Beranda, Pusaka, Jelajah, Peta, Komunitas) dan *skip-to-content link*.

### 4.2 Antarmuka Perangkat Keras
- Mengakses sensor lokasi perangkat melalui Web **Geolocation API** (`navigator.geolocation.getCurrentPosition`) atas persetujuan pengguna untuk penentuan Titik Awal (A) pada `/peta`, `/destinasi/{id}`, dan `/rencana/{id}`.

### 4.3 Antarmuka Perangkat Lunak dan Layanan Eksternal

| Layanan Eksternal | Protokol / Endpoint | Tujuan Penggunaan | Penanganan Kegagalan |
|---|---|---|---|
| **OpenStreetMap Tiles** | HTTPS (`tile.openstreetmap.org`) | Peta jalan dasar pada Leaflet | Fallback tile bawaan Leaflet |
| **Esri World Imagery & CartoDB** | HTTPS (`server.arcgisonline.com`, `basemaps.cartocdn.com`) | Lapisan peta satelit + label jalan | Pengguna dapat berpindah ke lapisan OSM |
| **OpenTopoMap** | HTTPS (`tile.opentopomap.org`) | Lapisan topografi kontur kaldera | Pengguna dapat berpindah ke lapisan OSM |
| **OSRM Public API** | HTTPS REST (`router.project-osrm.org/route/v1/driving/...`) | Perutean jalan raya A-B dan multi-persinggahan (GeoJSON + steps) | Fallback polyline lurus putus-putus + tombol Google Maps |
| **Nominatim OSM** | HTTPS REST (`nominatim.openstreetmap.org/search` & `/reverse`) | Pencarian alamat Titik Awal A dan reverse geocoding koordinat | Input manual koordinat / geser pin peta tetap berfungsi |
| **Google Maps Directions** | HTTPS Redirect (`google.com/maps/dir/?api=1`) | Navigasi turn-by-turn eksternal | Terbuka di tab baru browser |
| **CDN Frontend** | HTTPS (jsDelivr, unpkg, Google Fonts) | Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Leaflet 1.9.4, MarkerCluster 1.5.3, Fonts | Preconnect header untuk menekan latensi |
| **Laravel Mailer** | Konfigurasi `.env` (`log` / SMTP) | Pengiriman tautan reset kata sandi | Exception ditangkap via `report($e)` agar tidak memunculkan error 500 |

### 4.4 Antarmuka Komunikasi
- Komunikasi klien-server menggunakan HTTP/HTTPS dengan perlindungan CSRF token (`@csrf`, `<meta name="csrf-token">`) pada seluruh request mutasi (`POST`, `PUT`, `PATCH`, `DELETE`).
- Endpoint data spasial `GET /peta/data` mengembalikan JSON terstruktur (`total`, `data`, `wisata_alam`).
- Endpoint kesehatan sistem `GET /up` disediakan untuk pemantauan ketersediaan layanan.
- Request dengan header `Accept: application/json` atau prefix `api/*` menerima respons error berformat JSON.

---

## 5. Kebutuhan Non-Fungsional (*Non-Functional Requirements*)

### NFR-01: Performa dan Optimasi Jaringan Terbatas
- `NFR-01.1`: Peta spasial wajib menggunakan `Leaflet.markercluster` (`maxClusterRadius: 42` pada publik, `38` pada admin) agar pemuatan pin di jaringan seluler kawasan Toba tetap ringan.
- `NFR-01.2`: Accessor rating pada model `Destinasi` wajib memanfaatkan relasi `ulasans` yang telah di-eager-load guna mencegah lonjakan query N+1.
- `NFR-01.3`: Pemuatan Google Fonts wajib menggunakan `<link rel="preconnect">` dan `<link rel="stylesheet">` di `<head>` (tanpa `@import` CSS yang memblokir render), dan transisi CSS hanya menganimasikan properti eksplisit (bukan `transition: all`).
- `NFR-01.4`: Target waktu respons endpoint JSON `/peta/data` di bawah **500 ms** pada kumpulan data terkurasi.

### NFR-02: Keamanan Informasi
- `NFR-02.1`: Seluruh kata sandi disimpan menggunakan hashing **Bcrypt** (12 rounds pada lingkungan standar) melalui cast `'password' => 'hashed'` pada model `User`.
- `NFR-02.2`: Seluruh formulir mutasi dilindungi CSRF token; sesi menggunakan cookie `http_only = true`, `same_site = lax`, masa berlaku 120 menit, dengan regenerasi ID sesi saat login dan invalidasi penuh saat logout atau penolakan role/status aktif.
- `NFR-02.3`: Reset kata sandi menggunakan token acak 64 karakter ter-hash, masa berlaku 60 menit, sekali pakai, pengiriman out-of-band, serta respons seragam anti-enumerasi email.
- `NFR-02.4`: Otorisasi berbasis peran (`EnsureRole`) dan kepemilikan sumber daya (`abort_if(..., 403)`) diterapkan pada konsol admin, pengeditan/penghapusan ulasan, kontribusi, diskusi, cerita, dan rencana kunjungan.
- `NFR-02.5`: Seluruh unggahan gambar divalidasi ketat tipe MIME (`jpg,jpeg,png,webp`) dan ukuran maksimal `2048 KB`.
- `NFR-02.6`: Seluruh model inti membatasi *mass assignment* (`$fillable` atau `$guarded = ['id']`), dan ekspor CSV admin wajib menetralkan awalan formula spreadsheet.

### NFR-03: Keandalan dan Integritas Data
- `NFR-03.1`: Operasi multi-tabel kritis (penyimpanan ulasan + foto, persetujuan usulan kontribusi) dijalankan secara konsisten agar tidak menghasilkan data parsial.
- `NFR-03.2`: Indeks unik basis data mencegah duplikasi ulasan per kedai, duplikasi dukungan usulan, duplikasi vote jawaban, duplikasi reaksi ulasan, dan duplikasi cap Paspor Jejak Rasa.
- `NFR-03.3`: Penghapusan master data `Wilayah` dan `KategoriMakanan` diblokir apabila masih digunakan oleh `destinasi` atau `wisata_alam`.
- `NFR-03.4`: Pembacaan file foto di `FotoDestinasi::isRasterImageFile()` mendeteksi berkas kosong maupun konten `<svg`/`<?xml` yang berkamuflase di ekstensi raster agar tidak memicu tampilan gambar rusak.

### NFR-04: Ketersediaan dan Ketahanan Inisialisasi
- `NFR-04.1`: `TobaPlatformBootstrap::ensureReady()` memastikan skema ekstensi tersedia secara idempoten tanpa menghentikan aplikasi apabila terjadi pengecualian saat boot.
- `NFR-04.2`: Endpoint `/up` tersedia sebagai titik pemeriksaan kesehatan (*health check*) aplikasi.

### NFR-05: Kegunaan dan Aksesibilitas
- `NFR-05.1`: Kontras teks pada latar maroon gelap dan terang memenuhi keterbacaan standar (WCAG AA >= 4.5:1 pada teks sekunder `.text-toba-on-dark-muted`).
- `NFR-05.2`: Elemen interaktif memiliki indikator fokus keyboard (`:focus-visible`), atribut `aria-label` untuk tombol ikon, `aria-hidden="true"` untuk ikon dekoratif, target sentuh minimal **44px** pada navigasi/paginasi mobile, serta menghormati preferensi `prefers-reduced-motion: reduce`.

### NFR-06: Keterpeliharaan dan Portabilitas
- `NFR-06.1`: Kode mengikuti konvensi PSR-12 (didukung `laravel/pint`), memisahkan controller publik (`App\Http\Controllers\`) dan kurator (`App\Http\Controllers\Admin\`).
- `NFR-06.2`: Skema basis data portabel antara SQLite, MySQL/MariaDB, dan PostgreSQL melalui Laravel Schema Builder dan Eloquent.

### NFR-07: Lokalisasi dan Zona Waktu
- `NFR-07.1`: Antarmuka, pesan validasi, dan notifikasi menggunakan Bahasa Indonesia yang sopan dan formal (sapaan `Anda`).
- `NFR-07.2`: Perhitungan status `buka_sekarang` dan hari aktif `PasarOnan` wajib mengacu pada `Asia/Jakarta` (WIB).

---

## 6. Kebutuhan Data dan Skema Basis Data

### 6.1 Daftar Entitas Basis Data (31 Tabel)

| Kelompok | Nama Tabel | Model Eloquent | Peran Data |
|---|---|---|---|
| **Framework & Auth** | `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | `User` | Akun pengguna, pangkat/poin, sesi login, token reset, cache, antrean. |
| **Master & Spasial** | `wilayah`, `kategori_makanan`, `wisata_alam`, `pasar_onan` | `Wilayah`, `KategoriMakanan`, `WisataAlam`, `PasarOnan` | Data 7 kabupaten Kaldera Toba, kategori sajian, titik wisata alam, jadwal hari Onan. |
| **Ensiklopedia & Kedai** | `hidangan_pusaka`, `destinasi`, `foto_destinasi`, `menu_destinasi`, `cerita_budaya`, `pengajuan_otentik`, `statistik_kunjungan` | `HidanganPusaka`, `Destinasi`, `FotoDestinasi`, `MenuDestinasi`, `CeritaBudaya`, `PengajuanOtentik`, `StatistikKunjungan` | Atlas hidangan & anatomi rempah, kedai kuliner, foto, menu, cerita adat, status otentik, analitik kunjungan harian. |
| **Ulasan & Paspor** | `ulasan`, `foto_ulasan`, `ulasan_balasan`, `ulasan_reaksi`, `jejak_rasa_user` | `Ulasan`, `FotoUlasan`, `UlasanBalasan`, `UlasanReaksi`, `JejakRasaUser` | Penilaian berbobot (1.5x/1.0x), foto ulasan, balasan, reaksi, cap Paspor Jejak Rasa. |
| **Komunitas & Kontribusi** | `usulan_kontribusi`, `dukungan_kontribusi`, `diskusi_tanya`, `diskusi_jawaban`, `diskusi_vote`, `cerita_komunitas`, `notifikasi` | `UsulanKontribusi`, `DukunganKontribusi`, `DiskusiTanya`, `DiskusiJawaban`, `CeritaKomunitas`, `Notifikasi` | 5 jenis usulan/Wiki-Edit, validasi kolektif, forum tanya jawab + vote, jurnal cerita, notifikasi in-app. |
| **Perencanaan Rute** | `itinerary`, `itinerary_item`, `itinerary_komentar` | `Itinerary`, `ItineraryItem`, `ItineraryKomentar` | Rencana kunjungan, titik asal A, urutan persinggahan multi-hari, komentar tips. |

### 6.2 Diagram Keterhubungan Entitas Inti (ERD)

```mermaid
erDiagram
    USERS ||--o{ DESTINASI : "mengusulkan / memverifikasi"
    USERS ||--o{ ULASAN : "menulis"
    USERS ||--o{ JEJAK_RASA_USER : "mencatat cap"
    USERS ||--o{ USULAN_KONTRIBUSI : "mengajukan"
    USERS ||--o{ DISKUSI_TANYA : "bertanya"
    USERS ||--o{ CERITA_KOMUNITAS : "menerbitkan"
    USERS ||--o{ ITINERARY : "membuat"
    USERS ||--o{ NOTIFIKASI : "menerima"

    WILAYAH ||--o{ DESTINASI : "berlokasi di"
    WILAYAH ||--o{ WISATA_ALAM : "mencakup"
    WILAYAH ||--o{ PASAR_ONAN : "menyelenggarakan"

    KATEGORI_MAKANAN ||--o{ DESTINASI : "mengelompokkan"
    KATEGORI_MAKANAN ||--o{ HIDANGAN_PUSAKA : "mengklasifikasi"

    HIDANGAN_PUSAKA ||--o{ MENU_DESTINASI : "ditautkan ke"
    HIDANGAN_PUSAKA ||--o{ JEJAK_RASA_USER : "dicicipi pada"

    DESTINASI ||--o{ FOTO_DESTINASI : "memiliki"
    DESTINASI ||--o{ MENU_DESTINASI : "menyajikan"
    DESTINASI ||--o{ CERITA_BUDAYA : "memiliki"
    DESTINASI ||--o{ ULASAN : "dinilai oleh"
    DESTINASI ||--o{ STATISTIK_KUNJUNGAN : "mencatat"
    DESTINASI ||--o{ PENGAJUAN_OTENTIK : "diajukan pada"
    DESTINASI ||--o{ USULAN_KONTRIBUSI : "disunting lewat"

    ULASAN ||--o{ FOTO_ULASAN : "melampirkan"
    ULASAN ||--o{ ULASAN_BALASAN : "dibalas pada"
    ULASAN ||--o{ ULASAN_REAKSI : "mendapat"

    USULAN_KONTRIBUSI ||--o{ DUKUNGAN_KONTRIBUSI : "divalidasi oleh"
    DISKUSI_TANYA ||--o{ DISKUSI_JAWABAN : "dijawab oleh"
    ITINERARY ||--o{ ITINERARY_ITEM : "berisi persinggahan"
    ITINERARY ||--o{ ITINERARY_KOMENTAR : "dikomentari pada"
    DESTINASI ||--o{ ITINERARY_ITEM : "menjadi tujuan"
    WISATA_ALAM ||--o{ ITINERARY_ITEM : "menjadi tujuan"
```

### 6.3 Indeks Unik dan Aturan Integritas Utama

| Tabel | Aturan Unik / Integritas | Tujuan Bisnis |
|---|---|---|
| `users` | `UNIQUE(email)` | Mencegah akun duplikat pada alamat email yang sama. |
| `hidangan_pusaka` | `UNIQUE(slug)` | Menjamin URL kanonis `/pusaka/{slug}` unik. |
| `ulasan` | `UNIQUE(destinasi_id, user_id)` (ditegakkan juga di controller) | Mencegah spam rating berulang oleh akun yang sama pada satu kedai. |
| `dukungan_kontribusi` | `UNIQUE(usulan_id, user_id)` | Satu pengguna hanya dapat memvalidasi satu kali per usulan. |
| `diskusi_vote` | `UNIQUE(jawaban_id, user_id)` | Satu pengguna hanya dapat memberi 1 suara per jawaban. |
| `ulasan_reaksi` | `UNIQUE(ulasan_id, user_id, jenis)` | Satu reaksi per jenis per pengguna pada satu ulasan. |
| `jejak_rasa_user` | `UNIQUE(user_id, hidangan_pusaka_id)` | Satu cap Paspor Jejak Rasa per hidangan per pengguna. |

---

## 7. Matriks Ketertelusuran Kebutuhan (*Requirements Traceability Matrix*)

| ID | Ringkasan Kebutuhan | Controller & Middleware | Model / Tabel Utama | View Blade Utama |
|---|---|---|---|---|
| **FR-01** | Auth, Registrasi 2 Langkah, Reset Sandi | `AuthController`, `RegisterController`, `PasswordResetController`, `Admin\AuthController`, `EnsureRole` | `User`, `password_reset_tokens`, `sessions` | `auth/*`, `admin/login.blade.php` |
| **FR-02** | Beranda, Atlas Pusaka, Pencocok Rasa, Onan | `HomeController`, `PusakaController` | `HidanganPusaka`, `PasarOnan`, `Destinasi` | `welcome.blade.php`, `pusaka/index.blade.php`, `pusaka/show.blade.php` |
| **FR-03** | Jelajah Kedai & Bandingkan 2-3 Kedai | `JelajahController` | `Destinasi`, `Wilayah`, `KategoriMakanan` | `jelajah/index.blade.php` |
| **FR-04** | Peta Budaya, Haversine, WIB, OSRM A-B | `PetaController` (`index`, `data`) | `Destinasi`, `WisataAlam`, `Wilayah`, `KategoriMakanan` | `peta/index.blade.php` |
| **FR-05** | Detail Kedai, Statistik, Kabar Lapangan | `DestinasiController`, `KontribusiController@laporKabarLapangan` | `Destinasi`, `MenuDestinasi`, `CeritaBudaya`, `StatistikKunjungan` | `destinasi/show.blade.php` |
| **FR-06** | Ulasan, Skor Berbobot 1.5x/1.0x, Balasan/Reaksi | `UlasanController`, `KontribusiController` (`balasUlasan`, `reaksiUlasan`) | `Ulasan`, `FotoUlasan`, `UlasanBalasan`, `UlasanReaksi` | `ulasan/create.blade.php`, `destinasi/show.blade.php` |
| **FR-07** | Paspor Jejak Rasa & Profil Pengguna | `PusakaController`, `ProfilController` | `JejakRasaUser`, `User` | `profil/paspor.blade.php`, `profil/edit.blade.php`, `profil/keamanan.blade.php`, `profil/ulasan.blade.php` |
| **FR-08** | Forum Tanya Warga Lokal & Jurnal Cerita | `KomunitasController` | `DiskusiTanya`, `DiskusiJawaban`, `diskusi_vote`, `CeritaKomunitas` | `komunitas/index.blade.php` |
| **FR-09** | Kontribusi 5 Jenis, Wiki-Edit & Reputasi | `KontribusiController` | `UsulanKontribusi`, `DukunganKontribusi`, `User`, `Destinasi` | `kontribusi/index.blade.php`, `kontribusi/edit.blade.php` |
| **FR-10** | Rencana Kunjungan, OSRM Multi-Stop, Kalkulator | `ItineraryController`, `ProfilController@rencanaSaya` | `Itinerary`, `ItineraryItem`, `ItineraryKomentar`, `WisataAlam` | `itinerary/index.blade.php`, `itinerary/create.blade.php`, `itinerary/show.blade.php`, `profil/rencana.blade.php` |
| **FR-11** | Pusat Notifikasi In-App | `NotifikasiController` | `Notifikasi` | `notifikasi/index.blade.php`, `layouts/app.blade.php` |
| **FR-12** | Konsol Dewan Kurator Admin | `Admin\DashboardController`, `VerifikasiController`, `UlasanController`, `PetaController`, `MasterController`, `KategoriController`, `WilayahController`, `PenggunaController`, `ProfilController` | Seluruh entitas inti & `HidanganPusaka` | `admin/*.blade.php`, `partials/admin-nav.blade.php` |
| **NFR-01..07** | Performa, Keamanan, Keandalan, Aksesibilitas, WIB | `bootstrap/app.php`, `AppServiceProvider`, `TobaPlatformBootstrap`, `EnsureRole`, `EnsureUserIsActive` | Skema indeks unik & relasi | `layouts/app.blade.php`, `resources/css/toba.css` |

---

## 8. Kriteria Verifikasi, Pengujian, dan Catatan Kualitas Aktual

### 8.1 Tingkatan Pengujian Target
1. **Unit Testing (`tests/Unit/`):** Pengujian terisolasi untuk rumus jarak `haversine()`, logika `is_buka_sekarang` lintas tengah malam (WIB), kalkulasi `skor_berbobot` (1.5x lokal vs 1.0x wisatawan), `User::isPenjagaRasa()`, `FotoDestinasi::isRasterImageFile()`, dan `Admin\ProfilController::sanitizeCsvCell()`.
2. **Integration / Feature Testing (`tests/Feature/`):** Pengujian alur penuh HTTP (200/302/403/404) mencakup registrasi 2 langkah, reset sandi token 60 menit, penolakan akun nonaktif & lintas role (`403`), moderasi ulasan tanpa bypass edit, auto-terbit `sunting_kedai` pada 2 dukungan validasi, proteksi rencana `draf`, guard hapus data master, serta struktur JSON `/peta/data`.
3. **User Acceptance Testing (UAT):** Skenario nyata bersama pengguna wisatawan dan warga lokal untuk pencarian hidangan pusaka berbasis status halal, pembandingan 2-3 kedai, penyusunan rencana kunjungan + kalkulator biaya rombongan, hingga penulisan ulasan dan kontribusi *Wiki-Edit*.

### 8.2 Catatan Teknis & Tindak Lanjut Kualitas yang Teridentifikasi
Berdasarkan inspeksi langsung terhadap basis kode saat dokumen ini disusun, terdapat beberapa catatan teknis yang direkomendasikan untuk tahap pengerasan berikutnya:
1. **Pemasangan Middleware `'aktif'` pada Grup `auth`:** Middleware `EnsureUserIsActive` (alias `'aktif'`) sudah terdaftar di `bootstrap/app.php`, namun pada `routes/web.php` belum ditempelkan langsung pada grup `Route::middleware('auth')`. Menambahkan `Route::middleware(['auth', 'aktif'])` akan memastikan akun pengguna komunitas yang diblokir admin langsung terkeluar pada request berikutnya tanpa menunggu login ulang.
2. **Konfigurasi Uji Terisolasi:** Menyelaraskan `phpunit.xml` agar memakai SQLite `:memory:` sehingga pengujian otomatis tidak mengubah basis data lokal.
3. **Penyelarasan Kamus Istilah UI:** Menyeragamkan variasi label minor antar halaman (mis. `Kedai` vs `Destinasi` vs `Toko`, `Dewan Kurator` vs `Admin`, `Persinggahan` vs `Stop`, `Sunting` vs `Edit`, dan ejaan `Otentik` vs `Autentik`).
4. **Sinkronisasi Dokumentasi Pendukung:** Memperbarui `README.md` dan dokumen proyek lama agar mencerminkan arsitektur **2 Peran Aktif** saat ini (tanpa rute `/mitra/*`).
