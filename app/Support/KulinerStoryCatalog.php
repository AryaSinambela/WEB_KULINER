<?php

namespace App\Support;

class KulinerStoryCatalog
{
    /**
     * Cerita terkurasi untuk 23 menu bawaan di 10 kedai Toba Kuliner.
     * Key menggunakan substring unik judul cerita atau nama menu agar mudah dicocokkan saat seed maupun backfill.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function menuStories(): array
    {
        return [
            [
                'menu_match' => 'Mie Gomak Kuah Santan Andaliman',
                'legacy_title' => 'Mie Gomak Kuah Santan Andaliman: Spageti Batak Penjaga Kehangatan Onan',
                'judul' => 'Mie Gomak Kuah Santan Andaliman: Spageti Batak Penjaga Kehangatan Onan',
                'asal_usul' => 'Lahir dari riuh rendah Pasar Onan Balige sejak era 1970-an, ketika para pedagang dan petani dari perbukitan Toba turun sebelum fajar menyingsing. Nama "gomak" lahir dari cara ibu-ibu penjual mengambil segenggam mie lidi rebus langsung dengan tangan yang terbungkus daun pisang atau plastik bersih, lalu menyiramnya dengan kuah santan kunyit panas dari kuali besar di atas tungku kayu.',
                'waktu_sajian' => 'Paling lazim dimasak dan dinikmati sebagai sarapan pagi pukul 06.30 sampai 10.00 WIB sebelum berladang atau berbelanja di hari pekan (onan), serta saat udara kabut Danau Toba terasa dingin.',
                'profil_rasa' => 'Helai mie lidinya tebal, padat, dan kenyal. Saat diseruput, kuah santan kuningnya terasa gurih ringan berkat labu siam yang ikut melunak bersama serai, bunga rias yang harum asam segar, lalu ditutup getar hangat andaliman yang menggelitik ujung lidah tanpa membakar tenggorokan.',
                'makna_adat' => 'Meskipun bukan sajian ritual sakral seperti Arsik, Mie Gomak menjadi lambang persaudaraan lintas marga di meja makan panjang pasar. Tua, muda, perantau, maupun penduduk huta duduk sejajar dalam satu bangku kayu, memaknai rezeki hari itu dengan kesederhanaan yang setara.',
                'istilah_lokal' => 'Gomak: mengambil segenggam mie langsung dengan jari; Rias: batang/bunga kecombrang liar; Onan: pasar pekan bergilir di tujuh kabupaten Danau Toba.',
            ],
            [
                'menu_match' => 'Mie Gomak Goreng Bumbu Rias',
                'legacy_title' => 'Mie Gomak Goreng Bumbu Rias: Harmoni Aroma Asap & Bunga Kecombrang',
                'judul' => 'Mie Gomak Goreng Bumbu Rias: Harmoni Aroma Asap & Bunga Kecombrang',
                'asal_usul' => 'Berawal dari kebiasaan para ibu sepulang berbelanja di pekan yang membungkus mie lidi tumis dengan daun pisang agar tidak tumpah di perjalanan mendaki kampung (huta). Karena dimasak di wajan besi tebal berapi kayu, aroma asap tipisnya menjadi ciri khas yang dirindukan anak-anak rantau.',
                'waktu_sajian' => 'Biasa dimasak menjelang siang sebagai bekal perjalanan jauh, hidangan arisan punguan marga, atau pengganjal lapar sore hari ketika menemani tamu keluarga berbincang di beranda.',
                'profil_rasa' => 'Berbeda dengan versi kuah, bumbu rias (kecombrang) dan bawang Batak menempel rapat di setiap batang mie yang sedikit berasap. Rasanya gurih pedas berbumbu, renyah di bagian sawi kampung, dengan semburat asam wangi kecombrang serta getar halus sambal andaliman hijau.',
                'makna_adat' => 'Dalam pertemuan arisan marga atau silaturahmi keluarga, sajian mie panjang yang tidak dipotong melambangkan doa agar tali persaudaraan dan umur keluarga tetap panjang serta sulit terputus.',
                'istilah_lokal' => 'Huta: perkampungan tradisional Batak; Rias / Asam Rias: bunga kecombrang pemberi aroma segar.',
            ],
            [
                'menu_match' => 'Lontong Sayur Labu Siam Kuah Gomak',
                'legacy_title' => 'Lontong Sayur Labu Siam Kuah Gomak: Perpaduan Padi Toba & Rempah Bukit',
                'judul' => 'Lontong Sayur Labu Siam Kuah Gomak: Perpaduan Padi Toba & Rempah Bukit',
                'asal_usul' => 'Tumbuh berdampingan dengan warung sarapan pagi di sekitaran Balige. Beras pulen dari persawahan lembah Toba dimasak perlahan dalam selongsong daun pisang kepok hingga padat, lalu dipadukan dengan kuah gulai kuning berbumbu serupa kuah Mie Gomak.',
                'waktu_sajian' => 'Disajikan khusus pada pagi hari mulai pukul 06.00 hingga menjelang tengah hari sebagai sarapan harian, maupun saat menjamu rombongan tamu yang datang pagi ke rumah sebelum acara keluarga dimulai.',
                'profil_rasa' => 'Lontongnya lembut namun padat dengan aroma harum daun pisang kukus, menyatu dengan kuah santan kunyit yang manis gurih dari potongan labu siam serta renyahnya kerupuk merah dan pedas getar sambal andaliman.',
                'makna_adat' => 'Beras dalam budaya Batak dimuliakan sebagai sumber kekuatan jiwa (togu ni tondi). Memulai pagi dengan sajian berbahan beras yang padat dimaknai sebagai harapan agar hati teguh dan tubuh kuat menjalani pekerjaan.',
                'istilah_lokal' => 'Pir ni Tondi: ungkapan doa agar jiwa dan raga selalu kuat, teguh, dan diberkati.',
            ],
            [
                'menu_match' => 'Dekke Naniura Ikan Mas Asam Jungga',
                'legacy_title' => 'Dekke Naniura Ikan Mas Asam Jungga: Sashimi Pusaka Para Raja Batak',
                'judul' => 'Dekke Naniura Ikan Mas Asam Jungga: Sashimi Pusaka Para Raja Batak',
                'asal_usul' => 'Konon pada masa lampau di Pulau Samosir dan pesisir Danau Toba, Dekke Naniura adalah hidangan istimewa yang hanya diracik oleh juru masak kerajaan untuk para raja Batak. Ikan mas segar tidak pernah menyentuh api ataupun penggorengan, melainkan dimatangkan perlahan lewat rendaman air jeruk purut besar khas Batak (asam jungga).',
                'waktu_sajian' => 'Biasanya disiapkan sejak pagi sekitar 3 hingga 4 jam sebelum makan siang agar daging ikan matang sempurna, disajikan saat jamuan tamu kehormatan, pertemuan tetua adat, atau momen syukuran besar keluarga.',
                'profil_rasa' => 'Daging ikannya berubah menjadi padat, kenyal, bersih, dan sama sekali bebas bau amis. Di lidah, kesegaran tajam asam jungga langsung berpadu dengan saus kuning kental dari kemiri dan kacang tanah sangrai, ditutup hangat pedas bergetar andaliman yang membangkitkan selera.',
                'makna_adat' => 'Naniura melambangkan kejujuran, kemurnian hati, dan kesabaran tingkat tinggi. Menyiapkannya untuk tamu jauh adalah bentuk penghormatan tulus, sebab tamu disambut dengan bahan paling segar dan teknik peracikan yang tidak boleh tergesa-gesa.',
                'istilah_lokal' => 'Na Niura: ikan yang dimatangkan dengan asam (diura); Unte Jungga: jeruk asam endemik tanah Batak berkulit tebal beraroma pekat.',
            ],
            [
                'menu_match' => 'Ikan Mas Tombur Andaliman Pangururan',
                'legacy_title' => 'Ikan Mas Tombur Andaliman Pangururan: Sajian Pesisir Penyambut Tamu Jauh',
                'judul' => 'Ikan Mas Tombur Andaliman Pangururan: Sajian Pesisir Penyambut Tamu Jauh',
                'asal_usul' => 'Lahir dari kebiasaan para nelayan di tepian Pangururan dan pesisir Samosir yang membakar ikan mas tangkapan pagi di atas bara arang tempurung kelapa, lalu langsung melumuri tubuh ikan panas dengan sambal rempah sangrai yang disebut tombur.',
                'waktu_sajian' => 'Umumnya dimasak menjelang makan siang atau sore hari saat ikan segar baru diangkat dari danau, serta kerap menjadi menu wajib saat keluarga berkumpul di tepi pantai danau.',
                'profil_rasa' => 'Kulit ikan bakarnya terasa renyah beraroma asap arang, sementara daging dalamnya lembut manis. Lumuran bumbu tombur memberi rasa gurih mendalam dari kemiri dan bawang merah bakar, disusul pedas menggigit cabai rawit dan sengatan segar andaliman.',
                'makna_adat' => 'Menyajikan ikan tangkapan segar dengan bumbu tombur hangat melambangkan keramahan tuan rumah kepada kerabat atau musafir yang baru menyeberangi perairan Danau Toba agar lelah perjalanan segera sirna.',
                'istilah_lokal' => 'Tombur / Na Tinombur: teknik menyiram atau melumuri ikan bakar dengan sambal rempah sangrai yang diulek bersama sedikit air hangat.',
            ],
            [
                'menu_match' => 'Sup Ikan Toba Asam Siala (Naniarsik Kuah)',
                'legacy_title' => 'Sup Ikan Toba Asam Siala: Kesegaran Kaldera Penguat Stamina',
                'judul' => 'Sup Ikan Toba Asam Siala: Kesegaran Kaldera Penguat Stamina',
                'asal_usul' => 'Berakar dari dapur rumahan keluarga pesisir Samosir yang memetik buah asam siala (patikala) liar dari lereng bukit untuk dimasak bersama ikan mas danau. Buah siala mampu mengikat kesegaran ikan air tawar sehingga kuahnya bening dan tidak berlemak.',
                'waktu_sajian' => 'Sering dimasak pada siang hari atau ketika ada anggota keluarga yang membutuhkan pemulihan stamina, termasuk orang tua dan ibu setelah melahirkan.',
                'profil_rasa' => 'Kuahnya ringan, jernih kekuningan, dan sangat menyegarkan. Rasa asam buah siala berbeda dari jeruk maupun asam jawa: lebih wangi bunga rempah, berpadu gurih kaldu ikan mas segar dan aroma daun bawang Batak.',
                'makna_adat' => 'Dalam tradisi keluarga Batak, hidangan ikan berkuah hangat yang bersih dan segar dipercaya memulihkan semangat serta kehangatan tubuh bagi orang tua maupun ibu yang baru bersalin.',
                'istilah_lokal' => 'Siala / Patikala: buah muda tanaman kecombrang berasa asam wangi; Naniarsik Kuah: variasi berkuah ringan dari bumbu dasar arsik.',
            ],
            [
                'menu_match' => 'Dekke Na Niarsik Ikan Mas Adat Utuh',
                'legacy_title' => 'Dekke Na Niarsik Ikan Mas Adat Utuh: Dekke Sitiotio Pembawa Berkat Kehidupan',
                'judul' => 'Dekke Na Niarsik Ikan Mas Adat Utuh: Dekke Sitiotio Pembawa Berkat Kehidupan',
                'asal_usul' => 'Kata "arsik" berasal dari "marsik" yang berarti memasak perlahan hingga kuahnya mengering meresap sempurna ke dalam daging dan duri ikan. Selama berabad-abad, masyarakat Batak Toba memasak ikan mas utuh bersama sisiknya di atas alas batang rias dan kacang panjang selama berjam-jam agar bentuk ikan tetap utuh tidak hancur.',
                'waktu_sajian' => 'Meski kini bisa dinikmati sebagai santapan siang sehari-hari di rumah makan, dalam tradisi adat Arsik dimasak khusus untuk momen penting siklus hidup: acara tujuh bulanan (mangirdak), kelahiran anak, baptisan, pernikahan (ulaon unjuk), memasuki rumah baru (mangompoi jabu), hingga penghormatan orang tua.',
                'profil_rasa' => 'Daging ikan masnya empuk sekali hingga sisiknya pun lembut dimakan, meresap penuh sari kunyit, lengkuas, serai, bawang Batak (lokio), asam gelugur, dan andaliman. Paduan rasanya sangat kompleks: gurih kemiri, asam wangi rias, manis bawang Batak, serta getar pedas hangat andaliman yang panjang.',
                'makna_adat' => 'Dalam tatanan Dalihan Na Tolu, Arsik disebut Dekke Sitiotio (ikan kejernihan berkat) atau Dekke Simudur-udur. Pihak Hula-hula menyerahkannya secara utuh dengan kepala dan ekor lengkap, berjajar rapi menghadap ke arah penerima (Boru) sebagai doa agar perjalanan hidup, rezeki, dan keturunan mereka berjalan lurus searah menuju kemakmuran.',
                'istilah_lokal' => 'Dekke Sitiotio: ikan mas simbol doa agar hidup selalu jernih dan lancar; Marsik: menyusutkan air bumbu hingga kering meresap; Lokio: bawang Batak beraroma harum.',
            ],
            [
                'menu_match' => 'Sayur Daun Ubi Tumbuk Rimbang Santan',
                'legacy_title' => 'Sayur Daun Ubi Tumbuk Rimbang: Kearifan Kebun Pekarangan Rumah Batak',
                'judul' => 'Sayur Daun Ubi Tumbuk Rimbang: Kearifan Kebun Pekarangan Rumah Batak',
                'asal_usul' => 'Hampir setiap rumah kampung di tanah Batak menanam singkong dan rimbang (cepokak) di pekarangan belakang. Daun singkong muda ditumbuk bersama rimbang di lesung batu (losung) sebelum dimasak dengan santan dan bunga kecombrang, melahirkan sayur pendamping paling akrab di meja makan keluarga.',
                'waktu_sajian' => 'Dimasak hampir setiap hari sebagai menu makan siang keluarga di rumah maupun di lapo nasi, karena paling serasi disantap bersama ikan arsik, ikan goreng, dan sambal tuktuk.',
                'profil_rasa' => 'Teksturnya lembut berserat karena ditumbuk kasar, berpadu rasa gurih santan kelapa segar, sedikit pahit menyegarkan saat buah rimbang tergigit, serta wangi lembut batang kecombrang.',
                'makna_adat' => 'Sayuran sederhana dari pekarangan sendiri ini melambangkan kemandirian keluarga dan rasa syukur atas kesuburan tanah vulkanik di sekitar Kaldera Danau Toba.',
                'istilah_lokal' => 'Bulung Gadong: daun ubi/singkong; Rimbang: buah cepokak hijau kecil; Losung: lesung batu atau kayu untuk menumbuk bumbu dan daun.',
            ],
            [
                'menu_match' => 'Saksang & Lomok-Lomok Rempah Andaliman',
                'legacy_title' => 'Saksang & Lomok-Lomok Rempah Andaliman: Sajian Utama Pesta Adat Bolon',
                'judul' => 'Saksang & Lomok-Lomok Rempah Andaliman: Sajian Utama Pesta Adat Bolon',
                'asal_usul' => 'Sejak masa leluhur, hidangan ini menjadi pusat dapur gotong royong dalam pesta adat besar (pesta bolon) di kampung-kampung Toba dan Simalungun. Daging cincang dimasak dengan puluhan jenis rempah halus serta kelapa parut sangrai tumbuk (kelapa gongseng) agar kuahnya pekat dan tahan lama sepanjang hari perayaan.',
                'waktu_sajian' => 'Secara tradisi dimasak dalam kuali raksasa oleh para parhobas sejak subuh pada hari pesta adat pernikahan, syukuran marga, atau pesta panen, dan sehari-hari tersedia untuk santap siang di lapo kuliner adat non-halal.',
                'profil_rasa' => 'Cita rasanya sangat berani, pekat, dan berlapis: gurih mendalam dari kelapa gongseng berminyak, wangi hangat ketumbar, serai, serta daun jeruk purut, lalu disapu pedas bergetar andaliman yang kuat hingga meninggalkan sensasi hangat di langit-langit mulut.',
                'makna_adat' => 'Dalam adat Batak, olahan daging pesta erat kaitannya dengan aturan jambar (pembagian bagian daging sesuai kedudukan dalam Dalihan Na Tolu: Hula-hula, Dongan Tubu, dan Boru). Ketelitian memasak menunjukkan rasa hormat kepada seluruh hadirin pesta.',
                'istilah_lokal' => 'Parhobas: petugas juru masak dan pelayan pada acara adat; Jambar: bagian hak adat yang dibagikan secara adil menurut status kekerabatan; Gongseng: kelapa parut sangrai tumbuk.',
            ],
            [
                'menu_match' => 'Panggang Karo-Toba Sambal Rias Andaliman',
                'legacy_title' => 'Panggang Sambal Rias Andaliman: Perpaduan Teknik Asap & Kesegaran Rempah',
                'judul' => 'Panggang Sambal Rias Andaliman: Perpaduan Teknik Asap & Kesegaran Rempah',
                'asal_usul' => 'Berkembang di sepanjang jalur niaga dataran tinggi Toba dan Tanah Karo sejak dekade 1980-an, memadukan teknik memanggang daging berlapis di atas bara arang kayu kopi atau tempurung dengan racikan sambal rias andaliman serta kuah kaldu hangat.',
                'waktu_sajian' => 'Biasa dipanggang mulai menjelang tengah hari hingga malam, menjadi menu andalan makan siang maupun makan malam para pelintas jalan lintas Sumatera dan perantau yang singgah.',
                'profil_rasa' => 'Lapisan luarnya garing renyah dengan aroma asap panggangan yang kuat, sementara bagian dalamnya tetap empuk dan gurih. Saat dicocol sambal rias andaliman, rasa lemak panggangan langsung diseimbangkan oleh kesegaran asam kecombrang dan getar andaliman.',
                'makna_adat' => 'Di sepanjang jalur lintas pegunungan yang dingin, menyajikan daging panggang panas disertai semangkuk sup bening hangat merupakan wujud keramahan tuan rumah untuk memulihkan tenaga para musafir.',
                'istilah_lokal' => 'Sambal Rias: sambal ulek segar dari batang kecombrang rebus, bawang merah bakar, cabai, dan andaliman.',
            ],
            [
                'menu_match' => 'Lapet Bulung Pisang Gula Aren (Isi 5)',
                'legacy_title' => 'Lapet Bulung Pisang: Limas Manis Pengantar Doa Restu Keluarga',
                'judul' => 'Lapet Bulung Pisang: Limas Manis Pengantar Doa Restu Keluarga',
                'asal_usul' => 'Berawal dari tradisi masyarakat agraris di lembah Porsea dan Uluan yang menumbuk beras hasil panen baru dengan lesung kayu, lalu mencampurnya dengan kelapa parut dan gula aren sebelum dibungkus daun pisang membentuk limas piramida dan dikukus.',
                'waktu_sajian' => 'Dimasak pagi dan sore sebagai kudapan pendamping teh atau kopi, serta wajib dibuat dalam jumlah banyak saat acara pernikahan adat, kunjungan keluarga, dan hari raya keagamaan.',
                'profil_rasa' => 'Bagian luar bertekstur lembut kenyal dari tepung beras dan gurih serat kelapa muda, sementara di tengahnya menyimpan lelehan gula aren wangi karamel dan aroma kukusan daun pisang yang menenangkan.',
                'makna_adat' => 'Bentuk limas yang mengerucut ke satu titik di puncak melambangkan doa seluruh keluarga yang menyatu menghadap Tuhan (Mulajadi Nabolon). Dalam adat pernikahan Batak, keranjang berisi Lapet dibawa pengantin saat kunjungan silaturahmi ke rumah orang tua (paulak une / manaruhon).',
                'istilah_lokal' => 'Lappet / Lapet: kue limas tepung beras isi gula merah; Paulak Une: upacara adat kunjungan pengantin ke rumah pihak pengantin perempuan.',
            ],
            [
                'menu_match' => 'Pohul-Pohul Tepung Beras Kepal Adat',
                'legacy_title' => 'Pohul-Pohul Kepal Lima Jari: Simbol Kemufakatan Dalihan Na Tolu',
                'judul' => 'Pohul-Pohul Kepal Lima Jari: Simbol Kemufakatan Dalihan Na Tolu',
                'asal_usul' => 'Merupakan bentuk kue adat Batak yang paling tua sebelum orang mengenal teknik membungkus adonan dengan daun pisang. Adonan tepung beras sangrai atau kukus, kelapa parut, dan gula aren dikepal langsung dengan genggaman tangan pembuatnya hingga tercetak bekas lima jari.',
                'waktu_sajian' => 'Secara khusus dibuat saat keluarga hendak melangsungkan musyawarah adat penting seperti membicarakan rencana pernikahan (marhata sinamot) atau pertemuan tua-tua kampung, selain hadir sebagai kudapan pagi di pasar tradisional.',
                'profil_rasa' => 'Teksturnya lebih padat dan berserat dibanding Lapet, dengan rasa manis gula aren yang lembut, gurih parutan kelapa segar, dan sensasi sedikit pulen saat dikunyah.',
                'makna_adat' => 'Lima lekukan bekas jari tangan pada tubuh kue melambangkan kesepakatan yang dipegang erat (marpohul) dan jabat tangan suci antara pihak paranak dan parboru dalam musyawarah adat, agar kata sepakat tidak berubah di kemudian hari.',
                'istilah_lokal' => 'Pohul: mengepal erat dengan lima jari; Marhata Sinamot: musyawarah adat menentukan mahar dan tata laksana pesta pernikahan.',
            ],
            [
                'menu_match' => 'Sasagun Kelapa Gongseng Gula Merah',
                'legacy_title' => 'Sasagun Kelapa Gongseng: Bekal Perjalanan Anak Rantau dari Huta',
                'judul' => 'Sasagun Kelapa Gongseng: Bekal Perjalanan Anak Rantau dari Huta',
                'asal_usul' => 'Diciptakan para ibu di kampung halaman sebagai camilan kering tahan lama. Tepung beras dan kelapa parut disangrai perlahan di kuali tanpa minyak hingga berubah keemasan dan harum, lalu dicampur gula aren atau gula pasir sesaat sebelum disantap.',
                'waktu_sajian' => 'Biasa disiapkan menjelang keberangkatan anggota keluarga ke perantauan (marantau), saat berkumpul di malam hari, maupun untuk camilan ringan di sore hari.',
                'profil_rasa' => 'Teksturnya terasa gurih kering dan wangi kelapa sangrai yang memikat, berpadu manis renyah butiran gula aren yang lumer perlahan di mulut.',
                'makna_adat' => 'Sasagun menjadi simbol bekal kasih sayang orang tua kepada anak rantau. Karena sifatnya kering dan awet dibawa menempuh perjalanan berhari-hari, setiap suapannya mengingatkan perantau agar tidak melupakan kampung halaman dan sanak saudara.',
                'istilah_lokal' => 'Sasagun: tepung beras sangrai kering campur kelapa; Marantau: pergi merantau mencari penghidupan dan ilmu.',
            ],
            [
                'menu_match' => 'Ombus-Ombus Panas Gula Merah (Seporsi 5 Buah)',
                'legacy_title' => 'Ombus-Ombus Panas Siborongborong: Kue Hangat yang Harus Ditiup Sebelum Disantap',
                'judul' => 'Ombus-Ombus Panas Siborongborong: Kue Hangat yang Harus Ditiup Sebelum Disantap',
                'asal_usul' => 'Dipopulerkan pada dekade 1940-an hingga 1960-an di Siborongborong, daerah dataran tinggi berhawa dingin di Tapanuli Utara, antara lain oleh keluarga Pak L. Simatupang. Karena penumpang bus malam dan pedagang pagi membutuhkan penghangat perut, kue ini dijual langsung dari dandang kukusan yang masih mengepul.',
                'waktu_sajian' => 'Paling tepat dimasak dan dibeli pagi hari atau malam hari di tengah udara sejuk pegunungan, serta selalu hadir saat tamu datang bertandang atau ketika ada acara keluarga.',
                'profil_rasa' => 'Saat daun pisangnya dibuka, uap panas beraroma daun langsung menyeruak. Teksturnya jauh lebih halus dan empuk dibanding Lapet biasa, dengan kejutan lelehan gula merah hangat di pusat adonan yang membuat kita harus meniupnya perlahan sebelum menggigit.',
                'makna_adat' => 'Kebiasaan meniup kue (mangombus) mengajarkan kesabaran dan kehati-hatian sebelum menikmati hasil kerja keras. Berbagi Ombus-ombus panas di tengah kabut dingin melambangkan kehangatan hati warga Toba dalam menerima tamu.',
                'istilah_lokal' => 'Ombus-ombus / Mangombus: meniup-niup makanan panas agar hangatnya pas di lidah.',
            ],
            [
                'menu_match' => 'Kopi Tubruk Arabika Siborongborong',
                'legacy_title' => 'Kopi Tubruk Siborongborong: Sahabat Setia Sepiring Ombus-Ombus',
                'judul' => 'Kopi Tubruk Siborongborong: Sahabat Setia Sepiring Ombus-Ombus',
                'asal_usul' => 'Tumbuh subur di kebun-kebun warga Tapanuli Utara pada ketinggian 1.300 meter di atas permukaan laut sejak awal abad ke-20. Biji kopi disangrai sederhana di kuali tanah liat atau besi lalu ditumbuk kasar untuk diseduh air mendidih di kedai-kedai papan.',
                'waktu_sajian' => 'Diseduh mulai subuh pukul 05.30 WIB bagi para petani sebelum ke ladang, berlanjut hingga malam hari sebagai teman mengobrol di kedai kopi (lapo kopi).',
                'profil_rasa' => 'Rasanya pekat namun bersih tanpa rasa pahit gosong yang menusuk, dengan aroma cokelat gelap, sedikit karamel, dan keasaman buah yang halus, sangat serasi menemani manisnya gula aren pada Ombus-ombus.',
                'makna_adat' => 'Pahitnya seduhan kopi hitam berdampingan manisnya Ombus-ombus mencerminkan falsafah hidup Batak bahwa suka dan duka selalu berjalan beriringan dan dihadapi bersama dalam perbincangan meja kedai.',
                'istilah_lokal' => 'Lapo Kopi: kedai kopi tradisional tempat warga bertukar kabar dan membahas rencana desa.',
            ],
            [
                'menu_match' => 'V60 Manual Brew Arabika Lintong Blue Batak',
                'legacy_title' => 'Arabika Lintong Varietas Sigararutang: Emas Hijau Penopang Ekonomi Keluarga Toba',
                'judul' => 'Arabika Lintong Varietas Sigararutang: Emas Hijau Penopang Ekonomi Keluarga Toba',
                'asal_usul' => 'Dibudidayakan di tanah abu vulkanik subur lereng selatan Kaldera Toba (Lintong Nihuta dan Dolok Sanggul) pada ketinggian 1.400 mdpl. Petani lokal mengolahnya dengan teknik giling basah (wet-hulled) yang melahirkan warna biji hijau kebiruan khas kopi Lintong.',
                'waktu_sajian' => 'Dinikmati di pagi hari untuk menyalakan semangat atau di sore hari saat kabut mulai menyelimuti perbukitan Humbang Hasundutan, baik diseduh tubruk maupun manual brew V60.',
                'profil_rasa' => 'Memiliki kekentalan penuh (full body) yang lembut seperti sirup, dipadu catatan rasa cokelat pekat, rempah manis kayu manis, sentuhan herbal segar, dan keasaman jeruk yang rapi di akhir tegukan.',
                'makna_adat' => 'Varietas unggulannya dinamai "Sigararutang" (Si Pembayar Utang) oleh para petani karena buahnya yang lebat dan cepat dipanen mampu menyekolahkan anak-anak ke perantauan serta mencukupi biaya berbagai kewajiban adat keluarga.',
                'istilah_lokal' => 'Sigararutang: varietas kopi lokal Toba yang bermakna pembayar utang dan penopang martabat keluarga.',
            ],
            [
                'menu_match' => 'Teh Daun Kopi Tradisional (Kawa Daun Toba) & Pisang Goreng',
                'legacy_title' => 'Teh Daun Kopi & Pisang Kepok: Kearifan Tanpa Limbah Petani Humbang',
                'judul' => 'Teh Daun Kopi & Pisang Kepok: Kearifan Tanpa Limbah Petani Humbang',
                'asal_usul' => 'Pada masa lalu ketika seluruh biji kopi terbaik dijual petani ke saudagar pelabuhan, keluarga di kebun memanfaatkan pucuk daun kopi hasil pangkasan untuk disangrai di atas perapian kayu dan diseduh sebagai pengganti teh.',
                'waktu_sajian' => 'Paling nikmat diseduh di sore hari pukul 15.30 sampai 18.00 WIB atau malam sehabis hujan, ditemani pisang kepok goreng hangat di dapur kayu.',
                'profil_rasa' => 'Warnanya cokelat kemerahan bening dengan aroma daun asap yang menenangkan. Rasanya jauh lebih ringan dari kopi, sedikit sepat lembut seperti teh hitam berpadu manis alami gula aren dan aroma kayu bakar.',
                'makna_adat' => 'Tradisi menyeduh daun kopi mengajarkan nilai ketangguhan dan rasa syukur: tidak ada hasil bumi yang terbuang sia-sia bila diolah dengan akal budi dan kebersamaan keluarga.',
                'istilah_lokal' => 'Bulung Kopi: pucuk daun kopi pilihan yang diasapi dan diseduh hangat.',
            ],
            [
                'menu_match' => 'Kacang Sihobuk Sangrai Pasir Gunung (Kaleng Besar)',
                'legacy_title' => 'Kacang Sihobuk Sangrai Pasir: Buah Tangan Kebanggaan Lembah Silindung',
                'judul' => 'Kacang Sihobuk Sangrai Pasir: Buah Tangan Kebanggaan Lembah Silindung',
                'asal_usul' => 'Berawal pada tahun 1950-an di Desa Sihobuk, Tarutung, ketika para ibu menemukan cara unik menyangrai kacang tanah pilihan tanpa setetes minyak pun, melainkan menggunakan pasir hitam sungai yang bersih di dalam kuali tanah liat agar panas menyebar merata hingga ke inti kacang.',
                'waktu_sajian' => 'Disangrai setiap hari sejak pagi untuk camilan santai keluarga, pengisi toples tamu saat perayaan hari besar, dan buah tangan utama setiap kali seseorang melintasi Lembah Silindung.',
                'profil_rasa' => 'Kulit arinya bersih kecokelatan tanpa gosong, bijinya super renyah (tidak berminyak sama sekali) dengan rasa gurih asin manis yang meresap lembut hingga ke bagian dalam biji karena direndam bumbu dan dijemur lebih dulu sebelum disangrai.',
                'makna_adat' => 'Kacang Sihobuk telah menjelma menjadi "silua" (buah tangan tanda kasih) wajib yang dibawa pulang oleh pelancong maupun perantau saat mengunjungi sanak saudara di kota sebagai pengingat kampung halaman.',
                'istilah_lokal' => 'Silua: oleh-oleh atau hantaran tanda cinta kasih ketika bertamu; Marhobuk: bunyi gemeretak kacang saat diaduk dalam pasir panas.',
            ],
            [
                'menu_match' => 'Bandrek Jahe Merah Andaliman Tarutung',
                'legacy_title' => 'Bandrek Jahe Merah Andaliman: Penolak Angin Malam Lembah Tarutung',
                'judul' => 'Bandrek Jahe Merah Andaliman: Penolak Angin Malam Lembah Tarutung',
                'asal_usul' => 'Diracik masyarakat Lembah Silindung sebagai minuman penghangat malam dengan memadukan resep bandrek rempah Nusantara (jahe merah bakar, kayu manis, cengkeh, gula aren) bersama sedikit bulir andaliman pegunungan Toba.',
                'waktu_sajian' => 'Biasanya dimasak dan disajikan menjelang senja hingga larut malam saat udara lembah Tarutung turun dingin atau sehabis perjalanan ziarah dan wisata.',
                'profil_rasa' => 'Pedas hangat jahe merah langsung menjalar ke dada, dihaluskan manis gurih gula aren dan kayu manis, lalu ditutup sensasi semriwing segar khas andaliman di akhir tegukan.',
                'makna_adat' => 'Secangkir minuman hangat rempah kerap menemani obrolan malam para tetua dan anak muda di beranda rumah, menjaga kehangatan percakapan keluarga.',
                'istilah_lokal' => 'Las ni Daging: penghangat tubuh alami dari perpaduan rempah rimpang dan andaliman.',
            ],
            [
                'menu_match' => 'Ikan Pora-Pora Goreng Tepung Renyah Sambal Andaliman',
                'legacy_title' => 'Ikan Pora-Pora Danau Toba: Anugerah Perairan Dalam bagi Nelayan Parapat',
                'judul' => 'Ikan Pora-Pora Danau Toba: Anugerah Perairan Dalam bagi Nelayan Parapat',
                'asal_usul' => 'Ikan pora-pora adalah ikan mungil air tawar yang hidup berkelompok di perairan jernih Danau Toba. Sejak puluhan tahun lalu, nelayan Parapat menjaringnya di pagi buta lalu mengolahnya menjadi lauk harian dengan balutan tepung tipis berbumbu kunyit dan bawang putih.',
                'waktu_sajian' => 'Biasa dimasak untuk makan siang maupun makan malam keluarga di tepian danau, serta sering dijajakan dalam kemasan renyah di kawasan pelabuhan wisata Parapat.',
                'profil_rasa' => 'Sangat garing dan renyah saat digigit utuh dari kepala sampai ekor tanpa duri yang mengganggu, gurih asin ringan, dan makin menggugah selera bila dicocol sambal andaliman perasan jeruk nipis.',
                'makna_adat' => 'Ikan mungil yang selalu berenang berkelompok ini menjadi pengingat bagi warga pesisir bahwa rezeki yang tampak kecil sekalipun, bila dikumpulkan dengan tekun dan kebersamaan, cukup menghidupi seisi kampung.',
                'istilah_lokal' => 'Ihan Pora-pora: ikan kecil khas perairan Danau Toba yang gurih dimakan utuh.',
            ],
            [
                'menu_match' => 'Ikan Nila Bakar Bambu Sambal Tuktuk Aso-Aso',
                'legacy_title' => 'Sambal Tuktuk Ikan Aso-Aso: Seni Mengawetkan Rasa di Tepian Kaldera',
                'judul' => 'Sambal Tuktuk Ikan Aso-Aso: Seni Mengawetkan Rasa di Tepian Kaldera',
                'asal_usul' => 'Masyarakat Batak pesisir menemukan teknik mengawetkan ikan kecil (aso-aso) dengan menjemurnya di bawah matahari danau lalu menumbuknya (manuktuk) di batu giling bersama kemiri bakar, bawang merah, cabai, dan andaliman. Sambal awetan itu kemudian menjadi pendamping serasi ikan nila bakar segar.',
                'waktu_sajian' => 'Disajikan sebagai santap siang utama di rumah makan tepi danau atau sebagai sambal rumahan harian yang siap santap kapan saja, terutama saat cuaca angin kencang.',
                'profil_rasa' => 'Ikan nila bakarnya manis segar beraroma kunyit dan bara kayu, beradu dengan sambal tuktuk yang padat, gurih asin umami dari ikan aso-aso kering, serta pedas bergetar khas andaliman.',
                'makna_adat' => 'Kehadiran sambal awetan ini mencerminkan ketekunan dan kesiapan rumah tangga Batak dalam menjaga ketersediaan pangan keluarga menghadapi perubahan musim di danau.',
                'istilah_lokal' => 'Tuktuk / Manuktuk: menumbuk halus bahan sambal dengan anak batu di atas batu giling; Aso-aso: ikan kering suwir penguat rasa gurih.',
            ],
            [
                'menu_match' => 'Dali Ni Horbo (Tahu Susu Kerbau Masak Arsik)',
                'legacy_title' => 'Dali Ni Horbo: Keju Tradisional Susu Kerbau Warisan Leluhur Samosir',
                'judul' => 'Dali Ni Horbo: Keju Tradisional Susu Kerbau Warisan Leluhur Samosir',
                'asal_usul' => 'Dihasilkan oleh peternak kerbau di Pulau Samosir dan Toba sejak ratusan tahun silam. Tanpa bahan pengawet maupun rennet pabrikan, susu kerbau segar perah pagi direbus perlahan bersama perasan air nanas atau daun pepaya hingga menggumpal menjadi dadih putih selembut tahu sutra, lalu dimasak kembali dalam bumbu kuning arsik.',
                'waktu_sajian' => 'Diolah di pagi hari tak lama setelah susu kerbau diperah dan lazim disantap sebagai lauk istimewa saat makan pagi maupun makan siang, terutama untuk anak-anak, tetua keluarga, dan ibu yang baru melahirkan.',
                'profil_rasa' => 'Tekstur dadih susunya sangat lembut seperti puding tahu namun jauh lebih kaya lemak alami yang gurih dan bersih tanpa bau prengus. Ketika dimasak bumbu kuning arsik, bagian luarnya menyerap wangi kunyit, serai, dan getar ringan andaliman sementara bagian dalamnya tetap creamy gurih susu.',
                'makna_adat' => 'Dalam tradisi Batak, kerbau (horbo) adalah hewan paling berharga dan simbol kemakmuran tertinggi. Para peternak juga memegang aturan luhur: susu hanya boleh diperah dari induk kerbau yang anaknya sudah cukup besar makan rumput agar tidak mengambil hak hidup anak kerbau.',
                'istilah_lokal' => 'Dali: air susu; Horbo: kerbau; Bagot ni Horbo: susu kerbau murni.',
            ],
            [
                'menu_match' => 'Paket Tiga Rasa Sambal Pusaka (Tuktuk, Rias, & Andaliman Hijau)',
                'legacy_title' => 'Trio Sambal Pusaka Toba: Identitas Rasa Merica Batak (Zanthoxylum acanthopodium)',
                'judul' => 'Trio Sambal Pusaka Toba: Identitas Rasa Merica Batak (Zanthoxylum acanthopodium)',
                'asal_usul' => 'Tanaman andaliman (Zanthoxylum acanthopodium) tumbuh subur di tanah vulkanik sekeliling Danau Toba pada ketinggian 1.000 sampai 1.500 mdpl dan sangat sulit dibudidayakan di dataran rendah. Dari satu rempah endemik inilah lahir ragam sambal pusaka: Tuktuk yang gurih ikan, Rias yang asam wangi kecombrang, dan Sambal Andaliman Hijau yang segar tajam.',
                'waktu_sajian' => 'Diulek segar setiap menjelang jam makan siang dan makan malam di rumah maupun kedai, wajib hadir di meja makan agar lauk sederhana sekalipun terasa lengkap.',
                'profil_rasa' => 'Sambal Tuktuk memberi gurih kemiri dan ikan kering, Sambal Rias menghadirkan asam bunga segar yang membangkitkan nafsu makan, sementara Sambal Andaliman Hijau menonjolkan ledakan aroma jeruk hutan dengan sensasi kebas hangat yang bergetar lembut di bibir dan lidah.',
                'makna_adat' => 'Sensasi tegas namun hangat dari andaliman sering dimaknai sebagai cerminan watak masyarakat Batak: lugas dalam berkata-kata, bersemangat dalam bekerja, namun hangat dan jujur dalam persaudaraan.',
                'istilah_lokal' => 'Andaliman: merica hijau khas tanah Batak beraroma jeruk liar; Sihala: kecombrang; Batu Lilis: batu ulekan tradisional.',
            ],
        ];
    }

    /**
     * Cerita terkurasi untuk 8 Hidangan Khas Toba (tabel hidangan_pusaka).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function pusakaStories(): array
    {
        return [
            'Arsik Ikan Mas (Dekke Na Niarsik)' => [
                'asal_usul' => 'Berasal dari kata "marsik", yakni teknik memasak ikan mas utuh di atas bara perlahan hingga seluruh air kuah menyusut kering dan sari rempah meresap sampai ke tulang. Sejak berabad-abad lalu di sekeliling Danau Toba, ikan mas bersisik utuh dimasak beralaskan batang kecombrang (rias) dan kacang panjang agar kulitnya tidak hancur dan bentuk ikan tetap utuh saat disajikan.',
                'waktu_sajian_detail' => 'Selain menjadi sajian makan siang istimewa di rumah makan khas Toba, Arsik adalah hidangan wajib pada hampir seluruh upacara adat daur hidup masyarakat Batak: syukuran kehamilan (mangirdak), kelahiran anak, baptisan, pernikahan adat (ulaon unjuk), memasuki rumah baru, hingga acara penghormatan kepada orang tua.',
                'profil_rasa' => 'Daging ikan masnya lembut manis, sisiknya lunak meresap bumbu kuning pekat dari kunyit, kemiri, dan lengkuas. Saat disantap, terasa paduan asam wangi dari kecombrang dan asam gelugur, manis renyah lokio (bawang Batak), lalu ditutup getar pedas hangat andaliman yang tahan lama di lidah.',
                'makna_adat' => 'Dalam tatanan Dalihan Na Tolu, Arsik disebut Dekke Sitiotio (ikan kejernihan berkat) atau Dekke Simudur-udur. Pihak Hula-hula menyerahkannya kepada pihak Boru dalam keadaan utuh dari kepala hingga ekor dan berjajar menghadap penerima sebagai doa agar kehidupan, keturunan, serta rezeki keluarga berjalan lurus searah menuju kemakmuran.',
                'istilah_lokal' => 'Dekke Sitiotio: ikan mas simbol kejernihan berkat; Siala / Rias: batang dan bunga kecombrang; Marsik: menyusutkan air bumbu hingga kering; Lokio: bawang Batak.',
                'anatomi_rempah' => [
                    ['nama' => 'Andaliman Hijau', 'peran' => 'Inti getar rasa khas Toba', 'rasa' => 'Getir hangat beraroma jeruk liar yang memberi sensasi kebas lembut di ujung lidah.', 'adat' => 'Penanda keaslian masakan pegunungan Kaldera Toba yang tidak dapat digantikan merica biasa.'],
                    ['nama' => 'Asam Siala (Kecombrang)', 'peran' => 'Penetral aroma air tawar & pengalas panci', 'rasa' => 'Asam bunga segar yang harum dan ringan.', 'adat' => 'Batang siala disusun di dasar belanga agar ikan tetap utuh tidak hancur saat diserahkan secara adat.'],
                    ['nama' => 'Bawang Batak (Lokio)', 'peran' => 'Pengikat gurih manis alami', 'rasa' => 'Harum renyah mirip kucai umbi kecil.', 'adat' => 'Diselipkan di dalam perut ikan bersama bumbu halus sebagai lambang kelengkapan isi rumah tangga.'],
                    ['nama' => 'Ikan Mas Utuh Bersisik', 'peran' => 'Bahan utama sajian kehormatan', 'rasa' => 'Daging manis lembut dengan sisik lunak yang menyerap bumbu kuning.', 'adat' => 'Wajib disajikan utuh tanpa dipotong saat acara adat sebagai simbol keutuhan berkat.'],
                ],
            ],
            'Dekke Naniura' => [
                'asal_usul' => 'Dahulu kala di Pulau Samosir dan tepian Danau Toba, Dekke Naniura merupakan hidangan eksklusif yang hanya diracik oleh juru masak kerajaan untuk para raja Batak. Tanpa sentuhan api sedikit pun, ikan mas segar difillet bersih lalu dimatangkan secara alami melalui rendaman air perasan jeruk asam jungga (unte jungga) selama beberapa jam.',
                'waktu_sajian_detail' => 'Karena proses perendaman membutuhkan waktu 3 hingga 4 jam sejak pagi, Naniura umumnya dihidangkan mulai pukul 11.30 sampai jam makan siang, terutama saat menjamu tamu agung, kerabat yang pulang dari perantauan, atau pertemuan penting tetua adat.',
                'profil_rasa' => 'Asam sitrat pekat dari unte jungga membuat daging ikan berubah padat, kenyal, dan bebas bau amis. Saat digigit, kesegaran asam jeruk purutnya menyatu dengan lumuran saus kuning kental dari kemiri dan kacang sangrai yang gurih legit, disusul hangat bergetar andaliman dan kunyit bakar.',
                'makna_adat' => 'Naniura melambangkan kemurnian niat, kejujuran, dan kesabaran tingkat tinggi. Memberikan sajian yang diolah dengan teliti dan penuh ketenangan ini merupakan wujud penghormatan tertinggi dari tuan rumah kepada tamu yang dimuliakan.',
                'istilah_lokal' => 'Na Niura: ikan yang dimatangkan dengan sari asam tanpa api; Unte Jungga: jeruk asam endemik tanah Batak berukuran besar berkulit tebal.',
                'anatomi_rempah' => [
                    ['nama' => 'Unte Jungga (Asam Jungga)', 'peran' => 'Pematang alami serat ikan', 'rasa' => 'Asam tajam segar dengan wangi kulit jeruk pekat.', 'adat' => 'Tidak boleh diganti cuka makan buatan bila ingin mempertahankan sebutan Naniura pusaka.'],
                    ['nama' => 'Kemiri & Kacang Tanah Sangrai', 'peran' => 'Lapisan saus kental keemasan', 'rasa' => 'Gurih legit yang menyeimbangkan asam jungga.', 'adat' => 'Disangrai tanpa minyak lalu ditumbuk halus hingga mengeluarkan minyak alaminya sendiri.'],
                    ['nama' => 'Andaliman & Kunyit Bakar', 'peran' => 'Pembangkit hangat dan warna kuning raja', 'rasa' => 'Pedas getir berpadu hangat rempah panggang.', 'adat' => 'Warna kuning keemasan menandakan hidangan sukacita dan kemuliaan meja adat.'],
                ],
            ],
            'Mie Gomak Kuah Andaliman' => [
                'asal_usul' => 'Tumbuh dari tradisi sarapan para pedagang dan petani di Pasar Onan Balige, Porsea, dan Siborongborong sejak pertengahan abad ke-20. Disebut "gomak" karena pedagang menjumput segenggam mie lidi rebus langsung ke dalam mangkuk lalu mengguyurnya dengan kuah santan kunyit panas dari kuali kayu.',
                'waktu_sajian_detail' => 'Paling ramai dimasak dan disantap pada pagi hari (pukul 06.00 hingga 10.30 WIB), terutama saat hari pasar pekan (onan) berlangsung untuk menghangatkan badan di tengah kabut dingin Danau Toba.',
                'profil_rasa' => 'Batang mie lidinya kenyal padat dan tidak gampang lembek. Kuah santan kuningnya gurih lembut dengan potongan labu siam manis, wangi serai dan bunga kecombrang, serta getar pedas hangat andaliman yang ramah untuk sarapan pagi.',
                'makna_adat' => 'Menjadi sajian pengikat keakraban lintas marga di meja panjang kedai pasar. Warga desa, petani, dan pelancong duduk sejajar menikmati kehangatan yang sama sebelum memulai aktivitas hari itu.',
                'istilah_lokal' => 'Gomak: mengambil segenggam mie langsung ke mangkuk; Mie Lidi: mie tebal lurus khas Toba.',
                'anatomi_rempah' => [
                    ['nama' => 'Mie Lidi Tepung Terigu', 'peran' => 'Sumber tenaga pagi hari', 'rasa' => 'Kenyal padat dan tidak menyerap kuah berlebihan.', 'adat' => 'Direbus terpisah lalu ditiriskan di keranjang bambu besar sebelum diracik per porsi.'],
                    ['nama' => 'Santan Kunyit & Labu Siam', 'peran' => 'Kuah gurih penghangat tubuh', 'rasa' => 'Gurih lembut dengan manis alami irisan labu siam.', 'adat' => 'Dimasak di atas tungku kayu agar aroma santannya tetap harum sepanjang pagi.'],
                    ['nama' => 'Ulekan Andaliman & Serai', 'peran' => 'Sentuhan segar pembuka selera', 'rasa' => 'Hangat bergetar ringan, ramah bagi penikmat pemula.', 'adat' => 'Takaran andaliman pada Mie Gomak dibuat seimbang agar nyaman disantap saat perut kosong di pagi hari.'],
                ],
            ],
            'Ombus-Ombus & Lappet Tepung Beras' => [
                'asal_usul' => 'Ombus-ombus dipopulerkan di Siborongborong sekitar era 1940-an sebagai kudapan panas penghangat penumpang bus malam dataran tinggi, sementara Lapet adalah kue limas daun pisang yang telah lama dibuat dari beras panen baru di lembah Porsea dan Toba.',
                'waktu_sajian_detail' => 'Dimasak pagi dan sore hari sebagai teman minum kopi atau teh, selalu hadir saat tamu berkunjung ke rumah, acara keluarga, hingga hantaran wajib pengantin pada prosesi adat pernikahan.',
                'profil_rasa' => 'Tekstur tepung beras tumbuk dan parutan kelapa mudanya lembut gurih beraroma daun pisang kukus. Di tengahnya tersimpan lelehan gula aren hangat manis karamel yang membuat penikmatnya meniup-niup (mangombus) sebelum menggigit.',
                'makna_adat' => 'Bentuk limas daun pisang yang mengerucut ke satu titik di atas melambangkan bersatunya doa keluarga menghadap Tuhan (Mulajadi Nabolon), serta menjadi bagian penting hantaran silaturahmi adat (paulak une).',
                'istilah_lokal' => 'Mangombus: meniup makanan panas sebelum dimakan; Lappet: kue kerucut daun pisang isi gula merah; Paulak Une: kunjungan resmi pengantin ke rumah orang tua.',
                'anatomi_rempah' => [
                    ['nama' => 'Tepung Beras Tumbuk & Kelapa Parut', 'peran' => 'Adonan luar yang lembut dan gurih', 'rasa' => 'Gurih beras segar dengan tekstur butiran kelapa muda.', 'adat' => 'Melambangkan hasil panen sawah dan kebun yang bersih.'],
                    ['nama' => 'Inti Gula Aren Cair', 'peran' => 'Kejutan rasa manis di tengah', 'rasa' => 'Manis karamel hangat saat digigit selagi panas.', 'adat' => 'Makna filosofis bahwa kebaikan sejati tersimpan di dalam hati, bukan dipamerkan di luar.'],
                    ['nama' => 'Bungkus Daun Pisang Layu Api', 'peran' => 'Pembungkus alami pengunci aroma', 'rasa' => 'Memberi wangi daun kukus yang khas bersanding kopi Lintong.', 'adat' => 'Dilipat rapat membentuk limas atau kerucut rapi tanpa lidi penyemat.'],
                ],
            ],
            'Dali Ni Horbo (Keju Susu Kerbau Samosir)' => [
                'asal_usul' => 'Warisan berharga peternak kerbau di Pulau Samosir dan Toba selama ratusan tahun. Tanpa bahan pengental sintetis, susu kerbau segar perah pagi direbus perlahan bersama sari buah nanas atau air daun pepaya muda hingga menggumpal alami menjadi dadih putih lembut.',
                'waktu_sajian_detail' => 'Diolah di pagi hari tak lama setelah susu diperah dan biasa disajikan untuk makan pagi maupun makan siang sebagai lauk istimewa atau dimasak dengan bumbu kuning arsik.',
                'profil_rasa' => 'Teksturnya lembut sehalus tahu sutra atau puding susu, kaya rasa gurih alami yang bersih tanpa bau prengus. Bila dimasak bumbu arsik, rasa creamy susunya berpadu memikat dengan kunyit dan getar ringan andaliman.',
                'makna_adat' => 'Kerbau (horbo) adalah lambang kemakmuran tertinggi dalam adat Batak. Peternak menjaga aturan etis: susu hanya boleh diperah dari induk kerbau yang anaknya sudah cukup besar menyusu agar tidak merampas hak anak kerbau.',
                'istilah_lokal' => 'Dali: susu; Horbo: kerbau; Bagot ni Horbo: susu kerbau perah murni.',
                'anatomi_rempah' => [
                    ['nama' => 'Susu Kerbau Perah Pagi', 'peran' => 'Bahan tunggal pembentuk dadih', 'rasa' => 'Sangat gurih, lembut seperti puding tahu tanpa bau amis.', 'adat' => 'Hanya diperah dari induk kerbau yang anaknya sudah cukup umur menyusu agar tidak merampas hak anak kerbau.'],
                    ['nama' => 'Sari Nanas atau Pepaya Muda', 'peran' => 'Penggumpal nabati tradisional', 'rasa' => 'Memberi jejak segar sangat tipis tanpa rasa asam berlebih.', 'adat' => 'Bukti kearifan pangan lokal memanfaatkan enzim tumbuhan sekitar pekarangan.'],
                ],
            ],
            'Sambal Tuktuk Ikan Aso-Aso' => [
                'asal_usul' => 'Lahir dari kearifan rumah tangga Batak yang mengeringkan ikan kecil (aso-aso) di terik matahari danau, lalu menumbuknya (manuktuk) di batu giling bersama kemiri bakar, bawang merah, cabai rawit, dan andaliman segar menjadi sambal padat yang awet.',
                'waktu_sajian_detail' => 'Disajikan setiap waktu makan siang dan malam sebagai lauk maupun pendamping wajib ikan bakar dan sayur daun ubi tumbuk.',
                'profil_rasa' => 'Padat, gurih mendalam dari kemiri sangrai dan suwiran ikan aso-aso, disusul sengatan pedas cabai kampung dan getar wangi jeruk hutan dari andaliman yang langsung membangkitkan selera makan.',
                'makna_adat' => 'Sambal ini melambangkan ketekunan dapur keluarga dan kesiapsiagaan warga danau menyimpan cadangan lauk lezat saat musim angin kencang tiba.',
                'istilah_lokal' => 'Manuktuk: menumbuk halus dengan anak batu; Aso-aso: ikan kembung kering suwir penguat rasa umami.',
                'anatomi_rempah' => [
                    ['nama' => 'Andaliman & Cabai Rawit Kampung', 'peran' => 'Sengatan pedas dan getar jeruk hutan', 'rasa' => 'Pedas menyengat disusul sensasi dingin bergetar di bibir.', 'adat' => 'Ditumbuk terakhir agar minyak atsiri andaliman tidak menguap.'],
                    ['nama' => 'Kemiri Sangrai & Ikan Aso-Aso', 'peran' => 'Penyeimbang gurih dan tekstur', 'rasa' => 'Gurih asap kacang dan asin gurih ikan kering.', 'adat' => 'Membuat sambal tetap nikmat disantap hanya dengan nasi hangat dan rebusan daun singkong.'],
                ],
            ],
            'Kopi Arabika Lintong & Bandrek Andaliman' => [
                'asal_usul' => 'Kopi Arabika ditanam di tanah abu vulkanik kaldera Toba di Lintong Nihuta dan Dolok Sanggul pada ketinggian 1.400 mdpl sejak abad ke-19, sementara Bandrek Andaliman diracik di lembah Tarutung untuk melawan dinginnya angin malam pegunungan.',
                'waktu_sajian_detail' => 'Kopi Lintong dinikmati dari subuh hingga sore hari di kedai papan maupun roastery tebing kaldera, sedangkan Bandrek Jahe Merah Andaliman paling dicari pada sore hingga larut malam saat kabut turun.',
                'profil_rasa' => 'Arabika Lintong bertekstur kental penuh dengan jejak cokelat gelap, rempah manis, dan asam buah yang bersih; sedangkan Bandrek Andaliman menghadirkan hangat pedas jahe merah, manis gula aren, dan semriwing jeruk liar andaliman.',
                'makna_adat' => 'Secangkir kopi atau minuman hangat adalah pembuka percakapan (marhata) yang mencairkan suasana. Varietas kopi "Sigararutang" bahkan dihormati karena panennya menopang biaya sekolah anak dan adat keluarga petani.',
                'istilah_lokal' => 'Sigararutang: varietas kopi lokal bermakna pembayar utang; Marhata: berbincang atau bermusyawarah secara akrab.',
                'anatomi_rempah' => [
                    ['nama' => 'Arabika Vulkanik Lintong', 'peran' => 'Karakter rasa tanah tinggi Toba', 'rasa' => 'Kekentalan penuh dengan jejak cokelat gelap, rempah manis, dan asam bersih.', 'adat' => 'Kebanggaan hasil bumi lereng selatan Danau Toba.'],
                    ['nama' => 'Jahe Merah & Sedikit Andaliman', 'peran' => 'Variasi seduhan hangat sore', 'rasa' => 'Hangat di tenggorokan dengan wangi jeruk rempah tipis.', 'adat' => 'Disajikan saat udara sore kaldera turun drastis.'],
                ],
            ],
            'Panggang & Saksang Rempah Gongseng (Adat Non-Halal)' => [
                'asal_usul' => 'Sajian daging tradisi yang dimasak secara gotong royong dalam kuali besar oleh para parhobas di perhelatan besar masyarakat Batak non-muslim, memadukan teknik panggang arang serta kuah pekat dari kelapa parut sangrai tumbuk (kelapa gongseng).',
                'waktu_sajian_detail' => 'Secara adat selalu dimasak sejak dini hari pada pesta pernikahan, syukuran marga, atau perayaan adat besar, dan sehari-hari dihidangkan untuk santap siang serta malam di rumah makan adat non-halal.',
                'profil_rasa' => 'Sangat gurih, pekat, dan kaya aroma panggangan kelapa gongseng, serai, ketumbar, daun jeruk purut, serta pedas bergetar andaliman yang kuat; atau kulit panggang renyah beraroma asap bila disajikan dengan sambal rias.',
                'makna_adat' => 'Dalam upacara adat, daging pesta dibagi mengikuti aturan jambar (hak bagian menurut kedudukan Hula-hula, Dongan Tubu, dan Boru dalam Dalihan Na Tolu) sebagai wujud keadilan dan kehormatan kekerabatan.',
                'istilah_lokal' => 'Jambar: bagian hak daging dalam tatanan adat; Parhobas: juru masak pesta adat; Gongseng: kelapa sangrai tumbuk.',
                'anatomi_rempah' => [
                    ['nama' => 'Kelapa Gongseng Tumbuk', 'peran' => 'Pengental kuah rempah pekat', 'rasa' => 'Gurih panggangan kacang kelapa yang dalam.', 'adat' => 'Ciri pembeda utama olahan pesta Toba dibanding gulai santan cair.'],
                    ['nama' => 'Andaliman, Ketumbar, & Serai', 'peran' => 'Aroma rempah tajam berlapis', 'rasa' => 'Hangat kuat dan berempah padat.', 'adat' => 'Diberi label Non-Halal secara terbuka untuk menghormati keberagaman pengunjung Danau Toba.'],
                ],
            ],
        ];
    }

    /**
     * Kamus cerita hidangan tambahan khas Danau Toba / Tanah Batak untuk menu yang dibuat langsung di toko.
     *
     * @return array<int, array<string, string>>
     */
    public static function extraDishTemplates(): array
    {
        return [
            [
                'keywords' => ['napinadar', 'manuk napinadar'],
                'judul' => 'Manuk Napinadar: Ayam Kampung Panggang Bersaus Kemiri & Andaliman',
                'asal_usul' => 'Warisan kuliner sakral dari pedalaman Tapanuli Utara dan Toba. Ayam kampung yang telah dipanggang di atas bara arang dilumuri saus kental dari bumbu halus bawang putih, jahe, asam, kemiri sangrai, dan andaliman segar.',
                'waktu_sajian' => 'Secara tradisi dimasak pada acara syukuran keluarga, doa pemberangkatan anak ke perantauan, atau penyambutan tamu yang sangat dihormati.',
                'profil_rasa' => 'Daging ayam kampungnya kenyal gurih dengan wangi asap arang yang kuat, dibalut saus kental nan gurih, asam segar tipis, dan getar hangat andaliman yang meresap sampai ke tulang.',
                'makna_adat' => 'Dalam adat Batak, menyantap Manuk Napinadar disertai doa restu agar penerima memperoleh kekuatan batin, keteguhan semangat (togu ni tondi), dan keberhasilan di tempat tujuan.',
                'istilah_lokal' => 'Manuk: ayam; Pinadar / Napinadar: ayam panggang yang dibaluri saus rempah kental tradisional.',
            ],
            [
                'keywords' => ['bpk', 'babi panggang karo'],
                'judul' => 'Babi Panggang Karo (BPK): Bara Arang Kopi & Daun Ubi Sop Kaldu',
                'asal_usul' => 'Lahir dari tradisi kuliner dataran tinggi Karo di bibir utara Danau Toba (Merek dan Tongging). Daging dipilih dan dimarinasi kecap serta rempah sebelum dipanggang perlahan di atas bara kayu kopi agar lemaknya menetes dan kulitnya renyah.',
                'waktu_sajian' => 'Biasa dipanggang mulai menjelang siang sampai malam hari di kedai khas dataran tinggi yang berhawa sejuk maupun saat pesta syukuran keluarga.',
                'profil_rasa' => 'Perpaduan daging panggang beraroma asap renyah, siraman sambal andaliman segar yang pedas bergetar, dan tegukan kuah sop tulang hangat berbumbu daun bawang.',
                'makna_adat' => 'Menjadi hidangan pengikat kebersamaan di meja panjang kedai, melambangkan kehangatan tuan rumah dataran tinggi dalam menjamu kerabat dan pelancong.',
                'istilah_lokal' => 'Kidu / BPK: sajian panggang arang khas Karo di sisi utara Kaldera Danau Toba.',
            ],
            [
                'keywords' => ['tanggotanggo', 'tanggo-tanggo', 'tanggo'],
                'judul' => 'Tanggo-Tanggo: Potongan Daging Rempah Kuah Pekat Khas Lapo',
                'asal_usul' => 'Sering disandingkan dengan Saksang dalam khazanah lapo tradisional Batak. Kata "tanggo" merujuk pada potongan daging berbentuk dadu berukuran lebih besar sehingga teksturnya lebih mantap digigit dibanding cincangan halus.',
                'waktu_sajian' => 'Biasanya dimasak pada pagi hingga siang hari untuk sajian utama lapo dan acara kumpul keluarga besar.',
                'profil_rasa' => 'Kuahnya kental berempah serai, lengkuas, ketumbar, serta andaliman, membungkus potongan daging empuk yang gurih dan meninggalkan rasa hangat di tenggorokan.',
                'makna_adat' => 'Menjadi sajian kebersamaan yang menyertai percakapan panjang anggota keluarga dan sahabat saat bertukar kabar.',
                'istilah_lokal' => 'Tanggo: potongan daging berukuran mantap dan utuh per gigitan.',
            ],
            [
                'keywords' => ['itak gurgur', 'itak'],
                'judul' => 'Itak Gurgur: Tepung Beras Merah Kukus Pemantik Semangat Hidup',
                'asal_usul' => 'Salah satu panganan adat paling tua dalam tradisi Batak yang dibuat dari tepung beras tumbuk, kelapa parut, dan gula aren. Adonannya dikepal atau ditabur hangat tanpa minyak.',
                'waktu_sajian' => 'Biasa dibuat pada upacara syukuran keluarga, penyambutan kelahiran, maupun selamatan rumah baru sebagai sajian pembuka doa.',
                'profil_rasa' => 'Wangi tepung beras segar berpadu gurih parutan kelapa dan manis lembut gula merah aren, memberi sensasi hangat dan mengenyangkan.',
                'makna_adat' => 'Kata "gurgur" bermakna membara atau berkobar; sajian ini melambangkan doa agar semangat hidup, rezeki, dan kesehatan keluarga selalu menyala terang.',
                'istilah_lokal' => 'Gurgur: menyala atau berkobar semangatnya; Itak: tepung beras tradisional untuk kue adat.',
            ],
            [
                'keywords' => ['tipa-tipa', 'tipatipa'],
                'judul' => 'Tipa-Tipa: Emping Padi Muda Sangrai Khas Pesisir Danau Toba',
                'asal_usul' => 'Berasal dari kebiasaan petani di pesisir Danau Toba (terutama kawasan Balige dan Porsea) yang memanen bulir padi muda saat masih berisi susu, merendamnya, menyangrai sebentar, lalu menumbuknya pipih menjadi emping renyah.',
                'waktu_sajian' => 'Hanya dibuat saat musim panen padi muda tiba dan dinikmati sore hari bersama kelapa parut segar serta gula merah atau sebagai camilan ringan.',
                'profil_rasa' => 'Teksturnya unik: renyah sekaligus kenyal ringan, beraroma padi baru yang wangi alami, makin gurih saat dicampur parutan kelapa dan manis gula aren.',
                'makna_adat' => 'Melambangkan rasa syukur petani atas awal musim panen sekaligus keceriaan masyarakat huta menyambut hasil sawah pertama.',
                'istilah_lokal' => 'Tipa-tipa: padi muda sangrai yang ditumbuk pipih menjadi emping khas Toba.',
            ],
            [
                'keywords' => ['martabe', 'markisa'],
                'judul' => 'Jus Martabe: Perpaduan Segar Markisa & Terung Belanda Dataran Tinggi',
                'asal_usul' => 'Lahir dari melimpahnya buah markisa (marquisa) dan terung belanda (tamarillo) yang tumbuh subur di tanah vulkanik berudara sejuk sekitar Danau Toba hingga Berastagi.',
                'waktu_sajian' => 'Disediakan sepanjang hari di rumah makan dan kedai sebagai minuman penyegar setelah menyantap hidangan kaya andaliman dan rempah.',
                'profil_rasa' => 'Berwarna jingga kemerahan cerah dengan rasa asam manis tropis yang segar: asam harum markisa berpadu manis lembut dan aroma unik terung belanda.',
                'makna_adat' => 'Menunjukkan kekayaan buah kebun lereng pegunungan Sumatera Utara yang melengkapi tradisi jamuan makan bersama.',
                'istilah_lokal' => 'Martabe: singkatan populer dari Markisa dan Terung Belanda.',
            ],
            [
                'keywords' => ['ikan mas bakar', 'nila bakar', 'ikan bakar'],
                'judul' => 'Ikan Bakar Danau Toba: Segarnya Tangkapan Keramba dengan Sambal Andaliman',
                'asal_usul' => 'Ikan nila dan ikan mas dari perairan jernih Danau Toba dibersihkan, diolesi bumbu kunyit kemiri, lalu dibakar di atas bara arang hingga kulitnya harum.',
                'waktu_sajian' => 'Dimasak segar sesuai pesanan dari siang hingga malam hari di rumah makan tepi danau dan warung pinggir pantai Toba.',
                'profil_rasa' => 'Daging ikannya manis alami dan tidak berbau tanah karena berasal dari air danau yang dingin, berpadu kulit bakar renyah serta cocolan sambal andaliman atau kecap cabai.',
                'makna_adat' => 'Di tepian Danau Toba, ikan segar merupakan simbol kemurahan alam dan keramahan dalam menjamu tamu yang datang berkunjung.',
                'istilah_lokal' => 'Dekke: sebutan umum bagi ikan dalam bahasa Batak Toba.',
            ],
        ];
    }

    /**
     * Cari cerita yang cocok berdasarkan judul cerita lama atau nama menu di suatu kedai.
     *
     * @return array<string, mixed>|null
     */
    public static function findStoryForMenu(string $menuName, ?string $existingTitle = null): ?array
    {
        $menuLower = mb_strtolower(trim($menuName));
        $titleLower = mb_strtolower(trim((string) $existingTitle));

        foreach (self::menuStories() as $story) {
            $matchLower = mb_strtolower($story['menu_match']);
            $legacyLower = mb_strtolower($story['legacy_title']);
            if ($titleLower !== '' && ($titleLower === $legacyLower || str_contains($titleLower, $matchLower))) {
                return $story;
            }
            if ($menuLower !== '' && (str_contains($menuLower, $matchLower) || str_contains($matchLower, $menuLower))) {
                return $story;
            }
        }

        $haystack = trim($menuLower . ' ' . $titleLower);

        foreach (self::extraDishTemplates() as $template) {
            foreach ($template['keywords'] as $kw) {
                if (str_contains($haystack, $kw)) {
                    return $template;
                }
            }
        }

        $keywordFallbacks = [
            'mie gomak' => 'Mie Gomak Kuah Santan Andaliman',
            'lontong' => 'Lontong Sayur Labu Siam Kuah Gomak',
            'naniura' => 'Dekke Naniura Ikan Mas Asam Jungga',
            'tombur' => 'Ikan Mas Tombur Andaliman Pangururan',
            'asam siala' => 'Sup Ikan Toba Asam Siala (Naniarsik Kuah)',
            'arsik' => 'Dekke Na Niarsik Ikan Mas Adat Utuh',
            'daun ubi' => 'Sayur Daun Ubi Tumbuk Rimbang Santan',
            'bulung gadong' => 'Sayur Daun Ubi Tumbuk Rimbang Santan',
            'saksang' => 'Saksang & Lomok-Lomok Rempah Andaliman',
            'lomok' => 'Saksang & Lomok-Lomok Rempah Andaliman',
            'panggang' => 'Panggang Karo-Toba Sambal Rias Andaliman',
            'lapet' => 'Lapet Bulung Pisang Gula Aren (Isi 5)',
            'lappet' => 'Lapet Bulung Pisang Gula Aren (Isi 5)',
            'pohul' => 'Pohul-Pohul Tepung Beras Kepal Adat',
            'sasagun' => 'Sasagun Kelapa Gongseng Gula Merah',
            'ombus' => 'Ombus-Ombus Panas Gula Merah (Seporsi 5 Buah)',
            'teh daun kopi' => 'Teh Daun Kopi Tradisional (Kawa Daun Toba) & Pisang Goreng',
            'kawa daun' => 'Teh Daun Kopi Tradisional (Kawa Daun Toba) & Pisang Goreng',
            'kopi tubruk' => 'Kopi Tubruk Arabika Siborongborong',
            'lintong' => 'V60 Manual Brew Arabika Lintong Blue Batak',
            'kopi' => 'V60 Manual Brew Arabika Lintong Blue Batak',
            'sihobuk' => 'Kacang Sihobuk Sangrai Pasir Gunung (Kaleng Besar)',
            'bandrek' => 'Bandrek Jahe Merah Andaliman Tarutung',
            'pora-pora' => 'Ikan Pora-Pora Goreng Tepung Renyah Sambal Andaliman',
            'sambal tuktuk' => 'Ikan Nila Bakar Bambu Sambal Tuktuk Aso-Aso',
            'tuktuk' => 'Ikan Nila Bakar Bambu Sambal Tuktuk Aso-Aso',
            'dali ni horbo' => 'Dali Ni Horbo (Tahu Susu Kerbau Masak Arsik)',
            'dali' => 'Dali Ni Horbo (Tahu Susu Kerbau Masak Arsik)',
            'sambal' => 'Paket Tiga Rasa Sambal Pusaka (Tuktuk, Rias, & Andaliman Hijau)',
        ];

        foreach ($keywordFallbacks as $kw => $targetMenu) {
            if (str_contains($haystack, $kw)) {
                foreach (self::menuStories() as $story) {
                    if ($story['menu_match'] === $targetMenu) {
                        return $story;
                    }
                }
            }
        }

        return null;
    }
}
