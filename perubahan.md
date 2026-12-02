# Dokumentasi Perubahan Sistem & Antarmuka: Toba Kuliner

Dokumen ini merangkum perombakan menyeluruh aplikasi **Toba Kuliner** dari direktori toko 3-peran (`User`, `UMKM`, `Admin`) menjadi **Platform Interaktif Etnogastronomi & Komunitas Penjelajah Rasa Danau Toba** dengan **2 peran inti (`User` dan `Admin / Dewan Kurator`)**.

---

## 1. Perubahan Peran Pengguna (3 Peran Menjadi 2 Peran)

| Komponen | Sebelumnya | Sesudah Perombakan |
|---|---|---|
| **Aktor Sistem** | `User` (Wisatawan/Lokal), `Mitra UMKM`, `Admin` | **`User`** (dengan profil penilai *Wisatawan* atau *Warga Lokal Kaldera*) dan **`Admin`** (*Dewan Kurator*). |
| **Portal Mitra UMKM (`/mitra/*`)** | 10 halaman khusus pemilik toko untuk registrasi toko, kelola menu, peta radius, dan klaim label otentik mandiri. | **Dihapus sepenuhnya.** Warung tradisional di kawasan Toba didokumentasikan secara gotong-royong oleh Komunitas User dan Dewan Kurator. |
| **Pangkat Reputasi User** | Tidak ada pembeda hak kontribusi. | **2 Tingkat Fungsional:** *Penjelajah Rasa* (pengguna awal) dan *Penjaga Rasa* (pengguna dengan >= 3 kontribusi terverifikasi atau Warga Lokal aktif yang dapat menyunting langsung pembaruan lapangan seperti harga dan jam buka). |

---

## 2. Arsitektur 3 Lapisan Cerita & Pembagian Persetujuan Admin

1. **Lapisan 1: Ensiklopedia Hidangan Pusaka & Anatomi Adat (`/pusaka`)**
   - Memuat sejarah asal-usul hidangan induk (*Arsik Ikan Mas*, *Naniura*, *Mie Gomak*, *Dali Ni Horbo*, *Ombus-ombus*, *Sambal Tuktuk*, *Saksang*), makna dalam adat *Dalihan Na Tolu*, bedah interaktif rempah endemik (*Andaliman*, *Asam Jungga*, *Bunga Rias*, *Kemiri Gongseng*), dan kamus istilah lokal.
   - **Wewenang:** Dibuat dan disahkan langsung oleh **Admin**, serta dapat diusulkan tambahannya (variasi daerah/istilah lokal) oleh **User** melalui persetujuan Admin.
2. **Lapisan 2: Kisah Dapur & Kedai Tradisi (`/jelajah` & `/destinasi/{id}`)**
   - Memuat keunikan tiap lapau/rumah makan, daftar menu, kisaran harga, status kehalalan transparan, serta laporan kondisi lapangan terkini (*Crowd-Status*).
   - **Wewenang:** Kedai baru, menu baru, perubahan status halal, dan nominasi *Label Otentik Batak* dari **User** **wajib melalui persetujuan Admin** (Admin dapat menyempurnakan draf cerita sebelum menerbitkan). Pembaruan lapangan ringan (harga/jam buka) dapat disunting bersama (*Wiki-Edit*) dengan riwayat revisi dan validasi sesama Warga Lokal (*Peer-Review* >= 2 dukungan) atau disahkan Admin.
3. **Lapisan 3: Jurnal Cerita Pengalaman & Tanya Warga Lokal (`/komunitas`)**
   - Memuat kisah pengalaman makan pengguna, diskusi tanya-jawab seputar kuliner/halal/adat dengan *upvote* dan jawaban terbaik, balasan ulasan, reaksi spesifik (*Membantu*, *Rasa Otentik*, *Ingin Coba*), serta komentar tips pada Rencana Kunjungan publik.
   - **Wewenang:** **Langsung tayang** agar interaksi antar-user hidup seketika, dilengkapi kontrol moderasi (*Tahan / Hapus*) oleh **Admin**.

---

## 3. Fitur Interaksi Baru yang Ditambahkan

### A. Interaksi User dengan Sistem Aplikasi
- **Kuis Interaktif "Pencocok Rasa Toba":** Menyaring rekomendasi hidangan pusaka dan kedai berdasarkan preferensi kehalalan, toleransi getar andaliman (Ringan/Sedang/Kuat), karakter sajian, dan waktu makan.
- **Bedah Interaktif "Anatomi Rempah & Adat":** Klik komponen bumbu pada halaman Hidangan Pusaka untuk membaca karakter rasa di lidah, fungsi masakan, dan makna adatnya.
- **Radar Waktu Makan & Kalender "Hari Onan":** Menampilkan jadwal pasar pekan kecamatan (*Onan Balige*, *Onan Porsea*, *Onan Pangururan*, *Onan Tarutung*, *Onan Dolok Sanggul*, *Onan Tigaras*) berdasarkan hari kunjungan beserta sajian pagi/siang/sore terbaik.
- **Paspor Jejak Rasa Kaldera (`/profil/paspor`):** Checklist interaktif bagi pengguna untuk menandai hidangan pusaka yang sudah dicicipi beserta catatan rasa pribadi dan progres eksplorasi 6 pilar kuliner.
- **Laci Bandingkan Kedai (*Compare Drawer*):** Membandingkan hingga 3 kedai secara berdampingan di halaman Jelajah.
- **Kalkulator Estimasi Anggaran Rombongan:** Menghitung perkiraan biaya makan sesuai jumlah peserta pada halaman Detail Rencana Kunjungan.

### B. Interaksi Antar-User & Kontribusi Komunitas
- **Forum "Tanya Warga Lokal" (`/komunitas`):** Tanya-jawab terstruktur lintas kabupaten dan topik dengan *upvote* jawaban membantu, penanda *Jawaban Warga Lokal*, penanda *Terjawab*, serta hak edit/hapus bagi pembuatnya.
- **Jurnal Cerita Komunitas (`/komunitas`):** Berbagi cerita pengalaman kuliner yang terhubung langsung ke hidangan pusaka dan kedai terkait.
- **Pusat Kontribusi & Wiki-Edit (`/kontribusi`):** Mengusulkan lapau baru, menambah menu makanan, menyunting pembaruan harga/jam buka, melengkapi cerita budaya, menominasikan *Label Otentik Batak*, mengedit/menghapus usulan sendiri selama menunggu kurasi, serta **Meja Validasi Sesama User (*Peer-Review*)**.
- **Diskusi Ulasan & Laporan Kondisi Lapangan (*Crowd-Status*):** Membalas ulasan pengguna lain, memberi 3 reaksi kontekstual, dan menekan status cepat kondisi kedai hari ini (*Masih Buka*, *Menu Utama Habis*, *Antrean Ramai*, *Buka Hari Onan*).
- **Rencana Kunjungan Publik & Tips Warga:** Membuka rencana rute ke publik agar warga lokal dapat memberi tips urutan/waktu singgah dan disalin pengguna lain.

---

## 4. Pembaruan UI, Aksesibilitas, & Tata Letak Responsif (`antislop`)

1. **Identitas Visual & Mode Tema (`DESIGN.md` & `resources/css/toba.css`):**
   - Menerapkan palet terikat *Warisan Ulos & Gorga* (Marun `#8B1E2D`, Hitam Gorga `#231815`, Gading Tenun `#FAF5EA`, aksen Emas `#B88928`) lengkap dengan **tombol pengubah tema Terang / Gelap** yang bekerja penuh di seluruh halaman.
   - Menghapus animasi masuk seragam (`.pop-in`) pada semua komponen, menghapus emoji dekoratif pada kontrol peta/form, menghapus lencana kapsul duplikatif di atas judul utama, serta menghapus seluruh karakter *em dash*.
2. **Kejujuran Data (`R-17`, `R-36`, `R-38`):**
   - Menghapus seluruh pembulatan angka palsu (`240+`, `1.800+`, `4.7`/`4.9` saat belum ada ulasan) dan menghapus kredensial pra-isi (`password123`) pada halaman login Admin. Semua angka dihitung langsung dari basis data.
3. **Tata Letak Mobile & Aksesibilitas (`R-03`, `R-25`, `R-32`, `R-39`, `R-40`):**
   - Menambahkan **Bilah Navigasi Bawah Mobile** (*Beranda, Pusaka, Jelajah, Komunitas, Rencana*) dengan ruang aman bawah yang tereservasi serta tombol `"Menu"` berlabel jelas.
   - Seluruh kontrol interaktif memenuhi target sentuh minimum `44x44px`, memiliki indikator `:focus-visible` yang jelas, label `<label for="...">` terhubung ke setiap input, satu `<h1>` per halaman tanpa lompatan jenjang heading, kontras memenuhi WCAG AA (>= 4.5:1), serta tabel Admin berubah menjadi kartu bertumpuk rapi pada layar ponsel tanpa geser horizontal.

---

## 5. Daftar Berkas Baru & Berkas yang Diperbarui

- **Dokumen Baru:** `DESIGN.md`, `perubahan.md`, `anti-slop/followup-001-2026-12-02.md`
- **Layanan & Model Baru:**
  - `app/Services/TobaPlatformBootstrap.php`
  - `database/migrations/2026_12_02_000001_upgrade_toba_interactive_community.php`
  - `app/Models/{HidanganPusaka,PasarOnan,UsulanKontribusi,DukunganKontribusi,DiskusiTanya,DiskusiJawaban,CeritaKomunitas,UlasanBalasan,UlasanReaksi,JejakRasaUser,ItineraryKomentar}.php`
- **Kontroler Baru & Diperbarui:**
  - Baru: `PusakaController.php`, `KomunitasController.php`, `KontribusiController.php`
  - Diperbarui: `HomeController.php`, `JelajahController.php`, `PetaController.php`, `DestinasiController.php`, `HalamanController.php`, `ItineraryController.php`, `ProfilController.php`, `AuthController.php`, `RegisterController.php`, `UlasanController.php`, serta kontroler `Admin/*` (`DashboardController`, `VerifikasiController`, `UlasanController`, `PenggunaController`, `PetaController`, `MasterController`, `ProfilController`).
- **Tampilan Blade Baru & Diperbarui:**
  - Layout & Partial: `layouts/app.blade.php`, `partials/profil-nav.blade.php`, `partials/admin-nav.blade.php`
  - Halaman Baru: `pusaka/index.blade.php`, `pusaka/show.blade.php`, `komunitas/index.blade.php`, `kontribusi/index.blade.php`, `kontribusi/edit.blade.php`, `profil/paspor.blade.php`
  - Halaman Diperbarui Menyeluruh: `welcome.blade.php`, `jelajah/index.blade.php`, `peta/index.blade.php`, `destinasi/show.blade.php`, `halaman/tentang.blade.php`, `itinerary/{index,create,show}.blade.php`, `auth/{login,register_peran,register_akun,forgot_password,reset_password}.blade.php`, `ulasan/create.blade.php`, `notifikasi/index.blade.php`, `profil/{edit,rencana,keamanan,ulasan}.blade.php`, `admin/{login,dashboard,verifikasi_index,verifikasi_show,peta,ulasan_index,master,pengguna_index,profil}.blade.php`.
