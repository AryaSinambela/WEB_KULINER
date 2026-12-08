<?php

namespace App\Services;

use App\Models\CeritaBudaya;
use App\Models\CeritaKomunitas;
use App\Models\Destinasi;
use App\Models\DiskusiJawaban;
use App\Models\DiskusiTanya;
use App\Models\HidanganPusaka;
use App\Models\KategoriMakanan;
use App\Models\MenuDestinasi;
use App\Models\PasarOnan;
use App\Models\User;
use App\Models\Wilayah;
use App\Support\KulinerStoryCatalog;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TobaPlatformBootstrap
{
    private static bool $booted = false;

    public static function ensureReady(): void
    {
        if (self::$booted) {
            return;
        }
        self::$booted = true;

        if (!Schema::hasTable('users') || !Schema::hasTable('destinasi')) {
            return;
        }

        self::ensureTables();
        self::seedCoreDataIfNeeded();
    }

    public static function ensureTables(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'poin_kontribusi')) {
                    $table->integer('poin_kontribusi')->default(0);
                }
            });

            DB::table('users')->where('role', 'umkm')->update([
                'role' => 'wisatawan',
                'tipe_penilai' => 'lokal',
            ]);
        }

        if (Schema::hasTable('destinasi')) {
            Schema::table('destinasi', function (Blueprint $table) {
                if (!Schema::hasColumn('destinasi', 'kabar_lapangan')) {
                    $table->string('kabar_lapangan')->nullable();
                }
                if (!Schema::hasColumn('destinasi', 'kabar_oleh')) {
                    $table->string('kabar_oleh')->nullable();
                }
                if (!Schema::hasColumn('destinasi', 'kabar_pada')) {
                    $table->timestamp('kabar_pada')->nullable();
                }
            });
        }

        if (!Schema::hasTable('hidangan_pusaka')) {
            Schema::create('hidangan_pusaka', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kategori_id')->nullable()->index();
                $table->string('nama');
                $table->string('slug')->unique();
                $table->string('subjudul')->nullable();
                $table->string('foto')->nullable();
                $table->string('status_halal', 30)->default('halal_friendly');
                $table->tinyInteger('level_andaliman')->default(2);
                $table->string('karakter_rasa', 40)->default('kuah_hangat');
                $table->string('waktu_terbaik', 30)->default('siang');
                $table->integer('kisaran_harga')->default(25000);
                $table->text('asal_usul');
                $table->text('waktu_sajian_detail')->nullable();
                $table->text('profil_rasa')->nullable();
                $table->text('makna_adat');
                $table->text('istilah_lokal')->nullable();
                $table->json('anatomi_rempah')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('hidangan_pusaka', function (Blueprint $table) {
                if (!Schema::hasColumn('hidangan_pusaka', 'waktu_sajian_detail')) {
                    $table->text('waktu_sajian_detail')->nullable();
                }
                if (!Schema::hasColumn('hidangan_pusaka', 'profil_rasa')) {
                    $table->text('profil_rasa')->nullable();
                }
            });
        }

        if (Schema::hasTable('cerita_budaya')) {
            Schema::table('cerita_budaya', function (Blueprint $table) {
                if (!Schema::hasColumn('cerita_budaya', 'menu_destinasi_id')) {
                    $table->unsignedBigInteger('menu_destinasi_id')->nullable()->index();
                }
                if (!Schema::hasColumn('cerita_budaya', 'waktu_sajian')) {
                    $table->text('waktu_sajian')->nullable();
                }
                if (!Schema::hasColumn('cerita_budaya', 'profil_rasa')) {
                    $table->text('profil_rasa')->nullable();
                }
            });
        }

        if (Schema::hasTable('menu_destinasi')) {
            Schema::table('menu_destinasi', function (Blueprint $table) {
                if (!Schema::hasColumn('menu_destinasi', 'kontributor_id')) {
                    $table->unsignedBigInteger('kontributor_id')->nullable()->index();
                }
                if (!Schema::hasColumn('menu_destinasi', 'status_halal')) {
                    $table->string('status_halal', 30)->nullable();
                }
                if (!Schema::hasColumn('menu_destinasi', 'status_kurasi')) {
                    $table->string('status_kurasi', 30)->default('disetujui');
                }
                if (!Schema::hasColumn('menu_destinasi', 'hidangan_pusaka_id')) {
                    $table->unsignedBigInteger('hidangan_pusaka_id')->nullable()->index();
                }
                if (!Schema::hasColumn('menu_destinasi', 'has_auto_cerita')) {
                    $table->boolean('has_auto_cerita')->default(false);
                }
            });
        }

        if (Schema::hasTable('itinerary')) {
            Schema::table('itinerary', function (Blueprint $table) {
                if (!Schema::hasColumn('itinerary', 'asal_nama')) {
                    $table->string('asal_nama')->nullable();
                    $table->decimal('asal_lat', 10, 7)->nullable();
                    $table->decimal('asal_lng', 10, 7)->nullable();
                }
                if (!Schema::hasColumn('itinerary', 'is_publik')) {
                    $table->boolean('is_publik')->default(true);
                }
                if (!Schema::hasColumn('itinerary', 'jumlah_orang')) {
                    $table->integer('jumlah_orang')->default(2);
                }
            });
        }

        if (!Schema::hasTable('pasar_onan')) {
            Schema::create('pasar_onan', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('wilayah_id')->nullable()->index();
                $table->string('nama_pasar');
                $table->string('hari_pekan', 20);
                $table->string('jam_aktif', 50);
                $table->string('sajian_khas');
                $table->text('catatan_lokal')->nullable();
            });
        }

        if (!Schema::hasTable('usulan_kontribusi')) {
            Schema::create('usulan_kontribusi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('jenis', 40)->index();
                $table->unsignedBigInteger('destinasi_id')->nullable()->index();
                $table->unsignedBigInteger('hidangan_pusaka_id')->nullable()->index();
                $table->string('judul');
                $table->text('ringkasan')->nullable();
                $table->json('payload')->nullable();
                $table->string('status', 30)->default('menunggu')->index();
                $table->integer('jumlah_dukungan')->default(0);
                $table->text('catatan_admin')->nullable();
                $table->unsignedBigInteger('ditinjau_oleh')->nullable();
                $table->timestamp('ditinjau_pada')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('dukungan_kontribusi')) {
            Schema::create('dukungan_kontribusi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('usulan_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->timestamp('created_at')->nullable();
                $table->unique(['usulan_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('diskusi_tanya')) {
            Schema::create('diskusi_tanya', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('destinasi_id')->nullable()->index();
                $table->string('kabupaten', 80)->nullable()->index();
                $table->string('topik', 50)->default('Rekomendasi');
                $table->string('judul');
                $table->text('isi');
                $table->boolean('is_terjawab')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('diskusi_jawaban')) {
            Schema::create('diskusi_jawaban', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tanya_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->text('isi');
                $table->integer('votes_count')->default(0);
                $table->boolean('is_terbaik')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('diskusi_vote')) {
            Schema::create('diskusi_vote', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('jawaban_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->unique(['jawaban_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('cerita_komunitas')) {
            Schema::create('cerita_komunitas', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('destinasi_id')->nullable()->index();
                $table->unsignedBigInteger('hidangan_pusaka_id')->nullable()->index();
                $table->string('judul');
                $table->text('isi');
                $table->string('tips_singkat')->nullable();
                $table->integer('suka_count')->default(0);
                $table->string('status_moderasi', 30)->default('tampil');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ulasan_balasan')) {
            Schema::create('ulasan_balasan', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ulasan_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->text('komentar');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ulasan_reaksi')) {
            Schema::create('ulasan_reaksi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ulasan_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('jenis', 30);
                $table->timestamp('created_at')->nullable();
                $table->unique(['ulasan_id', 'user_id', 'jenis']);
            });
        }

        if (!Schema::hasTable('jejak_rasa_user')) {
            Schema::create('jejak_rasa_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('hidangan_pusaka_id')->index();
                $table->string('catatan_pribadi')->nullable();
                $table->tinyInteger('rating_pribadi')->default(5);
                $table->date('tanggal_coba')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'hidangan_pusaka_id']);
            });
        }

        if (!Schema::hasTable('itinerary_komentar')) {
            Schema::create('itinerary_komentar', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('itinerary_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->text('komentar');
                $table->timestamps();
            });
        }
    }

    private static function seedCoreDataIfNeeded(): void
    {
        if (Destinasi::count() < 10) {
            app(\Database\Seeders\DatabaseSeeder::class)->run();
            DB::table('users')->where('role', 'umkm')->update([
                'role' => 'wisatawan',
                'tipe_penilai' => 'lokal',
            ]);
        }

        Wilayah::firstOrCreate(['nama_kecamatan' => 'Silahisabungan (Silalahi)', 'kabupaten' => 'Dairi']);
        Wilayah::firstOrCreate(['nama_kecamatan' => 'Merek (Tongging)', 'kabupaten' => 'Karo']);

        DB::table('users')->whereIn('email', ['lokal@tobakuliner.id', 'mitra@tobakuliner.id'])->where('poin_kontribusi', 0)->update([
            'poin_kontribusi' => 4,
        ]);

        if (HidanganPusaka::count() === 0) {
            self::seedHidanganPusaka();
        }

        self::syncEnrichedStoriesIfNeeded();

        if (PasarOnan::count() === 0) {
            self::seedPasarOnan();
        }

        if (DiskusiTanya::count() === 0) {
            self::seedKomunitas();
        }
    }

    private static function seedHidanganPusaka(): void
    {
        $katIkan = KategoriMakanan::where('nama', 'like', '%Ikan%')->first();
        $katMie = KategoriMakanan::where('nama', 'like', '%Mie%')->first();
        $katKudapan = KategoriMakanan::where('nama', 'like', '%Kudapan%')->first();
        $katKopi = KategoriMakanan::where('nama', 'like', '%Kopi%')->first();
        $katDaging = KategoriMakanan::where('nama', 'like', '%Daging%')->first();
        $katSambal = KategoriMakanan::where('nama', 'like', '%Sambal%')->first();

        $entries = [
            [
                'kategori_id' => $katIkan?->id,
                'nama' => 'Arsik Ikan Mas (Dekke Na Niarsik)',
                'subjudul' => 'Sajian pusaka ikan mas utuh yang dimasak kering meresap dalam rempah kuning dan andaliman',
                'foto' => 'images/hero/hero-arsik-toba.jpg',
                'status_halal' => 'halal',
                'level_andaliman' => 3,
                'karakter_rasa' => 'kuah_hangat',
                'waktu_terbaik' => 'siang',
                'kisaran_harga' => 45000,
                'asal_usul' => 'Berasal dari kata marsik (mengeringkan kuah perlahan di atas bara). Sejak berabad-abad, masyarakat pesisir Danau Toba mengolah ikan mas tangkapan segar dengan bumbu kunyit, kemiri, asam siala, dan andaliman hingga seluruh sari rempah meresap ke tulang.',
                'makna_adat' => 'Dalam tatanan Dalihan Na Tolu, Dekke Sitiotio (ikan mas arsik utuh dari kepala hingga ekor tanpa sisik yang terkelupas) diserahkan pihak Hula-hula kepada Boru dalam posisi berjajar sejajar menghadap penerima sebagai doa kejernihan rezeki, umur panjang, dan langkah hidup yang searah.',
                'istilah_lokal' => 'Dekke Sitiotio: ikan mas simbol kejernihan berkat; Siala / Rias: batang dan bunga kecombrang; Marsik: teknik memasak hingga air menyusut kering.',
                'anatomi_rempah' => [
                    ['nama' => 'Andaliman Hijau', 'peran' => 'Inti getar rasa khas Toba', 'rasa' => 'Getir hangat beraroma jeruk liar yang memberi sensasi kebas lembut di ujung lidah.', 'adat' => 'Penanda keaslian masakan pegunungan Kaldera Toba yang tidak dapat digantikan merica biasa.'],
                    ['nama' => 'Asam Siala (Kecombrang)', 'peran' => 'Penetral aroma air tawar & pengalas panci', 'rasa' => 'Asam bunga segar yang harum dan ringan.', 'adat' => 'Batang siala disusun di dasar belanga agar ikan tetap utuh tidak hancur saat diserahkan secara adat.'],
                    ['nama' => 'Bawang Batak (Lokio)', 'peran' => 'Pengikat gurih manis alami', 'rasa' => 'Harum renyah mirip kucai umbi kecil.', 'adat' => 'Diselipkan di dalam perut ikan bersama bumbu halus sebagai lambang kelengkapan isi rumah tangga.'],
                    ['nama' => 'Ikan Mas Utuh Bersisik', 'peran' => 'Bahan utama sajian kehormatan', 'rasa' => 'Daging manis lembut dengan sisik lunak yang menyerap bumbu kuning.', 'adat' => 'Wajib disajikan utuh tanpa dipotong saat acara adat sebagai simbol keutuhan berkat.'],
                ],
                'match_keyword' => 'Arsik',
            ],
            [
                'kategori_id' => $katIkan?->id,
                'nama' => 'Dekke Naniura',
                'subjudul' => 'Ikan mas segar yang dimatangkan secara alami menggunakan perasan jeruk purut asam jungga tanpa api',
                'foto' => 'images/kategori/kategori-1-pusaka-ikan-kuah.jpg',
                'status_halal' => 'halal',
                'level_andaliman' => 3,
                'karakter_rasa' => 'asam_segar',
                'waktu_terbaik' => 'siang',
                'kisaran_harga' => 50000,
                'asal_usul' => 'Dahulu hanya dihidangkan khusus bagi raja-raja Batak di kawasan Samosir dan pesisir Toba. Asam sitrat pekat dari jeruk jungga endemik mengubah tekstur serat ikan mentah menjadi padat dan matang sempurna tanpa proses pemanasan.',
                'makna_adat' => 'Melambangkan kemurnian hati, kejujuran, dan penghormatan tertinggi kepada tamu agung karena membutuhkan kesabaran merendam ikan selama berjam-jam sebelum dilumuri bumbu kemiri sangrai.',
                'istilah_lokal' => 'Na Niura: ikan yang diasami hingga matang; Unte Jungga: jeruk asam endemik tanah Batak berukuran besar berkulit tebal.',
                'anatomi_rempah' => [
                    ['nama' => 'Unte Jungga (Asam Jungga)', 'peran' => 'Pematang alami serat ikan', 'rasa' => 'Asam tajam segar dengan wangi kulit jeruk pekat.', 'adat' => 'Tidak boleh diganti cuka makan buatan bila ingin mempertahankan sebutan Naniura pusaka.'],
                    ['nama' => 'Kemiri & Kacang Tanah Sangrai', 'peran' => 'Lapisan saus kental keemasan', 'rasa' => 'Gurih legit yang menyeimbangkan asam jungga.', 'adat' => 'Disangrai tanpa minyak lalu ditumbuk halus hingga mengeluarkan minyak alaminya sendiri.'],
                    ['nama' => 'Andaliman & Kunyit Bakar', 'peran' => 'Pembangkit hangat dan warna kuning raja', 'rasa' => 'Pedas getir berpadu hangat rempah panggang.', 'adat' => 'Warna kuning keemasan menandakan hidangan sukacita dan kemuliaan meja adat.'],
                ],
                'match_keyword' => 'Naniura',
            ],
            [
                'kategori_id' => $katMie?->id,
                'nama' => 'Mie Gomak Kuah Andaliman',
                'subjudul' => 'Mie lidi tebal khas pasar pekan Toba dalam siraman kuah santan labu siam dan andaliman pagi hari',
                'foto' => 'images/kategori/kategori-2-mie-olahan-tepung.jpg',
                'status_halal' => 'halal',
                'level_andaliman' => 2,
                'karakter_rasa' => 'kuah_hangat',
                'waktu_terbaik' => 'pagi',
                'kisaran_harga' => 18000,
                'asal_usul' => 'Tumbuh dari budaya sarapan pagi di Pasar Onan Balige, Porsea, dan Siborongborong sejak pertengahan abad ke-20. Mie lidi kering direbus di kuali besar lalu disiram kuah santan kunyit panas untuk mengusir dinginnya angin danau.',
                'makna_adat' => 'Menjadi sajian pengikat keakraban lintas marga di hari pekan (onan), tempat petani, pedagang, dan perantau duduk sejajar di bangku kayu panjang sebelum memulai aktivitas.',
                'istilah_lokal' => 'Gomak: menggenggam atau menjumput segenggam mie ke mangkuk; Mie Lidi: mie berbentuk batang lurus tebal yang tidak mudah lembek.',
                'anatomi_rempah' => [
                    ['nama' => 'Mie Lidi Tepung Terigu', 'peran' => 'Sumber tenaga pagi hari', 'rasa' => 'Kenyal padat dan tidak menyerap kuah berlebihan.', 'adat' => 'Direbus terpisah lalu ditiriskan di keranjang bambu besar sebelum diracik per porsi.'],
                    ['nama' => 'Santan Kunyit & Labu Siam', 'peran' => 'Kuah gurih penghangat tubuh', 'rasa' => 'Gurih lembut dengan manis alami irisan labu siam.', 'adat' => 'Dimasak di atas tungku kayu agar aroma santannya tetap harum sepanjang pagi.'],
                    ['nama' => 'Ulekan Andaliman & Serai', 'peran' => 'Sentuhan segar pembuka selera', 'rasa' => 'Hangat bergetar ringan, ramah bagi penikmat pemula.', 'adat' => 'Takaran andaliman pada Mie Gomak dibuat seimbang agar nyaman disantap saat perut kosong di pagi hari.'],
                ],
                'match_keyword' => 'Mie Gomak',
            ],
            [
                'kategori_id' => $katKudapan?->id,
                'nama' => 'Ombus-Ombus & Lappet Tepung Beras',
                'subjudul' => 'Kue kukus tepung beras berinti gula aren cair dalam balutan daun pisang kerucut yang disantap selagi mengepul',
                'foto' => 'images/kategori/kategori-3-kudapan-kue-adat.jpg',
                'status_halal' => 'halal',
                'level_andaliman' => 1,
                'karakter_rasa' => 'kudapan_kopi',
                'waktu_terbaik' => 'pagi',
                'kisaran_harga' => 12000,
                'asal_usul' => 'Lahir di Siborongborong, Tapanuli Utara sekitar tahun 1940-an sebagai bekal hangat pelintas dataran tinggi. Namanya berasal dari kebiasaan meniup-niup (mangombus) kue panas yang baru diangkat dari kukusan.',
                'makna_adat' => 'Bentuk kerucut daun pisang yang mengerucut ke satu puncak melambangkan ketulusan doa yang tertuju kepada Sang Pencipta dan manisnya hati keluarga yang menyambut tamu.',
                'istilah_lokal' => 'Mangombus: mengembuskan napas untuk mendinginkan makanan panas; Gula Merah Aren: inti manis di bagian tengah adonan.',
                'anatomi_rempah' => [
                    ['nama' => 'Tepung Beras Tumbuk & Kelapa Parut', 'peran' => 'Adonan luar yang lembut dan gurih', 'rasa' => 'Gurih beras segar dengan tekstur butiran kelapa muda.', 'adat' => 'Melambangkan hasil panen sawah dan kebun yang bersih.'],
                    ['nama' => 'Inti Gula Aren Cair', 'peran' => 'Kejutan rasa manis di tengah', 'rasa' => 'Manis karamel hangat saat digigit selagi panas.', 'adat' => 'Makna filosofis bahwa kebaikan sejati tersimpan di dalam hati, bukan dipamerkan di luar.'],
                    ['nama' => 'Bungkus Daun Pisang Layu Api', 'peran' => 'Pembungkus alami pengunci aroma', 'rasa' => 'Memberi wangi daun kukus yang khas bersanding kopi Lintong.', 'adat' => 'Dilipat rapat membentuk limas atau kerucut rapi tanpa lidi penyemat.'],
                ],
                'match_keyword' => 'Ombus',
            ],
            [
                'kategori_id' => $katDaging?->id,
                'nama' => 'Dali Ni Horbo (Keju Susu Kerbau Samosir)',
                'subjudul' => 'Olahan dadih susu kerbau perah tradisional yang dibekukan alami dengan air perasan pepaya muda atau nanas',
                'foto' => 'images/kategori/kategori-5-olahan-daging-tradisi.jpg',
                'status_halal' => 'halal_friendly',
                'level_andaliman' => 1,
                'karakter_rasa' => 'kuah_hangat',
                'waktu_terbaik' => 'pagi',
                'kisaran_harga' => 35000,
                'asal_usul' => 'Warisan peternak kerbau di Pangururan (Samosir) dan Laguboti (Toba). Tanpa rennet hewani modern, masyarakat lokal menggumpalkan susu kerbau segar menggunakan enzim alami air perasan daun/buah pepaya atau nanas.',
                'makna_adat' => 'Kerbau (horbo) memiliki kedudukan terhormat dalam budaya Batak; perahan susunya yang putih bersih menjadi sajian bergizi tinggi bagi ibu melahirkan dan tetua keluarga.',
                'istilah_lokal' => 'Dali: susu; Horbo: kerbau; Dali Ni Horbo: dadih putih lembut menyerupai tahu sutra gurih.',
                'anatomi_rempah' => [
                    ['nama' => 'Susu Kerbau Perah Pagi', 'peran' => 'Bahan tunggal pembentuk dadih', 'rasa' => 'Sangat gurih, lembut seperti puding tahu tanpa bau amis.', 'adat' => 'Hanya diperah dari induk kerbau yang anaknya sudah cukup umur menyusu agar tidak merampas hak anak kerbau.'],
                    ['nama' => 'Sari Nanas atau Pepaya Muda', 'peran' => 'Penggumpal nabati tradisional', 'rasa' => 'Memberi jejak segar sangat tipis tanpa rasa asam berlebih.', 'adat' => 'Bukti kearifan pangan lokal memanfaatkan enzim tumbuhan sekitar pekarangan.'],
                ],
                'match_keyword' => 'Dali',
            ],
            [
                'kategori_id' => $katSambal?->id,
                'nama' => 'Sambal Tuktuk Ikan Aso-Aso',
                'subjudul' => 'Sambal tumbuk batu berbahan kemiri sangrai, andaliman segar, dan suwiran ikan kering aso-aso',
                'foto' => 'images/kategori/kategori-6-bumbu-sambal-khas.jpg',
                'status_halal' => 'halal',
                'level_andaliman' => 3,
                'karakter_rasa' => 'bakar_panggang',
                'waktu_terbaik' => 'siang',
                'kisaran_harga' => 15000,
                'asal_usul' => 'Pendamping wajib makan siang di rumah tangga Batak Toba. Semua bahan disangrai kering lalu ditumbuk (dituktuk) di atas batu giling hingga menyatu menjadi sambal padat yang tahan disimpan.',
                'makna_adat' => 'Melambangkan ketekunan dan kesederhanaan dapur kampung yang mampu mengubah bahan sederhana menjadi pembangkit selera makan seluruh anggota keluarga.',
                'istilah_lokal' => 'Manuktuk: menumbuk dengan anak batu; Aso-aso: ikan kembung kering penguat rasa umami alami.',
                'anatomi_rempah' => [
                    ['nama' => 'Andaliman & Cabai Rawit Kampung', 'peran' => 'Sengatan pedas dan getar jeruk hutan', 'rasa' => 'Pedas menyengat disusul sensasi dingin bergetar di bibir.', 'adat' => 'Ditumbuk terakhir agar minyak atsiri andaliman tidak menguap.'],
                    ['nama' => 'Kemiri Sangrai & Ikan Aso-Aso', 'peran' => 'Penyeimbang gurih dan tekstur', 'rasa' => 'Gurih asap kacang dan asin gurih ikan kering.', 'adat' => 'Membuat sambal tetap nikmat disantap hanya dengan nasi hangat dan rebusan daun singkong.'],
                ],
                'match_keyword' => 'Tuktuk',
            ],
            [
                'kategori_id' => $katKopi?->id,
                'nama' => 'Kopi Arabika Lintong & Bandrek Andaliman',
                'subjudul' => 'Seduhan biji kopi dataran tinggi vulkanik 1.400 mdpl dan minuman rempah penghangat sore berkabut',
                'foto' => 'images/kategori/kategori-4-kopi-teh-dataran-tinggi.jpg',
                'status_halal' => 'halal',
                'level_andaliman' => 1,
                'karakter_rasa' => 'kudapan_kopi',
                'waktu_terbaik' => 'sore',
                'kisaran_harga' => 18000,
                'asal_usul' => 'Ditanam di tanah abu vulkanik bekas letusan Toba di Lintong Nihuta dan Dolok Sanggul sejak abad ke-19, dipetik merah oleh petani keluarga dan diseduh di kedai tepi tebing kaldera.',
                'makna_adat' => 'Secangkir kopi sore adalah pembuka percakapan (marhata) yang mencairkan suasana antara tuan rumah dan pendatang.',
                'istilah_lokal' => 'Sigararutang: varietas kopi lokal Toba yang berarti pembayar utang karena panennya yang setia menghidupi keluarga petani.',
                'anatomi_rempah' => [
                    ['nama' => 'Arabika Vulkanik Lintong', 'peran' => 'Karakter rasa tanah tinggi Toba', 'rasa' => 'Kekentalan penuh dengan jejak cokelat gelap, rempah manis, dan asam bersih.', 'adat' => 'Kebanggaan hasil bumi lereng selatan Danau Toba.'],
                    ['nama' => 'Jahe Merah & Sedikit Andaliman', 'peran' => 'Variasi seduhan hangat sore', 'rasa' => 'Hangat di tenggorokan dengan wangi jeruk rempah tipis.', 'adat' => 'Disajikan saat udara sore kaldera turun drastis.'],
                ],
                'match_keyword' => 'Kopi',
            ],
            [
                'kategori_id' => $katDaging?->id,
                'nama' => 'Panggang & Saksang Rempah Gongseng (Adat Non-Halal)',
                'subjudul' => 'Olahan daging tradisi pesta adat Batak dengan bumbu kelapa sangrai tumbuk dan andaliman',
                'foto' => 'images/kategori/kategori-5-olahan-daging-tradisi.jpg',
                'status_halal' => 'non_halal',
                'level_andaliman' => 3,
                'karakter_rasa' => 'bakar_panggang',
                'waktu_terbaik' => 'siang',
                'kisaran_harga' => 40000,
                'asal_usul' => 'Sajian utama pada perhelatan besar (pesta adat pernikahan, syukuran marga) di kawasan Toba dan Taput, dikenal dari pemakaian kelapa parut sangrai tumbuk (kelapa gongseng) yang pekat.',
                'makna_adat' => 'Terkait erat dengan pembagian jambar (hak bagian daging menurut kedudukan Dalihan Na Tolu: Hula-hula, Dongan Tubu, dan Boru) dalam musyawarah adat.',
                'istilah_lokal' => 'Jambar: pembagian bagian hidangan sesuai struktur kekerabatan adat; Gongseng: kelapa parut sangrai tumbuk hingga berminyak.',
                'anatomi_rempah' => [
                    ['nama' => 'Kelapa Gongseng Tumbuk', 'peran' => 'Pengental kuah rempah pekat', 'rasa' => 'Gurih panggangan kacang kelapa yang dalam.', 'adat' => 'Ciri pembeda utama olahan pesta Toba dibanding gulai santan cair.'],
                    ['nama' => 'Andaliman, Ketumbar, & Serai', 'peran' => 'Aroma rempah tajam berlapis', 'rasa' => 'Hangat kuat dan berempah padat.', 'adat' => 'Diberi label Non-Halal secara terbuka untuk menghormati keberagaman pengunjung Danau Toba.'],
                ],
                'match_keyword' => 'Panggang',
            ],
        ];

        $richPusakaStories = KulinerStoryCatalog::pusakaStories();

        foreach ($entries as $row) {
            $kw = $row['match_keyword'];
            unset($row['match_keyword']);
            if (isset($richPusakaStories[$row['nama']])) {
                $row = array_merge($row, $richPusakaStories[$row['nama']]);
            }
            $row['slug'] = Str::slug($row['nama']);
            $pusaka = HidanganPusaka::create($row);

            MenuDestinasi::whereNull('hidangan_pusaka_id')
                ->where('nama_menu', 'like', "%{$kw}%")
                ->update(['hidangan_pusaka_id' => $pusaka->id]);
        }
    }

    private static function syncEnrichedStoriesIfNeeded(): void
    {
        if (Schema::hasTable('hidangan_pusaka') && Schema::hasColumn('hidangan_pusaka', 'waktu_sajian_detail')) {
            $needsPusakaSync = HidanganPusaka::whereNull('waktu_sajian_detail')
                ->orWhereNull('profil_rasa')
                ->exists();

            if ($needsPusakaSync) {
                $pusakaStories = KulinerStoryCatalog::pusakaStories();
                foreach (HidanganPusaka::all() as $pusaka) {
                    if (isset($pusakaStories[$pusaka->nama]) && (empty($pusaka->waktu_sajian_detail) || empty($pusaka->profil_rasa))) {
                        $pusaka->update($pusakaStories[$pusaka->nama]);
                    }
                }
            }
        }

        if (Schema::hasTable('cerita_budaya') && Schema::hasColumn('cerita_budaya', 'waktu_sajian')) {
            $knownTitles = [];
            foreach (KulinerStoryCatalog::menuStories() as $item) {
                $knownTitles[] = $item['legacy_title'];
                $knownTitles[] = $item['judul'];
            }

            $needsCeritaSync = CeritaBudaya::whereIn('judul', array_values(array_unique($knownTitles)))
                ->where(function ($q) {
                    $q->whereNull('waktu_sajian')->orWhereNull('profil_rasa');
                })
                ->exists();

            if ($needsCeritaSync) {
                $ceritas = CeritaBudaya::with('destinasi.menus')
                    ->where(function ($q) {
                        $q->whereNull('waktu_sajian')->orWhereNull('profil_rasa');
                    })
                    ->get();

                foreach ($ceritas as $cerita) {
                    $menus = $cerita->destinasi?->menus ?? collect();
                    $matchedMenu = $menus->firstWhere('id', $cerita->menu_destinasi_id);
                    $story = KulinerStoryCatalog::findStoryForMenu($matchedMenu?->nama_menu ?? '', $cerita->judul);

                    if (!$story) {
                        foreach ($menus as $candidateMenu) {
                            $candidateStory = KulinerStoryCatalog::findStoryForMenu($candidateMenu->nama_menu, $cerita->judul);
                            if ($candidateStory) {
                                $matchedMenu = $candidateMenu;
                                $story = $candidateStory;
                                break;
                            }
                        }
                    }

                    if ($story) {
                        $cerita->update([
                            'menu_destinasi_id' => $cerita->menu_destinasi_id ?: $matchedMenu?->id,
                            'judul' => $story['judul'],
                            'asal_usul' => $story['asal_usul'],
                            'waktu_sajian' => $story['waktu_sajian'],
                            'profil_rasa' => $story['profil_rasa'],
                            'makna_adat' => $story['makna_adat'],
                            'istilah_lokal' => $story['istilah_lokal'],
                        ]);
                    }
                }
            }
        }

        if (Schema::hasTable('menu_destinasi') && Schema::hasColumn('menu_destinasi', 'has_auto_cerita')) {
            if (MenuDestinasi::where('has_auto_cerita', false)->exists()) {
                $pendingMenus = MenuDestinasi::with('destinasi.ceritaBudaya')
                    ->where('has_auto_cerita', false)
                    ->get();

                foreach ($pendingMenus as $menu) {
                    $storeStories = $menu->destinasi?->ceritaBudaya ?? collect();
                    $matchedStoryData = KulinerStoryCatalog::findStoryForMenu($menu->nama_menu);

                    $existingCerita = $storeStories->firstWhere('menu_destinasi_id', $menu->id)
                        ?? $storeStories->first(function ($c) use ($menu, $matchedStoryData) {
                            if ($matchedStoryData && $c->judul === $matchedStoryData['judul']) {
                                return true;
                            }
                            $menuPrefix = mb_strtolower(Str::before($menu->nama_menu, '('));
                            return $menuPrefix !== '' && str_contains(mb_strtolower($c->judul), trim($menuPrefix));
                        });

                    if ($existingCerita) {
                        $updates = [];
                        if (empty($existingCerita->menu_destinasi_id)) {
                            $updates['menu_destinasi_id'] = $menu->id;
                        }
                        if ($matchedStoryData && (empty($existingCerita->waktu_sajian) || empty($existingCerita->profil_rasa))) {
                            $updates['asal_usul'] = $matchedStoryData['asal_usul'];
                            $updates['waktu_sajian'] = $matchedStoryData['waktu_sajian'];
                            $updates['profil_rasa'] = $matchedStoryData['profil_rasa'];
                            $updates['makna_adat'] = $matchedStoryData['makna_adat'];
                            $updates['istilah_lokal'] = $matchedStoryData['istilah_lokal'];
                        }
                        if ($updates !== []) {
                            $existingCerita->update($updates);
                        }
                    } elseif ($matchedStoryData && $menu->destinasi_id) {
                        CeritaBudaya::create([
                            'destinasi_id' => $menu->destinasi_id,
                            'menu_destinasi_id' => $menu->id,
                            'judul' => $matchedStoryData['judul'],
                            'asal_usul' => $matchedStoryData['asal_usul'],
                            'waktu_sajian' => $matchedStoryData['waktu_sajian'],
                            'profil_rasa' => $matchedStoryData['profil_rasa'],
                            'makna_adat' => $matchedStoryData['makna_adat'],
                            'istilah_lokal' => $matchedStoryData['istilah_lokal'],
                        ]);
                    }

                    $menu->update(['has_auto_cerita' => true]);
                }
            }
        }
    }

    private static function seedPasarOnan(): void
    {
        $balige = Wilayah::where('nama_kecamatan', 'like', '%Balige%')->first();
        $porsea = Wilayah::where('nama_kecamatan', 'like', '%Porsea%')->first();
        $pangururan = Wilayah::where('nama_kecamatan', 'like', '%Pangururan%')->first();
        $tarutung = Wilayah::where('nama_kecamatan', 'like', '%Tarutung%')->first();
        $dolok = Wilayah::where('nama_kecamatan', 'like', '%Dolok Sanggul%')->first();
        $laguboti = Wilayah::where('nama_kecamatan', 'like', '%Laguboti%')->first();
        $parapat = Wilayah::where('nama_kecamatan', 'like', '%Parapat%')->first();

        $onans = [
            [
                'wilayah_id' => $balige?->id,
                'nama_pasar' => 'Onan Balige (Balerong Bersejarah)',
                'hari_pekan' => 'Jumat',
                'jam_aktif' => '06:00 - 14:00 WIB',
                'sajian_khas' => 'Mie Gomak tungku kayu, Lappet hangat, andaliman segar baru petik, ikan pora-pora kering',
                'catatan_lokal' => 'Datang pukul 06:30 sampai 09:00 pagi di sekitar paviliun ukiran Gorga Balerong Balige saat uap kuali Mie Gomak paling ramai.',
            ],
            [
                'wilayah_id' => $laguboti?->id,
                'nama_pasar' => 'Onan Laguboti',
                'hari_pekan' => 'Senin',
                'jam_aktif' => '06:30 - 13:30 WIB',
                'sajian_khas' => 'Dali Ni Horbo pagi, Pohul-pohul tepung beras, Mie Gomak bumbu rias',
                'catatan_lokal' => 'Stok Dali Ni Horbo rumahan biasanya habis sebelum pukul 10:30 siang.',
            ],
            [
                'wilayah_id' => $porsea?->id,
                'nama_pasar' => 'Onan Porsea',
                'hari_pekan' => 'Rabu',
                'jam_aktif' => '06:30 - 14:00 WIB',
                'sajian_khas' => 'Ikan mas air deras Asahan, Arsik bumbu siala, Sasagun kelapa gongseng',
                'catatan_lokal' => 'Titik terbaik melihat bahan rempah segar dari desa-desa hulu Sungai Asahan.',
            ],
            [
                'wilayah_id' => $pangururan?->id,
                'nama_pasar' => 'Onan Baru Pangururan (Samosir)',
                'hari_pekan' => 'Rabu',
                'jam_aktif' => '07:00 - 14:00 WIB',
                'sajian_khas' => 'Naniura asam jungga, Dali Ni Horbo Samosir, Kacang Sihobuk, sambal tuktuk',
                'catatan_lokal' => 'Pedagang dari lereng Pusuk Buhit membawa jeruk asam jungga asli setiap Rabu pagi.',
            ],
            [
                'wilayah_id' => $dolok?->id,
                'nama_pasar' => 'Onan Dolok Sanggul (Humbahas)',
                'hari_pekan' => 'Jumat',
                'jam_aktif' => '07:00 - 15:00 WIB',
                'sajian_khas' => 'Kopi Arabika Lintong sangrai tradisional, jagung rebus manis dataran tinggi',
                'catatan_lokal' => 'Udara sejuk dataran tinggi cocok untuk mencicipi kopi tubruk petani lokal.',
            ],
            [
                'wilayah_id' => $tarutung?->id,
                'nama_pasar' => 'Onan Tarutung & Siborongborong',
                'hari_pekan' => 'Sabtu',
                'jam_aktif' => '06:00 - 14:30 WIB',
                'sajian_khas' => 'Ombus-ombus nomor satu kukusan panas, Kacang Sihobuk sangrai pasir',
                'catatan_lokal' => 'Ombus-ombus paling nikmat disantap langsung dari keranjang kukusan sambil minum kopi hitam.',
            ],
            [
                'wilayah_id' => $parapat?->id,
                'nama_pasar' => 'Pekan Tigaraja Parapat',
                'hari_pekan' => 'Sabtu',
                'jam_aktif' => '06:30 - 14:00 WIB',
                'sajian_khas' => 'Ikan nila & mas bakar tepi danau, mangga Toba musiman, mie lidi kuah kacang',
                'catatan_lokal' => 'Berada dekat dermaga penyeberangan tradisional menuju Pulau Samosir.',
            ],
        ];

        foreach ($onans as $onan) {
            PasarOnan::create($onan);
        }
    }

    private static function seedKomunitas(): void
    {
        $lokal = User::where('tipe_penilai', 'lokal')->where('role', '!=', 'admin')->first() ?? User::first();
        $wisatawan = User::where('tipe_penilai', 'wisatawan')->first() ?? $lokal;
        $firstDest = Destinasi::where('status_verifikasi', 'disetujui')->first();
        $firstPusaka = HidanganPusaka::first();

        if (!$lokal || !$wisatawan) {
            return;
        }

        $q1 = DiskusiTanya::create([
            'user_id' => $wisatawan->id,
            'destinasi_id' => $firstDest?->id,
            'kabupaten' => 'Toba',
            'topik' => 'Status Halal',
            'judul' => 'Rekomendasi tempat sarapan Mie Gomak 100% Halal untuk keluarga di sekitar Balige?',
            'isi' => 'Kami berencana tiba di Balige pagi sekitar pukul 07.30 bersama orang tua. Mohon info dari warga lokal, kedai mana yang kuah santannya segar, jelas 100% halal, dan mudah parkir mobil?',
            'is_terjawab' => true,
        ]);

        DiskusiJawaban::create([
            'tanya_id' => $q1->id,
            'user_id' => $lokal->id,
            'isi' => 'Horas! Untuk sekitar Pasar Onan Balige, datanglah antara pukul 06.30 sampai 09.00 pagi. Pilih kedai berlabel 100% Halal di halaman Jelajah karena mereka khusus mengolah mie lidi kuah santan labu siam dan telur rebus tanpa campuran kaldu non-halal. Sebaiknya parkir di tepi jalan utama dekat Balerong lalu jalan kaki sedikit ke dalam.',
            'votes_count' => 5,
            'is_terbaik' => true,
        ]);

        $q2 = DiskusiTanya::create([
            'user_id' => $wisatawan->id,
            'kabupaten' => 'Samosir',
            'topik' => 'Hari Onan & Waktu',
            'judul' => 'Kalau ingin mencoba Naniura asam jungga asli di Samosir, apakah harus pesan dulu?',
            'isi' => 'Saya baca proses merendam ikan mas dengan asam jungga butuh beberapa jam. Apakah rumah makan di Pangururan atau Tuktuk menyediakannya setiap hari atau perlu konfirmasi lebih dulu?',
            'is_terjawab' => true,
        ]);

        DiskusiJawaban::create([
            'tanya_id' => $q2->id,
            'user_id' => $lokal->id,
            'isi' => 'Betul sekali, perendaman asam jungga murni memakan waktu 3 sampai 4 jam agar daging ikan matang padat sempurna. Beberapa rumah makan pusaka di Pangururan menyiapkan porsi harian terbatas mulai pukul 11.30 siang, namun bila datang berombongan sangat disarankan datang sebelum makan siang.',
            'votes_count' => 3,
            'is_terbaik' => true,
        ]);

        CeritaKomunitas::create([
            'user_id' => $lokal->id,
            'destinasi_id' => $firstDest?->id,
            'hidangan_pusaka_id' => $firstPusaka?->id,
            'judul' => 'Hangatnya Uap Tungku Kayu dan Getar Pertama Andaliman di Pagi Balige',
            'isi' => 'Setiap Jumat pagi saat pekan Onan Balige dimulai, aroma serai, kunyit, dan getar segar andaliman langsung menyambut dari balik kuali besar. Hal yang paling dirindukan perantau bukan sekadar kenyangnya, melainkan obrolan hangat antar-meja sambil menyeruput kuah santan selagi kabut danau belum terangkat.',
            'tips_singkat' => 'Minta tambahan sambal andaliman terpisah bila baru pertama kali mencoba agar bisa mengatur tingkat getarnya.',
            'suka_count' => 6,
            'status_moderasi' => 'tampil',
        ]);
    }
}
