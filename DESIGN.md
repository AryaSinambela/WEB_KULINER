# DESIGN.md: Arah Desain Toba Kuliner

## Design Read
Reading this as: interactive ethnogastronomy encyclopedia and local community platform for travelers and Toba locals, in a Batak Ulos and Gorga editorial heritage language, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.

## Tiga Dial Kelincahan (Liveliness Dials)
- **ENERGY: 2 (Balanced Editorial):** Judul bergaya pahatan tegas (`Epilogue`) dengan aksen pita struktural tiga warna Gorga (`Hitam, Marun, Gading`) memberi karakter budaya Batak yang kuat sejak layar pertama tanpa ornamen berlebihan.
- **RHYTHM: 2 (Consistent with Deliberate Breaks):** Halaman utama dan halaman eksplorasi memadukan tata letak asimetris 7:5 pada pengantar, panel interaktif penuh untuk *Pencocok Rasa* dan *Radar Hari Onan*, daftar editorial untuk cerita pusaka, serta kisi kartu proporsional untuk kedai.
- **MOTION: 1 (Hover & State Feedback Only):** Tidak ada animasi masuk berulang (*scroll-reveal*) atau gerakan berputar tanpa henti; transisi hanya memberi umpan balik sentuh/hover, buka-tutup akordion, dan perpindahan tab, serta berhenti penuh saat `prefers-reduced-motion: reduce` aktif.

## Palet Warna Terikat (3 Warna Inti + 1 Aksen)
1. **Inti 1, Marun Ulos (`#8B1E2D` terang / `#E27A87` gelap):** Warna tindakan utama, penanda aktif, dan aksen tajuk utama yang merujuk pada benang merah tua tenun Ulos Ragi Hotang.
2. **Inti 2, Hitam Gorga (`#231815` teks terang / `#161210` kanvas gelap):** Warna teks utama berkontras tinggi (> 12:1 di atas gading) dan bidang struktural yang merujuk pada jelaga arang ukiran Rumah Bolon.
3. **Inti 3, Gading Tenun (`#FAF5EA` dasar, `#F2ECE0` kontainer, `#FFFFFF` permukaan kartu; mode gelap `#161210` dasar, `#211B18` permukaan kartu, `#2C2420` kontainer):** Latar hangat menyerupai serat kapas tenun agar esai cerita budaya nyaman dibaca lama.
4. **Aksen Tunggal, Emas Tenun (`#B88928` garis, `#6E4E08` teks di atas `#FDF6E2` terang / `#F4CC6B` teks di atas `#352810` gelap):** Digunakan khusus untuk penanda keotentikan budaya, kontributor *Penjaga Rasa*, dan sorotan penting dengan rasio kontras minimum >= 5.8:1 (memenuhi WCAG AA).

### Warna Fungsional Status Kehalalan (Selaras Palet Hangat)
- **100% Halal:** Latar `#E6F4EC`, teks `#115E38` (mode gelap: latar `#133625`, teks `#8CE0B1`).
- **Halal-Friendly (Bebas Babi/Lard):** Latar `#FDF6E2`, teks `#6E4E08` (mode gelap: latar `#352810`, teks `#F4CC6B`).
- **Non-Halal (Kuliner Adat):** Latar `#FCE8EB`, teks `#7A1624` (mode gelap: latar `#3B151B`, teks `#F7A8B2`).

## Tipografi
- **Heading (`Epilogue`, 600/700/800):** Proporsi geometris tegas yang memberi suara tajuk majalah budaya dan pembeda jelas dari teks isi.
- **Body & Kontrol UI (`Plus Jakarta Sans`, 400/500/600/700):** Keterbacaan tinggi untuk narasi bahasa Indonesia panjang, istilah bahasa Batak, tabel kurasi, serta label tombol berukuran kompak di ponsel.
- **Skala Cair (`clamp`):** Ukuran teks dasar `clamp(0.9375rem, 0.9rem + 0.2vw, 1rem)`, `h1` `clamp(1.75rem, 1.35rem + 1.8vw, 2.65rem)`, `h2` `clamp(1.375rem, 1.15rem + 1vw, 1.9rem)`, `h3` `clamp(1.15rem, 1.05rem + 0.5vw, 1.4rem)`.

## Skala Sudut, Elevasi, & Motif Identitas
- **Motif Identitas:** Garis struktural tiga warna *Gorga Sitompi* (`gorga-trim`, tinggi `4px`) di puncak dokumen sebagai penanda khas setiap halaman Toba Kuliner.
- **Skala Border Radius:**
  - `8px` (`--radius-sm`): Input form, select, tombol standar, dan sel kontrol.
  - `12px` (`--radius-md`): Kotak cerita dalam kartu, panel filter, dialog modal.
  - `16px` (`--radius-lg`): Kartu konten utama dan kanvas peta.
  - `999px` (`--radius-pill`): Khusus lencana status ringkas (status halal, lencana otentik, penghitung antrean).
- **Elevasi Selektif:** Hanya kartu destinasi/cerita yang dapat diklik dan menu melayang (dropdown/modal) yang memiliki bayangan lembut; kontainer form, tabel, dan kotak filter duduk rata dengan garis batas tegas `1px` agar hierarki fokus terjaga.

## Tema Terang & Gelap
- Menyediakan tombol pengubah tema **Terang / Gelap** di bilah navigasi atas yang langsung bekerja pada seluruh permukaan, teks, input form, modal, dan tabel di kedua mode.

## Alasan Satu Baris per Keputusan Utama (R-31)
- **Warna Marun, Hitam Gorga, Gading, & Emas:** Mengangkat tiga warna kosmologi ukiran Gorga Batak (*narara, nabirong, nabontar*) ditambah aksen benang emas Ulos agar identitas produk tidak bisa tertukar dengan direktori makanan generik.
- **Tipografi Epilogue & Plus Jakarta Sans:** Memisahkan suara tajuk dokumentasi budaya dari teks antarmuka fungsional sehingga esai adat panjang tetap ringan dibaca di layar ponsel.
- **Tata Letak Berpusat pada Cerita & Interaksi:** Mengutamakan pencocok rasa, cerita hidangan pusaka, dan tanya-jawab warga lokal sebelum daftar kedai agar pengguna memahami makna makanan sebelum berangkat.
- **Spasi & Ukuran Sentuh >= 44px:** Menjaga keterbacaan di luar ruangan saat wisatawan sedang berada di pasar pekan (*Onan*) atau perjalanan lingkar danau.
- **Kartu Selektif Tanpa Animasi Masuk Massal:** Membatasi kartu berbayang hanya pada objek jelajah (hidangan dan kedai) supaya form kontribusi dan meja kurasi Admin tetap tenang serta cepat dipindai.
- **Ikon Kontekstual Tanpa Emoji Dekoratif:** Menggunakan ikon garis hanya sebagai penanda fungsi nyata (lokasi, waktu buka, filter, simpan) dengan label teks yang jelas.
