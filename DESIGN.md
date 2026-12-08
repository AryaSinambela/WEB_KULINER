# DESIGN.md: Arah Desain Toba Kuliner

## Design Read
Reading this as: interactive ethnogastronomy encyclopedia and local community platform for travelers and Toba locals, in a calm Batak Toba architectural and textile heritage language (Rumah Bolon, Ulos Tenun, and Gorga Ipon-ipon), dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.

## Tiga Dial Kelincahan (Liveliness Dials)
- **ENERGY: 2 (Balanced Editorial):** Menggabungkan kejelasan arsitektur modern dengan identitas budaya Batak Toba yang terukur: lambang atap pelana *Rumah Bolon* pada merek, pita tenun *Ulos Ragi Hotang* di puncak layar, serta pemisah geometris *Gorga Ipon-ipon* antar seksi utama tanpa memenuhi area baca dengan motif latar.
- **RHYTHM: 2 (Consistent with Deliberate Breaks):** Halaman utama bergerak dari Hero 7:5 berbingkai atap *Rumah Bolon* dan ringkasan metrik terbuka (`.toba-ledger`), ke panel interaksi *Pencocok Rasa* berdampingan daftar terbuka *Pasar Onan*, lalu kisi kartu kedai terkurasi dan daftar diskusi komunitas bernapas.
- **MOTION: 1 (Hover & State Feedback Only):** Tidak ada animasi masuk berulang (*scroll-reveal*) atau gerakan berputar tanpa henti; transisi hanya memberi umpan balik sentuh/hover, buka-tutup akordion, dan perpindahan tab, serta berhenti penuh saat `prefers-reduced-motion: reduce` aktif.

## Palet Warna Terikat (3 Warna Inti + 1 Aksen)
1. **Inti 1, Marun Ulos (`#8B1E2D` terang / `#E27A87` gelap):** Warna tindakan utama, atap lambang *Rumah Bolon*, benang dominan *Ulos*, dan aksen tajuk utama.
2. **Inti 2, Hitam Gorga (`#231815` teks terang / `#161210` kanvas gelap):** Warna teks utama berkontras tinggi (> 12:1 di atas gading) dan balok struktur ukiran *Rumah Bolon*.
3. **Inti 3, Gading Tenun (`#FAF5EA` dasar, `#F2ECE0` kontainer, `#FFFFFF` permukaan kartu; mode gelap `#161210` dasar, `#211B18` permukaan kartu, `#2C2420` kontainer):** Latar serat tenun tenang agar narasi adat panjang dan daftar kedai jernih dipindai.
4. **Aksen Tunggal, Emas Tenun (`#B88928` garis/aksen, `#6E4E08` teks di atas `#FDF6E2` terang / `#F4CC6B` teks di atas `#352810` gelap):** Digunakan untuk siluet ukiran *Gorga Sitompi*, penanda *Otentik Batak*, dan kontributor *Penjaga Rasa* dengan kontras minimum >= 5.8:1 (WCAG AA).

### Warna Fungsional Status Kehalalan (Selaras Palet Hangat)
- **100% Halal:** Latar `#E6F4EC`, teks `#115E38` (mode gelap: latar `#133625`, teks `#8CE0B1`).
- **Halal-Friendly (Bebas Babi/Lard):** Latar `#FDF6E2`, teks `#6E4E08` (mode gelap: latar `#352810`, teks `#F4CC6B`).
- **Non-Halal (Kuliner Adat):** Latar `#FCE8EB`, teks `#7A1624` (mode gelap: latar `#3B151B`, teks `#F7A8B2`).

## Motif Budaya Toba & Penerapan Terkendali (R-31)
- **Lambang Arsitektur Rumah Bolon (`partials/toba-mark.blade.php`):** Menggantikan kotak huruf generik `TK` dengan siluet atap pelana berujung tanduk (*tanjuk*), tiang kolong *Rumah Bolon*, dan permata *Gorga* agar merek langsung dikenali sebagai produk budaya Danau Toba.
- **Pita Tenun Ulos & Gorga Puncak (`.gorga-trim`, `.ulos-seam`):** Pita tenun geometris 4-warna kosmologi Batak di atas bilah navigasi, bingkai tajuk *Atlas Pusaka*, dan bingkai visual utama untuk memberi tekstur kain *Ulos* tanpa mengganggu keterbacaan teks di bawahnya.
- **Bingkai Pedimen Rumah Bolon (`partials/rumah-bolon-frame.blade.php`):** Mahkota lengkung atap rumah adat di atas kartu sajian utama Hero Beranda agar titik fokus pertama layar membawa identitas visual Batak tanpa menutupi foto makanan dengan lencana bertumpuk.
- **Pemisah Geometris Gorga Ipon-ipon (`partials/gorga-divider.blade.php`):** Garis pemisah tipis dengan ukiran segitiga *ipon-ipon* di tengahnya antar seksi utama sebagai penanda pergantian topik sekaligus memberi ruang bernapas putih yang jelas.
- **Aksen Tenun Kotak Cerita Adat (`.story-callout`):** Sisi kiri memakai tepian tenun ganda marun dan benang emas dengan penanda *Gorga* ringkas agar blok makna adat *Dalihan Na Tolu* terasa berakar budaya, bukan garis pinggir generik.
- **Bayangan Siluet Kaldera & Perkampungan Rumah Bolon (`partials/toba-backdrop.blade.php`, `.hero-toba-stage`):** Lapisan siluet perbukitan Danau Toba, 3 atap Rumah Bolon, serta gradasi kabut pagi beropasitas rendah (`~5-9%`) di balik tajuk utama (`R-01`, `R-07`) untuk memberi kedalaman suasana daerah tanpa mengurangi kontras baca teks utama (> 11:1).
- **Watermark Sudut Desa Na Ualu (`partials/gorga-corner.blade.php`) & Elevasi Selektif Hero (`--shadow-hero`):** Bayangan motif kompas delapan arah Batak hadir samar di sudut panel kolaborasi, sedangkan bayangan angkat berlapis (`--shadow-hero`) diterapkan khusus pada kartu utama Hero agar fokus pertama layar terangkat tenang dari latar cakrawala (`R-12`).
- **Halaman Masuk Editorial Bertingkat (`.toba-stagger-gallery`):** Mengadaptasi susunan dua foto sajian khas asimetris di desktop sambil memprioritaskan formulir di urutan pertama pada layar ponsel (`order-1 order-lg-2`) agar pengguna langsung dapat masuk tanpa menggulir panjang (`R-03`, `R-14`).
- **Pengurangan Kotak Bertumpuk & Reflow Seluler 3-Tahap (`R-03`, `antislop-layoutmobile`):** Baris metrik terbuka (`.toba-ledger`), daftar terpisah garis tipis (`.toba-list-row`), bilah filter form 3-tahap (`1 -> 2 -> 3` kolom), tinggi kanvas peta seluler adaptif (`48dvh`), dan navigasi atas ringkas di ponsel (`60px`) memastikan setiap layar ponsel, tablet, hingga desktop bebas geser horizontal serta mudah disentuh (`>= 44px`).

## Tipografi, Sudut, & Elevasi Modern
- **Heading (`Epilogue`, 600/700/800) & Body (`Plus Jakarta Sans`, 400/500/600/700):** Memisahkan wibawa tajuk ensiklopedia budaya dengan tracking modern (`-0.03em` pada display H1) dari kejernihan kontrol seluler dan tabel Admin.
- **Skala Cair (`clamp`):** Body `clamp(0.9375rem, 0.9rem + 0.2vw, 1rem)`, H1 `clamp(1.85rem, 1.4rem + 2vw, 2.9rem)`, H2 `clamp(1.375rem, 1.15rem + 1vw, 1.9rem)`, H3 `clamp(1.15rem, 1.05rem + 0.5vw, 1.4rem)`.
- **Bilah Navigasi Tembus Pandang Terbatas (`R-10`, Maks. 2 Elemen):** Efek `backdrop-filter: blur(10px)` beropasitas tinggi (`93%`) hanya dipakai pada `.navbar-toba` dan `.mobile-bottom-nav` agar siluet latar kaldera dan konten di bawahnya terasa mengalir halus saat digulir sambil menjaga kontras teks > 11:1; semua kartu dan form tetap solid.
- **Garis Aktif Halus, Pencarian Fokus, & Umpan Balik Sentuh (`MOTION 1`):** Tautan navbar desktop aktif ditandai garis bawah marun bersih, kotak pencarian Hero (`.surface-search`) menyorot lembut saat `:focus-within`, foto kartu interaktif memberi zoom halus `1.03x` saat dihover, dan tombol memberi umpan balik tekan (`scale(0.985)`).
- **Skala Sudut (`10px / 14px / 18px`, `999px` khusus lencana status ringkas) & Target Sentuh `>= 44px`:** Seluruh tombol, input (`min-height: 46px`), filter hari *Onan*, dan tombol bedah rempah memenuhi kenyamanan sentuh lapangan maupun ponsel.
- **Tema Terang & Gelap (`R-34`):** Seluruh token warna, kaca bilah atas (`--toba-navbar-glass`), jalur SVG *Rumah Bolon*, siluet cakrawala Kaldera, tenun *Ulos*, serta *Gorga* mengikuti variabel tema agar tetap tajam di kedua mode.
