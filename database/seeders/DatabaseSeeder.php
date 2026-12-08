<?php

namespace Database\Seeders;

use App\Models\CeritaBudaya;
use App\Models\Destinasi;
use App\Models\FotoDestinasi;
use App\Models\Itinerary;
use App\Models\ItineraryItem;
use App\Models\KategoriMakanan;
use App\Models\MenuDestinasi;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\WisataAlam;
use App\Support\KulinerStoryCatalog;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['images/toko', 'images/menu', 'images/kategori', 'images/hero', 'images/default'] as $dir) {
            if (!is_dir(public_path($dir))) {
                @mkdir(public_path($dir), 0775, true);
            }
        }

        $admin = User::updateOrCreate(['email' => 'admin@tobakuliner.id'], [
            'nama'          => 'Ir. Togar Simanjuntak (Kurator)',
            'password'      => 'password123',
            'nomor_telepon' => '081268001001',
            'role'          => 'admin',
            'tipe_penilai'  => 'lokal',
        ]);

        $umkm1 = User::updateOrCreate(['email' => 'mitra@tobakuliner.id'], [
            'nama'          => 'Ompu David Marbun',
            'password'      => 'password123',
            'nomor_telepon' => '081375218890',
            'role'          => 'wisatawan',
            'tipe_penilai'  => 'lokal',
        ]);

        $lokal = User::updateOrCreate(['email' => 'lokal@tobakuliner.id'], [
            'nama'          => 'Binsar Situmorang',
            'password'      => 'password123',
            'nomor_telepon' => '081234567890',
            'role'          => 'wisatawan',
            'tipe_penilai'  => 'lokal',
        ]);

        $wisatawan = User::updateOrCreate(['email' => 'wisatawan@tobakuliner.id'], [
            'nama'          => 'Sarah Siregar',
            'password'      => 'password123',
            'nomor_telepon' => '082199881209',
            'role'          => 'wisatawan',
            'tipe_penilai'  => 'wisatawan',
        ]);

        // Master wilayah mencakup 7 kabupaten lingkar Kaldera Danau Toba.
        $balige         = Wilayah::firstOrCreate(['nama_kecamatan' => 'Balige', 'kabupaten' => 'Toba']);
        $laguboti       = Wilayah::firstOrCreate(['nama_kecamatan' => 'Laguboti', 'kabupaten' => 'Toba']);
        $porsea         = Wilayah::firstOrCreate(['nama_kecamatan' => 'Porsea', 'kabupaten' => 'Toba']);
        $pangururan     = Wilayah::firstOrCreate(['nama_kecamatan' => 'Pangururan', 'kabupaten' => 'Samosir']);
        $simanindo      = Wilayah::firstOrCreate(['nama_kecamatan' => 'Simanindo (Tuktuk)', 'kabupaten' => 'Samosir']);
        $parapat        = Wilayah::firstOrCreate(['nama_kecamatan' => 'Girsang Sipangan Bolon (Parapat)', 'kabupaten' => 'Simalungun']);
        $tarutung       = Wilayah::firstOrCreate(['nama_kecamatan' => 'Tarutung', 'kabupaten' => 'Tapanuli Utara']);
        $siborong       = Wilayah::firstOrCreate(['nama_kecamatan' => 'Siborongborong', 'kabupaten' => 'Tapanuli Utara']);
        $doloksanggul   = Wilayah::firstOrCreate(['nama_kecamatan' => 'Dolok Sanggul', 'kabupaten' => 'Humbang Hasundutan']);
        $lintong        = Wilayah::firstOrCreate(['nama_kecamatan' => 'Lintong Nihuta', 'kabupaten' => 'Humbang Hasundutan']);
        $merek          = Wilayah::firstOrCreate(['nama_kecamatan' => 'Merek (Tongging)', 'kabupaten' => 'Karo']);
        $silahisabungan = Wilayah::firstOrCreate(['nama_kecamatan' => 'Silahisabungan', 'kabupaten' => 'Dairi']);

        $katIkan    = KategoriMakanan::firstOrCreate(['nama' => 'Pusaka Ikan & Kuah']);
        $katMie     = KategoriMakanan::firstOrCreate(['nama' => 'Mie & Olahan Tepung']);
        $katKudapan = KategoriMakanan::firstOrCreate(['nama' => 'Kudapan & Kue Adat']);
        $katKopi    = KategoriMakanan::firstOrCreate(['nama' => 'Kopi & Teh Dataran Tinggi']);
        $katDaging  = KategoriMakanan::firstOrCreate(['nama' => 'Olahan Daging Tradisi']);
        $katSambal  = KategoriMakanan::firstOrCreate(['nama' => 'Bumbu & Sambal Khas']);

        $stores = [
            [
                'wilayah_id' => $balige->id,
                'kategori_id' => $katMie->id,
                'nama' => 'Kedai Mie Gomak Kuah Andaliman Pak Marbun',
                'foto_toko' => 'images/toko/toko-1-mie-gomak-marbun.jpg',
                'deskripsi' => 'Toko sarapan legendaris di jantung Pasar Onan Balige sejak 1982. Spesialis mie lidi kuah santan kuning kental dengan getar rasa andaliman pegunungan Toba yang dimasak di atas tungku kayu aren.',
                'alamat' => 'Jl. Bukit Barisan No. 14, Kompleks Pasar Onan Balige, Kab. Toba',
                'latitude' => 2.3338000,
                'longitude' => 99.0664000,
                'harga_min' => 15000,
                'harga_max' => 28000,
                'jam_buka' => '06:30:00',
                'jam_tutup' => '16:30:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal',
                'menus' => [
                    [
                        'nama_menu' => 'Mie Gomak Kuah Santan Andaliman',
                        'path_foto' => 'images/menu/menu-1-mie-gomak-kuah.jpg',
                        'harga' => 18000,
                        'deskripsi' => 'Mie lidi kenyal khas Toba diguyur kuah santan kunyit, serai, asam rias, dan ulekan andaliman segar dengan telur rebus.',
                        'cerita' => [
                            'judul' => 'Mie Gomak Kuah Santan Andaliman: Spageti Batak Penjaga Kehangatan Onan',
                            'asal_usul' => 'Lahir sebagai santapan pagi para pedagang dan petani yang turun dari perbukitan menuju Pasar Onan Balige sejak era 1970-an. Kuah santan panas berpadu andaliman menghangatkan tubuh dari kabut pagi Danau Toba.',
                            'makna_adat' => 'Melambangkan kebersamaan dan penyatuan rezeki di hari pekan (onan), di mana warga lintas marga duduk berdampingan menikmati semangkuk kuah hangat sebelum berdagang.',
                            'istilah_lokal' => 'Gomak = cara tradisional mengambil segenggam mie lidi dengan jari tangan bersih ke dalam mangkuk sebelum disiram kuah mendidih.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Mie Gomak Goreng Bumbu Rias',
                        'path_foto' => 'images/menu/menu-2-mie-gomak-goreng.jpg',
                        'harga' => 20000,
                        'deskripsi' => 'Mie lidi ditumis di atas wajan besi tebal menggunakan bunga rias (kecombrang), sawi kampung, dan sambal andaliman hijau.',
                        'cerita' => [
                            'judul' => 'Mie Gomak Goreng Bumbu Rias: Harmoni Aroma Asap & Bunga Kecombrang',
                            'asal_usul' => 'Variasi kering dari Mie Gomak yang biasa dibungkus daun pisang oleh para ibu sepulang dari pasar untuk buah tangan anak-anak di huta (kampung).',
                            'makna_adat' => 'Sering disajikan sebagai hidangan pengiring dalam acara arisan marga, melambangkan ikatan persaudaraan yang panjang dan tidak mudah terputus seperti helai mie lidi.',
                            'istilah_lokal' => 'Rias / Asam Rias = batang dan bunga kecombrang liar yang memberi aroma wangi segar dan asam alami.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Lontong Sayur Labu Siam Kuah Gomak',
                        'path_foto' => 'images/menu/menu-3-lontong-kuah-gomak.jpg',
                        'harga' => 17000,
                        'deskripsi' => 'Potongan lontong daun pisang disiram kuah gulai labu siam andaliman dan kerupuk merah.',
                        'cerita' => [
                            'judul' => 'Lontong Sayur Labu Siam Kuah Gomak: Perpaduan Padi Toba & Rempah Bukit',
                            'asal_usul' => 'Menggunakan beras lokal lembah Toba yang dipadatkan dalam selongsong daun pisang kepok, disajikan bersama kuah santan berbumbu kunyit tua.',
                            'makna_adat' => 'Beras yang padat melambangkan keteguhan hati (pir ni tondi) dalam memulai pekerjaan harian.',
                            'istilah_lokal' => 'Pir ni Tondi = doa agar jiwa dan raga selalu kuat serta diberkati.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $pangururan->id,
                'kategori_id' => $katIkan->id,
                'nama' => 'Rumah Makan & Lapau Naniura Raja Nainggolan',
                'foto_toko' => 'images/toko/toko-2-naniura-nainggolan.jpg',
                'deskripsi' => 'Rumah makan pusaka di tepi perairan Pangururan yang melestarikan seni mematangkan ikan mas Danau Toba menggunakan perasan asam jungga tanpa api sesuai pakem juru masak kerajaan Batak.',
                'alamat' => 'Jl. Putri Lopian No. 22, Pesisir Pangururan, Kab. Samosir',
                'latitude' => 2.6085000,
                'longitude' => 98.6942000,
                'harga_min' => 45000,
                'harga_max' => 95000,
                'jam_buka' => '09:30:00',
                'jam_tutup' => '20:30:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal_friendly',
                'menus' => [
                    [
                        'nama_menu' => 'Dekke Naniura Ikan Mas Asam Jungga',
                        'path_foto' => 'images/menu/menu-4-dekke-naniura.jpg',
                        'harga' => 85000,
                        'deskripsi' => 'Fillet ikan mas segar Danau Toba dimarinasi air jeruk jungga selama 3 jam lalu dilumuri bumbu kuning kemiri sangrai, rias, dan andaliman.',
                        'cerita' => [
                            'judul' => 'Dekke Naniura Ikan Mas Asam Jungga: Sashimi Pusaka Para Raja Batak',
                            'asal_usul' => 'Dahulu Naniura adalah hidangan eksklusif yang hanya boleh diracik oleh juru masak khusus untuk disajikan kepada Raja-raja Batak di Pulau Samosir.',
                            'makna_adat' => 'Simbol penghormatan tertinggi dan kemurnian niat karena ikan dimatangkan oleh sari alam (asam jungga) tanpa tersentuh bara api.',
                            'istilah_lokal' => 'Naniura = ikan yang diasami (diura) hingga dagingnya matang sempurna, kenyal, dan bebas bau amis.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Ikan Mas Tombur Andaliman Pangururan',
                        'path_foto' => 'images/menu/menu-5-ikan-mas-tombur.jpg',
                        'harga' => 65000,
                        'deskripsi' => 'Ikan mas bakar arang tempurung yang disiram bumbu tombur kental dari kemiri bakar, cabai rawit, rias, dan andaliman tumbuk.',
                        'cerita' => [
                            'judul' => 'Ikan Mas Tombur Andaliman Pangururan: Sajian Pesisir Penyambut Tamu Jauh',
                            'asal_usul' => 'Tradisi nelayan Samosir yang membakar tangkapan ikan danau langsung di tepi pantai lalu melumurinya dengan sambal kemiri hangat.',
                            'makna_adat' => 'Menjadi hidangan pengikat keakraban ketika menyambut kerabat yang baru menyeberangi Danau Toba.',
                            'istilah_lokal' => 'Tombur = melumuri atau menyiram ikan bakar dengan sambal rempah kental yang sudah disangrai.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Sup Ikan Toba Asam Siala (Naniarsik Kuah)',
                        'path_foto' => 'images/menu/menu-6-sup-ikan-asam-siala.jpg',
                        'harga' => 50000,
                        'deskripsi' => 'Sup bening kekuningan ikan mas dengan potongan buah asam siala (patikala) segar dan daun bawang Batak.',
                        'cerita' => [
                            'judul' => 'Sup Ikan Toba Asam Siala: Kesegaran Kaldera Penguat Stamina',
                            'asal_usul' => 'Racikan rumahan keluarga pesisir Samosir yang memanfaatkan buah patikala segar untuk menetralkan lemak ikan air tawar.',
                            'makna_adat' => 'Biasa disajikan bagi orang tua atau ibu yang baru melahirkan untuk memulihkan tenaga dan menghangatkan tubuh.',
                            'istilah_lokal' => 'Siala / Patikala = buah dari tanaman kecombrang yang berasa asam segar aromatik.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $balige->id,
                'kategori_id' => $katIkan->id,
                'nama' => 'RM Arsik Ikan Mas Pusaka Boru Tobing',
                'foto_toko' => 'images/toko/toko-3-arsik-boru-tobing.jpg',
                'deskripsi' => 'Rumah makan keluarga di Balige yang terkenal dengan sajian Dekke Na Niarsik bersisik utuh yang dimasak perlahan selama 4 jam dengan alas batang rias dan kacang panjang lokal.',
                'alamat' => 'Jl. Sisingamangaraja No. 88, Soposurung, Balige, Kab. Toba',
                'latitude' => 2.3289000,
                'longitude' => 99.0582000,
                'harga_min' => 35000,
                'harga_max' => 90000,
                'jam_buka' => '08:00:00',
                'jam_tutup' => '21:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal_friendly',
                'menus' => [
                    [
                        'nama_menu' => 'Dekke Na Niarsik Ikan Mas Adat Utuh',
                        'path_foto' => 'images/menu/menu-7-dekke-na-niarsik.jpg',
                        'harga' => 75000,
                        'deskripsi' => 'Ikan mas utuh bersisik dimasak kering bersama bumbu kuning andaliman, bunga kecombrang, asam gelugur, dan lokio (bawang Batak).',
                        'cerita' => [
                            'judul' => 'Dekke Na Niarsik Ikan Mas Adat Utuh: Dekke Sitiotio Pembawa Berkat Kehidupan',
                            'asal_usul' => 'Merupakan kuliner paling sakral dalam kebudayaan Batak Toba yang wajib hadir dalam setiap siklus kehidupan: kelahiran, pernikahan, hingga penghormatan orang tua.',
                            'makna_adat' => 'Disebut sebagai Dekke Simudur-udur; ikan disajikan utuh dari kepala hingga ekor menghadap ke depan sebagai doa agar kehidupan keluarga berjalan searah menuju kemakmuran.',
                            'istilah_lokal' => 'Na Niarsik = proses memasak ikan dengan bumbu rempah hingga air kuahnya menyusut kering (marsik) dan meresap ke tulang.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Sayur Daun Ubi Tumbuk Rimbang Santan',
                        'path_foto' => 'images/menu/menu-8-daun-ubi-tumbuk.jpg',
                        'harga' => 20000,
                        'deskripsi' => 'Daun singkong muda ditumbuk kasar di lesung batu bersama buah rimbang (cepokak), bunga kincung, dan santan gurih.',
                        'cerita' => [
                            'judul' => 'Sayur Daun Ubi Tumbuk Rimbang: Kearifan Kebun Pekarangan Rumah Batak',
                            'asal_usul' => 'Hampir setiap keluarga di Toba menanam singkong dan pohon rimbang di halaman belakang sebagai sumber pangan mandiri.',
                            'makna_adat' => 'Melambangkan kesederhanaan dan rasa syukur atas kesuburan tanah vulkanik Kaldera Toba.',
                            'istilah_lokal' => 'Bulung Gadong = daun ubi/singkong; Rimbang = buah cepokak hijau kecil yang dipercaya menjaga kesehatan mata.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $laguboti->id,
                'kategori_id' => $katDaging->id,
                'nama' => 'Rumah Makan Lomok-Lomok & Panggang Situmorang',
                'foto_toko' => 'images/toko/toko-4-lomok-panggang-situmorang.jpg',
                'deskripsi' => 'Destinasi kuliner daging tradisional di tepi jalan lintas Sumatera Laguboti yang menghidangkan panggang garing beraroma arang kemiri dan sambal rias gota.',
                'alamat' => 'Jl. Lintas Sumatera Km 7, Pasar Laguboti, Kab. Toba',
                'latitude' => 2.3521000,
                'longitude' => 99.1254000,
                'harga_min' => 30000,
                'harga_max' => 60000,
                'jam_buka' => '10:00:00',
                'jam_tutup' => '20:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'non_halal',
                'menus' => [
                    [
                        'nama_menu' => 'Saksang & Lomok-Lomok Rempah Andaliman',
                        'path_foto' => 'images/menu/menu-9-saksang-lomok-andaliman.jpg',
                        'harga' => 40000,
                        'deskripsi' => 'Potongan daging cincang dimasak dengan kelapa gongseng (sangrai) tumbuk, serai, daun jeruk purut, ketumbar, dan andaliman segar.',
                        'cerita' => [
                            'judul' => 'Saksang & Lomok-Lomok Rempah Andaliman: Sajian Utama Pesta Adat Bolon',
                            'asal_usul' => 'Sejak zaman leluhur, hidangan ini diracik secara gotong royong oleh kaum pria (parhobas) saat berlangsungnya pesta adat pernikahan atau syukuran kampung.',
                            'makna_adat' => 'Menjadi wujud sukacita dan pembagian berkat (jambar) yang adil kepada seluruh unsur Dalihan Na Tolu (Hula-hula, Dongan Tubu, dan Boru).',
                            'istilah_lokal' => 'Parhobas = juru masak dan pelayan adat yang menyiapkan hidangan besar dengan penuh ketulusan.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Panggang Karo-Toba Sambal Rias Andaliman',
                        'path_foto' => 'images/menu/menu-10-panggang-sambal-rias.jpg',
                        'harga' => 45000,
                        'deskripsi' => 'Daging panggang tiga lapis yang dipanggang di atas bara arang hingga kulitnya renyah, disajikan dengan kuah sop bening.',
                        'cerita' => [
                            'judul' => 'Panggang Sambal Rias Andaliman: Perpaduan Teknik Asap & Kesegaran Rempah',
                            'asal_usul' => 'Berkembang di sepanjang jalur niaga dataran tinggi Toba untuk melayani para pelintas jalan lintas Sumatera sejak dekade 1980-an.',
                            'makna_adat' => 'Menunjukkan keramahan pemilik lapau dalam menjamu musafir agar kembali bertenaga melanjutkan perjalanan.',
                            'istilah_lokal' => 'Sambal Rias = sambal ulek segar dari batang kecombrang rebus, bawang merah bakar, dan andaliman.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $porsea->id,
                'kategori_id' => $katKudapan->id,
                'nama' => 'Toko Kue Adat Lapet & Ombus-Ombus Inang Boru Sitorus',
                'foto_toko' => 'images/toko/toko-5-kue-adat-boru-sitorus.jpg',
                'deskripsi' => 'Pusat kudapan tradisional Batak di Porsea yang selalu mengepulkan uap kukusan daun pisang hangat setiap pagi dan sore hari.',
                'alamat' => 'Jl. Patuan Nagari No. 31, Simpang Pasar Porsea, Kab. Toba',
                'latitude' => 2.4412000,
                'longitude' => 99.1538000,
                'harga_min' => 10000,
                'harga_max' => 35000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '19:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal',
                'menus' => [
                    [
                        'nama_menu' => 'Lapet Bulung Pisang Gula Aren (Isi 5)',
                        'path_foto' => 'images/menu/menu-11-lapet-bulung-pisang.jpg',
                        'harga' => 15000,
                        'deskripsi' => 'Kue tepung beras tumbuk bercampur parutan kelapa muda dengan inti gula aren cair, dibungkus daun pisang berbentuk limas piramida.',
                        'cerita' => [
                            'judul' => 'Lapet Bulung Pisang: Limas Manis Pengantar Doa Restu Keluarga',
                            'asal_usul' => 'Berasal dari tradisi mengolah hasil panen padi pertama di lembah Porsea dan Uluan yang ditumbuk menggunakan lesung kayu.',
                            'makna_adat' => 'Bentuk kerucut limas yang mengerucut ke satu titik di atas melambangkan bersatunya doa keluarga menuju Sang Pencipta (Mulajadi Nabolon).',
                            'istilah_lokal' => 'Paulak Une / Manaruhon = tradisi membawa keranjang berisi Lapet saat mengunjungi orang tua atau mertua.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Pohul-Pohul Tepung Beras Kepal Adat',
                        'path_foto' => 'images/menu/menu-12-pohul-pohul-adat.jpg',
                        'harga' => 20000,
                        'deskripsi' => 'Adonan tepung beras mentah/kukus, kelapa parut, dan gula merah yang dikepal langsung dengan lima jari tangan hingga menyisakan lekukan jari.',
                        'cerita' => [
                            'judul' => 'Pohul-Pohul Kepal Lima Jari: Simbol Kemufakatan Dalihan Na Tolu',
                            'asal_usul' => 'Merupakan bentuk tertua dari kue adat Batak sebelum dikenalnya teknik membungkus dengan daun pisang.',
                            'makna_adat' => 'Jejak kelima jari tangan yang mengepal kuat pada permukaan kue melambangkan eratnya kesepakatan dan jabat tangan antar dua keluarga dalam musyawarah adat (marhata sinamot).',
                            'istilah_lokal' => 'Pohul = menggenggam atau mengepal erat dengan telapak tangan.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Sasagun Kelapa Gongseng Gula Merah',
                        'path_foto' => 'images/menu/menu-13-sasagun-kelapa.jpg',
                        'harga' => 25000,
                        'deskripsi' => 'Tepung beras yang disangrai kering bersama kelapa parut hingga berwarna cokelat keemasan, dinikmati bersama taburan gula aren.',
                        'cerita' => [
                            'judul' => 'Sasagun Kelapa Gongseng: Bekal Perjalanan Anak Rantau dari Huta',
                            'asal_usul' => 'Kudapan awet tahan lama yang selalu disiapkan oleh para ibu di kampung halaman untuk dibawa anak-anak mereka yang hendak merantau menuntut ilmu.',
                            'makna_adat' => 'Melambangkan kasih sayang orang tua yang tidak pernah basi dan selalu mengingatkan perantau untuk pulang ke kampung halaman.',
                            'istilah_lokal' => 'Sasagun = panganan sangrai kering dari beras tumbuk dan kelapa.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $siborong->id,
                'kategori_id' => $katKudapan->id,
                'nama' => 'Kedai Ombus-Ombus No. 1 & Kopi Panas Pak L. Simatupang',
                'foto_toko' => 'images/toko/toko-6-ombus-ombus-simatupang.jpg',
                'deskripsi' => 'Toko legendaris di terminal Siborongborong yang telah berdiri sejak tahun 1970-an, menghidangkan Ombus-ombus panas langsung dari dandang kukusan bersama kopi tubruk.',
                'alamat' => 'Jl. Siliwangi No. 10, Pasar Siborongborong, Kab. Tapanuli Utara',
                'latitude' => 2.2156000,
                'longitude' => 98.9721000,
                'harga_min' => 12000,
                'harga_max' => 30000,
                'jam_buka' => '06:00:00',
                'jam_tutup' => '21:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal',
                'menus' => [
                    [
                        'nama_menu' => 'Ombus-Ombus Panas Gula Merah (Seporsi 5 Buah)',
                        'path_foto' => 'images/menu/menu-14-ombus-ombus-panas.jpg',
                        'harga' => 15000,
                        'deskripsi' => 'Kue tepung beras hangat bertekstur lembut dengan lelehan gula aren di bagian tengah, disajikan mengepul dari kukusan.',
                        'cerita' => [
                            'judul' => 'Ombus-Ombus Panas Siborongborong: Kue Hangat yang Harus Ditiup Sebelum Disantap',
                            'asal_usul' => 'Diciptakan oleh almarhum Bapak L. Simatupang di Siborongborong pada dekade 1960-an untuk menghangatkan penumpang bus malam di tengah udara dingin dataran tinggi.',
                            'makna_adat' => 'Mengajarkan kesabaran dan kenikmatan berbagi kehangatan di tengah dinginnya kabut pegunungan Tapanuli Utara.',
                            'istilah_lokal' => 'Ombus-ombus = tiup-tiup (mengembuskan napas perlahan karena kue selalu disajikan dalam keadaan sangat panas).',
                        ],
                    ],
                    [
                        'nama_menu' => 'Kopi Tubruk Arabika Siborongborong',
                        'path_foto' => 'images/menu/menu-15-kopi-tubruk-siborongborong.jpg',
                        'harga' => 12000,
                        'deskripsi' => 'Seduhan kopi hitam murni gilingan kasar dari biji arabika dataran tinggi 1.300 mdpl dengan aroma cokelat dan rempah.',
                        'cerita' => [
                            'judul' => 'Kopi Tubruk Siborongborong: Sahabat Setia Sepiring Ombus-Ombus',
                            'asal_usul' => 'Tradisi minum kopi pagi di kedai kayu Siborongborong sebelum masyarakat berangkat ke ladang atau pasar.',
                            'makna_adat' => 'Pahitnya kopi dan manisnya gula aren pada Ombus-ombus melambangkan keseimbangan suka dan duka dalam kehidupan.',
                            'istilah_lokal' => 'Tes / Kopi = istilah akrab warga lokal saat mengajak sahabat bercengkerama di lapo.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $lintong->id,
                'kategori_id' => $katKopi->id,
                'nama' => 'Roastery & Kedai Kopi Arabika Lintong Nihuta Hutasoit',
                'foto_toko' => 'images/toko/toko-7-roastery-kopi-lintong.jpg',
                'deskripsi' => 'Kedai kopi kebun dan rumah sangrai di dataran tinggi Humbang Hasundutan yang menyajikan kopi Single Origin Lintong kelas dunia langsung dengan pemandangan perbukitan Toba.',
                'alamat' => 'Jl. Dolok Sanggul - Siborongborong Km 9, Lintong Nihuta, Kab. Humbang Hasundutan',
                'latitude' => 2.2684000,
                'longitude' => 98.8645000,
                'harga_min' => 15000,
                'harga_max' => 45000,
                'jam_buka' => '08:00:00',
                'jam_tutup' => '21:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal',
                'menus' => [
                    [
                        'nama_menu' => 'V60 Manual Brew Arabika Lintong Blue Batak',
                        'path_foto' => 'images/menu/menu-16-kopi-arabika-lintong.jpg',
                        'harga' => 25000,
                        'deskripsi' => 'Kopi seduh manual dari biji Arabika varietas Sigararutang proses giling basah (wet-hulled) dengan cita rasa herbal, spicy, dan keasaman bersih.',
                        'cerita' => [
                            'judul' => 'Arabika Lintong Varietas Sigararutang: Emas Hijau Penopang Ekonomi Keluarga Toba',
                            'asal_usul' => 'Ditanam di tanah vulkanik bekas letusan supervolcano Toba pada ketinggian 1.400 mdpl sejak abad ke-19.',
                            'makna_adat' => 'Varietas kopi ini dinamai "Sigararutang" (Si Pembayar Utang) karena panennya yang melimpah dan cepat berbuah mampu membiayai sekolah anak-anak dan melunasi kebutuhan adat keluarga.',
                            'istilah_lokal' => 'Sigararutang = pohon kopi penyelamat ekonomi keluarga petani dataran tinggi Toba.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Teh Daun Kopi Tradisional (Kawa Daun Toba) & Pisang Goreng',
                        'path_foto' => 'images/menu/menu-17-teh-daun-kopi.jpg',
                        'harga' => 20000,
                        'deskripsi' => 'Seduhan pucuk daun kopi pilihan yang dikeringkan di atas perapian kayu, disajikan hangat dengan gula aren dan pisang kepok goreng.',
                        'cerita' => [
                            'judul' => 'Teh Daun Kopi & Pisang Kepok: Kearifan Tanpa Limbah Petani Humbang',
                            'asal_usul' => 'Ketika biji kopi dijual ke saudagar di pelabuhan, para petani zaman dahulu memanfaatkan pucuk daun kopi pangkas untuk diseduh menjadi minuman hangat keluarga.',
                            'makna_adat' => 'Menggambarkan ketangguhan dan kecerdikan masyarakat pegunungan dalam menghargai setiap bagian dari tanaman kehidupan.',
                            'istilah_lokal' => 'Bulung Kopi = pucuk daun kopi sangrai yang kaya antioksidan.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $tarutung->id,
                'kategori_id' => $katKudapan->id,
                'nama' => 'Toko Pusat Oleh-Oleh Kacang Sihobuk Ny. Silitonga',
                'foto_toko' => 'images/toko/toko-8-kacang-sihobuk-silitonga.jpg',
                'deskripsi' => 'Toko pusat kerajinan kuliner Kacang Sihobuk asli di lembah Silindung Tarutung yang menyangrai kacang tanah pilihan menggunakan pasir hitam gunung di atas kuali tanah liat.',
                'alamat' => 'Desa Sihobuk, Jl. Tarutung - Sibolga No. 19, Tarutung, Kab. Tapanuli Utara',
                'latitude' => 2.0235000,
                'longitude' => 98.9612000,
                'harga_min' => 20000,
                'harga_max' => 65000,
                'jam_buka' => '07:00:00',
                'jam_tutup' => '21:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal',
                'menus' => [
                    [
                        'nama_menu' => 'Kacang Sihobuk Sangrai Pasir Gunung (Kaleng Besar)',
                        'path_foto' => 'images/menu/menu-18-kacang-sihobuk.jpg',
                        'harga' => 45000,
                        'deskripsi' => 'Kacang tanah kulit ari yang direndam bumbu manis-gurih rahasia, dijemur matahari, lalu digongseng dengan pasir vulkanik panas hingga renyah merata.',
                        'cerita' => [
                            'judul' => 'Kacang Sihobuk Sangrai Pasir: Buah Tangan Kebanggaan Lembah Silindung',
                            'asal_usul' => 'Bermula pada tahun 1950-an di Desa Sihobuk, Tarutung, ketika para ibu menemukan teknik menyangrai kacang tanpa minyak menggunakan pasir sungai bersih yang menghantarkan panas merata.',
                            'makna_adat' => 'Menjadi simbol buah tangan wajib (silua) yang dibawa oleh siapa pun yang melintasi Tapanuli Utara sebagai tanda ingatan kepada sanak saudara di kota.',
                            'istilah_lokal' => 'Marhobuk = bunyi gemeretak kacang saat disangrai di dalam kuali berisi pasir panas.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Bandrek Jahe Merah Andaliman Tarutung',
                        'path_foto' => 'images/menu/menu-19-bandrek-andaliman.jpg',
                        'harga' => 18000,
                        'deskripsi' => 'Minuman rempah hangat dari jahe merah tumbuk, kayu manis, cengkeh, gula aren, dan sedikit sentuhan bulir andaliman.',
                        'cerita' => [
                            'judul' => 'Bandrek Jahe Merah Andaliman: Penolak Angin Malam Lembah Tarutung',
                            'asal_usul' => 'Diracik untuk menemani warga dan peziarah wisata rohani Salib Kasih Tarutung di malam hari yang berhawa sejuk.',
                            'makna_adat' => 'Kehangatan rempahnya mempererat percakapan malam antar tetua adat saat berdiskusi di beranda rumah.',
                            'istilah_lokal' => 'Las ni Daging = penghangat tubuh alami dari perpaduan jahe dan merica Batak.',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $parapat->id,
                'kategori_id' => $katIkan->id,
                'nama' => 'Resto Apung Ikan Bakar & Sambal Tuktuk Pantai Bebas Parapat',
                'foto_toko' => 'images/toko/toko-9-resto-apung-parapat.jpg',
                'deskripsi' => 'Rumah makan tepi danau di kawasan Pantai Bebas Parapat dengan pemandangan langsung ke Pulau Samosir, menyajikan olahan ikan nila dan pora-pora segar hasil tangkapan nelayan pagi.',
                'alamat' => 'Jl. Sisingamangaraja No. 105, Kawasan Pantai Bebas Parapat, Kab. Simalungun',
                'latitude' => 2.6632000,
                'longitude' => 98.9341000,
                'harga_min' => 25000,
                'harga_max' => 80000,
                'jam_buka' => '09:00:00',
                'jam_tutup' => '22:00:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal',
                'menus' => [
                    [
                        'nama_menu' => 'Ikan Pora-Pora Goreng Tepung Renyah Sambal Andaliman',
                        'path_foto' => 'images/menu/menu-20-ikan-pora-pora.jpg',
                        'harga' => 35000,
                        'deskripsi' => 'Ikan kecil endemik perairan jernih Danau Toba yang digoreng garing utuh lalu disajikan bersama cocolan sambal andaliman jeruk nipis.',
                        'cerita' => [
                            'judul' => 'Ikan Pora-Pora Danau Toba: Anugerah Perairan Dalam bagi Nelayan Parapat',
                            'asal_usul' => 'Pora-pora adalah ikan air tawar berukuran mungil yang hidup berkelompok di perairan dingin Danau Toba dan menjadi lauk harian masyarakat pesisir Parapat.',
                            'makna_adat' => 'Mengajarkan bahwa berkat yang tampak kecil namun berkumpul banyak akan memberi penghidupan yang melimpah bagi seisi kampung.',
                            'istilah_lokal' => 'Ihan Pora-pora = ikan mungil danau yang dapat disantap utuh dari kepala hingga ekor sebagai sumber kalsium alami.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Ikan Nila Bakar Bambu Sambal Tuktuk Aso-Aso',
                        'path_foto' => 'images/menu/menu-21-ikan-nila-sambal-tuktuk.jpg',
                        'harga' => 60000,
                        'deskripsi' => 'Ikan nila keramba air dalam dibakar dengan olesan bumbu kunyit kemiri, disajikan dengan Sambal Tuktuk khas dari ikan aso-aso kering.',
                        'cerita' => [
                            'judul' => 'Sambal Tuktuk Ikan Aso-Aso: Seni Mengawetkan Rasa di Tepian Kaldera',
                            'asal_usul' => 'Masyarakat Batak zaman dahulu mengeringkan ikan kecil (aso-aso) di bawah terik matahari lalu menumbuknya bersama andaliman dan bawang bakar agar tahan berminggu-minggu.',
                            'makna_adat' => 'Simbol ketekunan dan persiapan matang menghadapi musim angin kencang ketika nelayan tidak dapat turun ke danau.',
                            'istilah_lokal' => 'Tuktuk = menumbuk halus seluruh bahan sambal dan ikan kering di atas batu gilingan (batu lilis).',
                        ],
                    ],
                ],
            ],

            [
                'wilayah_id' => $simanindo->id,
                'kategori_id' => $katSambal->id,
                'nama' => 'Dapur Warisan Inang Tuktuk Siadong & Rumah Sambal Andaliman',
                'foto_toko' => 'images/toko/toko-10-dapur-inang-tuktuk.jpg',
                'deskripsi' => 'Toko kuliner dan galeri rempah di semenanjung wisata Tuktuk Siadong, Samosir, tempat wisatawan mencicipi aneka olahan sambal Batak serta hidangan dali ni horbo (keju susu kerbau tradisional).',
                'alamat' => 'Jl. Lingkar Tuktuk Siadong No. 45, Kec. Simanindo, Pulau Samosir',
                'latitude' => 2.6718000,
                'longitude' => 98.8574000,
                'harga_min' => 25000,
                'harga_max' => 75000,
                'jam_buka' => '08:30:00',
                'jam_tutup' => '21:30:00',
                'is_otentik_batak' => true,
                'status_halal' => 'halal_friendly',
                'menus' => [
                    [
                        'nama_menu' => 'Dali Ni Horbo (Tahu Susu Kerbau Masak Arsik)',
                        'path_foto' => 'images/menu/menu-22-dali-ni-horbo.jpg',
                        'harga' => 65000,
                        'deskripsi' => 'Susu kerbau segar Samosir yang dipadatkan secara alami menggunakan sari buah pepaya dan air nanas tanpa bahan kimia, dimasak dengan kuah kuning arsik.',
                        'cerita' => [
                            'judul' => 'Dali Ni Horbo: Keju Tradisional Susu Kerbau Warisan Leluhur Samosir',
                            'asal_usul' => 'Sudah dikenal oleh masyarakat Batak sejak ratusan tahun silam ketika kerbau menjadi ternak paling berharga di padang rumput Samosir. Susu kerbau diperah pagi hari dan dikentalkan di dalam periuk tanah.',
                            'makna_adat' => 'Kerbau (horbo) adalah lambang kemakmuran tertinggi dalam adat Batak; menyajikan Dali Ni Horbo berarti memuliakan tamu dengan sajian paling bernilai gizi tinggi.',
                            'istilah_lokal' => 'Bagot ni Horbo = air susu induk kerbau yang diolah menjadi dadih lembut gurih.',
                        ],
                    ],
                    [
                        'nama_menu' => 'Paket Tiga Rasa Sambal Pusaka (Tuktuk, Rias, & Andaliman Hijau)',
                        'path_foto' => 'images/menu/menu-23-trio-sambal-pusaka.jpg',
                        'harga' => 30000,
                        'deskripsi' => 'Tiga jenis sambal khas Batak yang diulek segar di cobek batu, disajikan bersama nasi hangat, ikan goreng, dan lalapan terong rebus.',
                        'cerita' => [
                            'judul' => 'Trio Sambal Pusaka Toba: Identitas Rasa Merica Batak (Zanthoxylum acanthopodium)',
                            'asal_usul' => 'Tanaman andaliman hanya tumbuh liar secara optimal di tanah vulkanik sekeliling Danau Toba pada ketinggian 1.000-1.500 mdpl, menjadikannya rempah endemik yang tak tergantikan.',
                            'makna_adat' => 'Sensasi getir dan hangat andaliman di lidah melambangkan semangat hidup masyarakat Batak yang tegas, hangat, dan penuh kejujuran.',
                            'istilah_lokal' => 'Sihala & Andaliman = dua rempah kembar jiwa masakan Batak yang melahirkan harmoni asam wangi dan pedas bergetar.',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($stores as $storeData) {
            $menus = $storeData['menus'];
            $fotoToko = $storeData['foto_toko'];
            unset($storeData['menus'], $storeData['foto_toko']);

            $dest = Destinasi::updateOrCreate(
                ['nama' => $storeData['nama']],
                array_merge($storeData, [
                    'pemilik_id'        => $umkm1->id,
                    'status_verifikasi' => 'disetujui',
                    'diverifikasi_oleh' => $admin->id,
                    'diverifikasi_pada' => now(),
                ])
            );

            $this->ensureLocalPlaceholderFile($fotoToko, $dest->nama, 'TOKO KULINER TOBA', '#8B1E2D');

            FotoDestinasi::updateOrCreate(
                ['destinasi_id' => $dest->id, 'is_utama' => true],
                ['path_foto' => $fotoToko]
            );

            foreach ($menus as $m) {
                $this->ensureLocalPlaceholderFile($m['path_foto'], $m['nama_menu'], $dest->nama, '#5C2D16');

                $menuModel = MenuDestinasi::updateOrCreate(
                    ['destinasi_id' => $dest->id, 'nama_menu' => $m['nama_menu']],
                    [
                        'harga'           => $m['harga'],
                        'deskripsi'       => $m['deskripsi'],
                        'path_foto'       => $m['path_foto'],
                        'has_auto_cerita' => true,
                    ]
                );

                $richStory = KulinerStoryCatalog::findStoryForMenu($m['nama_menu'], $m['cerita']['judul'] ?? null);
                $ceritaData = $richStory ?? ($m['cerita'] ?? null);

                if (!empty($ceritaData)) {
                    CeritaBudaya::updateOrCreate(
                        ['destinasi_id' => $dest->id, 'judul' => $ceritaData['judul']],
                        [
                            'menu_destinasi_id' => $menuModel->id,
                            'asal_usul'         => $ceritaData['asal_usul'],
                            'waktu_sajian'      => $ceritaData['waktu_sajian'] ?? null,
                            'profil_rasa'       => $ceritaData['profil_rasa'] ?? null,
                            'makna_adat'        => $ceritaData['makna_adat'],
                            'istilah_lokal'     => $ceritaData['istilah_lokal'] ?? null,
                        ]
                    );
                }
            }

            Ulasan::updateOrCreate(
                ['destinasi_id' => $dest->id, 'user_id' => $lokal->id],
                [
                    'tipe_penilai'       => 'lokal',
                    'rating_umum'        => 5,
                    'rating_rasa'        => 5,
                    'rating_harga'       => 5,
                    'rating_keotentikan' => 5,
                    'komentar'           => "Rasa masakan di {$dest->nama} sangat otentik! Takaran andaliman dan rempah adatnya benar-benar terjaga seperti racikan leluhur di huta.",
                    'status_moderasi'    => 'tampil',
                ]
            );

            Ulasan::updateOrCreate(
                ['destinasi_id' => $dest->id, 'user_id' => $wisatawan->id],
                [
                    'tipe_penilai'       => 'wisatawan',
                    'rating_umum'        => 5,
                    'rating_rasa'        => 5,
                    'rating_harga'       => 4,
                    'rating_keotentikan' => 5,
                    'komentar'           => "Toko {$dest->nama} tempatnya nyaman, pelayanannya ramah, dan cerita budaya di setiap menunya membuat pengalaman kuliner di Danau Toba makin berkesan!",
                    'status_moderasi'    => 'tampil',
                ]
            );
        }

        $wisataAlams = [
            [
                'wilayah_id' => $pangururan->id,
                'nama'       => 'Bukit Holbung Samosir',
                'deskripsi'  => 'Gugusan bukit padang ilalang hijau dengan panorama 360 derajat Kaldera Danau Toba.',
                'latitude'   => 2.5364000,
                'longitude'  => 98.7189000,
            ],
            [
                'wilayah_id' => $balige->id,
                'nama'       => 'Pantai Lumban Bulbul Balige',
                'deskripsi'  => 'Pantai pasir putih air tawar di tepian Danau Toba dengan pemandangan perbukitan Toba.',
                'latitude'   => 2.3458000,
                'longitude'  => 99.0691000,
            ],
            [
                'wilayah_id' => $simanindo->id,
                'nama'       => 'Desa Adat Batu Kursi Raja Siallagan (Ambarita)',
                'deskripsi'  => 'Situs megalitikum kursi batu persidangan raja Batak kuno di tepi semenanjung Tuktuk Samosir.',
                'latitude'   => 2.6815000,
                'longitude'  => 98.8362000,
            ],
            [
                'wilayah_id' => $parapat->id,
                'nama'       => 'Batu Gantung & Dermaga Wisata Parapat',
                'deskripsi'  => 'Tebing batu legendaris di perairan Parapat yang menjadi ikon cerita rakyat Danau Toba.',
                'latitude'   => 2.6512000,
                'longitude'  => 98.9284000,
            ],
            [
                'wilayah_id' => $tarutung->id,
                'nama'       => 'Bukit Wisata Rohani Salib Kasih Tarutung',
                'deskripsi'  => 'Monumen di puncak Bukit Siatas Barita yang menghadap seluruh lembah Silindung Tarutung.',
                'latitude'   => 2.0418000,
                'longitude'  => 98.9795000,
            ],
            [
                'wilayah_id' => $lintong->id,
                'nama'       => 'Geosite Sipinsur Humbang Hasundutan',
                'deskripsi'  => 'Taman hutan pinus di tepi tebing kaldera dengan pemandangan Pulau Sibandang dari ketinggian.',
                'latitude'   => 2.3145000,
                'longitude'  => 98.9382000,
            ],
            [
                'wilayah_id' => $merek->id,
                'nama'       => 'Air Terjun Sipiso-piso & Panorama Tongging',
                'deskripsi'  => 'Air terjun setinggi 120 meter di bibir utara Kaldera Danau Toba yang menghadap teluk Tongging.',
                'latitude'   => 2.9158000,
                'longitude'  => 98.5194000,
            ],
            [
                'wilayah_id' => $silahisabungan->id,
                'nama'       => 'Tepian Tao Silalahi & Tugu Silahisabungan',
                'deskripsi'  => 'Kawasan pesisir barat laut Danau Toba berair jernih dengan situs sejarah marga Silahisabungan.',
                'latitude'   => 2.8114000,
                'longitude'  => 98.5318000,
            ],
        ];

        foreach ($wisataAlams as $wa) {
            WisataAlam::updateOrCreate(['nama' => $wa['nama']], $wa);
        }

        $this->seedSampleItineraries();
    }

    public function seedSampleItineraries(): void
    {
        $wisatawan = User::where('email', 'wisatawan@tobakuliner.id')->first() ?? User::first();
        $lokal     = User::where('email', 'lokal@tobakuliner.id')->first() ?? $wisatawan;

        if (!$wisatawan) {
            return;
        }

        $dMieGomak    = Destinasi::where('nama', 'like', '%Mie Gomak%')->first();
        $dNaniura     = Destinasi::where('nama', 'like', '%Naniura%')->first();
        $dArsik       = Destinasi::where('nama', 'like', '%Arsik Ikan Mas%')->first();
        $dLomok       = Destinasi::where('nama', 'like', '%Lomok-Lomok%')->first();
        $dLapet       = Destinasi::where('nama', 'like', '%Lapet%')->first();
        $dOmbus       = Destinasi::where('nama', 'like', '%Ombus-Ombus No. 1%')->first();
        $dKopiLintong = Destinasi::where('nama', 'like', '%Kopi Arabika Lintong%')->first();
        $dSihobuk     = Destinasi::where('nama', 'like', '%Kacang Sihobuk%')->first();
        $dParapat     = Destinasi::where('nama', 'like', '%Resto Apung%')->first();
        $dTuktuk      = Destinasi::where('nama', 'like', '%Dapur Warisan Inang Tuktuk%')->first();

        $wHolbung     = WisataAlam::where('nama', 'like', '%Bukit Holbung%')->first();
        $wBulbul      = WisataAlam::where('nama', 'like', '%Lumban Bulbul%')->first();
        $wSiallagan   = WisataAlam::where('nama', 'like', '%Siallagan%')->first();
        $wBatuGantung = WisataAlam::where('nama', 'like', '%Batu Gantung%')->first();
        $wSalibKasih  = WisataAlam::where('nama', 'like', '%Salib Kasih%')->first();
        $wSipinsur    = WisataAlam::where('nama', 'like', '%Sipinsur%')->first();

        $plans = [
            [
                'user_id'           => $wisatawan->id,
                'judul'             => 'Eksplorasi Rasa Pusaka Balige & Laguboti (1 Hari)',
                'tanggal_kunjungan' => now()->addDays(3)->toDateString(),
                'moda'              => 'Mobil',
                'status'            => 'aktif',
                'stops'             => [
                    ['destinasi_id' => $dMieGomak?->id, 'hari' => 1, 'waktu_tiba' => '07:30:00', 'catatan' => 'Sarapan Mie Gomak Kuah Santan Andaliman hangat di Pasar Onan Balige'],
                    ['wisata_alam_id' => $wBulbul?->id, 'hari' => 1, 'waktu_tiba' => '10:00:00', 'catatan' => 'Bersantai dan menikmati panorama pasir putih Pantai Lumban Bulbul'],
                    ['destinasi_id' => $dArsik?->id, 'hari' => 1, 'waktu_tiba' => '12:30:00', 'catatan' => 'Makan siang Dekke Na Niarsik Ikan Mas Adat Utuh & Daun Ubi Tumbuk'],
                    ['destinasi_id' => $dLomok?->id, 'hari' => 1, 'waktu_tiba' => '16:30:00', 'catatan' => 'Cicip Panggang & Sambal Rias Andaliman sebelum kembali ke penginapan'],
                ],
            ],
            [
                'user_id'           => $wisatawan->id,
                'judul'             => 'Jelajah Kuliner Raja & Panorama Pulau Samosir (2 Hari)',
                'tanggal_kunjungan' => now()->addDays(10)->toDateString(),
                'moda'              => 'Kapal Feri & Darat',
                'status'            => 'aktif',
                'stops'             => [
                    ['wisata_alam_id' => $wBatuGantung?->id, 'hari' => 1, 'waktu_tiba' => '09:00:00', 'catatan' => 'Singgah di Dermaga Parapat & menyeberang menuju Pulau Samosir'],
                    ['destinasi_id' => $dTuktuk?->id, 'hari' => 1, 'waktu_tiba' => '12:00:00', 'catatan' => 'Makan siang Dali Ni Horbo (Susu Kerbau) & Trio Sambal Pusaka di Tuktuk'],
                    ['wisata_alam_id' => $wSiallagan?->id, 'hari' => 1, 'waktu_tiba' => '15:00:00', 'catatan' => 'Tur sejarah budaya di Desa Adat Batu Kursi Raja Siallagan Ambarita'],
                    ['destinasi_id' => $dNaniura?->id, 'hari' => 2, 'waktu_tiba' => '11:30:00', 'catatan' => 'Santap siang Dekke Naniura Asam Jungga & Ikan Mas Tombur di Pangururan'],
                    ['wisata_alam_id' => $wHolbung?->id, 'hari' => 2, 'waktu_tiba' => '15:30:00', 'catatan' => 'Menikmati senja 360 derajat Kaldera Toba dari puncak Bukit Holbung'],
                ],
            ],
            [
                'user_id'           => $wisatawan->id,
                'judul'             => 'Tur Kopi Dataran Tinggi & Oleh-Oleh Tapanuli',
                'tanggal_kunjungan' => now()->addDays(17)->toDateString(),
                'moda'              => 'Mobil',
                'status'            => 'draf',
                'stops'             => [
                    ['destinasi_id' => $dOmbus?->id, 'hari' => 1, 'waktu_tiba' => '08:00:00', 'catatan' => 'Sarapan Ombus-Ombus Panas Gula Merah & Kopi Tubruk di Siborongborong'],
                    ['wisata_alam_id' => $wSipinsur?->id, 'hari' => 1, 'waktu_tiba' => '10:30:00', 'catatan' => 'Menikmati udara hutan pinus & lanskap Pulau Sibandang di Geosite Sipinsur'],
                    ['destinasi_id' => $dKopiLintong?->id, 'hari' => 1, 'waktu_tiba' => '13:30:00', 'catatan' => 'Sesi V60 Manual Brew Arabika Lintong Blue Batak & Teh Daun Kopi'],
                    ['wisata_alam_id' => $wSalibKasih?->id, 'hari' => 1, 'waktu_tiba' => '16:00:00', 'catatan' => 'Kunjungan sore ke Bukit Wisata Rohani Salib Kasih Tarutung'],
                    ['destinasi_id' => $dSihobuk?->id, 'hari' => 1, 'waktu_tiba' => '18:00:00', 'catatan' => 'Borong oleh-oleh Kacang Sihobuk Sangrai Pasir & Bandrek Jahe Andaliman'],
                ],
            ],
            [
                'user_id'           => $lokal->id,
                'judul'             => 'Rute Singgah Pesisir Parapat & Kudapan Adat Porsea',
                'tanggal_kunjungan' => now()->subDays(5)->toDateString(),
                'moda'              => 'Motor',
                'status'            => 'selesai',
                'stops'             => [
                    ['destinasi_id' => $dParapat?->id, 'hari' => 1, 'waktu_tiba' => '11:30:00', 'catatan' => 'Makan siang Ikan Pora-Pora Goreng Renyah & Nila Bakar Sambal Tuktuk'],
                    ['destinasi_id' => $dLapet?->id, 'hari' => 1, 'waktu_tiba' => '15:30:00', 'catatan' => 'Beli Lapet Bulung Pisang, Pohul-Pohul Adat, dan Sasagun hangat di Porsea'],
                ],
            ],
        ];

        foreach ($plans as $planData) {
            $stops = $planData['stops'];
            unset($planData['stops']);

            $itinerary = Itinerary::firstOrCreate(
                ['judul' => $planData['judul'], 'user_id' => $planData['user_id']],
                $planData
            );

            if ($itinerary->items()->count() === 0) {
                foreach ($stops as $idx => $stop) {
                    if (empty($stop['destinasi_id']) && empty($stop['wisata_alam_id'])) {
                        continue;
                    }
                    ItineraryItem::create([
                        'itinerary_id'   => $itinerary->id,
                        'destinasi_id'   => $stop['destinasi_id'] ?? null,
                        'wisata_alam_id' => $stop['wisata_alam_id'] ?? null,
                        'urutan'         => $idx + 1,
                        'hari'           => $stop['hari'] ?? 1,
                        'waktu_tiba'     => $stop['waktu_tiba'] ?? null,
                        'catatan'        => $stop['catatan'] ?? null,
                    ]);
                }
            }
        }
    }

    private function ensureLocalPlaceholderFile(string $relativePath, string $title, string $subtitle, string $bgColor): void
    {
        $fullPath = public_path($relativePath);
        if (file_exists($fullPath)) {
            return;
        }

        $safeTitle = htmlspecialchars(mb_strimwidth($title, 0, 38, '...'), ENT_QUOTES, 'UTF-8');
        $safeSub   = htmlspecialchars(mb_strimwidth($subtitle, 0, 52, '...'), ENT_QUOTES, 'UTF-8');
        $safeFile  = htmlspecialchars('public/' . $relativePath, ENT_QUOTES, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <rect width="800" height="500" fill="{$bgColor}"/>
  <rect x="22" y="22" width="756" height="456" rx="18" fill="none" stroke="#C9A24B" stroke-width="2.5" stroke-dasharray="10,6"/>
  <text x="400" y="210" text-anchor="middle" font-family="Georgia, serif" font-size="30" fill="#FFD700" font-weight="bold">{$safeTitle}</text>
  <text x="400" y="260" text-anchor="middle" font-family="Arial, sans-serif" font-size="18" fill="#F4EFE2">{$safeSub}</text>
  <text x="400" y="325" text-anchor="middle" font-family="monospace" font-size="15" fill="#C9A24B">Nama file foto: {$safeFile}</text>
</svg>
SVG;
        @file_put_contents($fullPath, $svg);
    }
}