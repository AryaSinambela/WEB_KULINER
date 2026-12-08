<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    PusakaController,
    JelajahController,
    PetaController,
    DestinasiController,
    KomunitasController,
    KontribusiController,
    HalamanController,
    AuthController,
    RegisterController,
    PasswordResetController,
    UlasanController,
    ItineraryController,
    ProfilController,
    NotifikasiController
};
use App\Http\Controllers\Admin;

// Halaman publik & eksplorasi interaktif
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rekomendasi-cerita', [HomeController::class, 'rekomendasiCerita'])->name('home.rekomendasi');
Route::post('/media/lengkapi-otomatis', [HomeController::class, 'lengkapiFotoOtomatis'])->name('media.lengkapi');
Route::get('/pusaka', [PusakaController::class, 'index'])->name('pusaka.index');
Route::get('/pusaka/{slug}', [PusakaController::class, 'show'])->name('pusaka.show');
Route::get('/jelajah', [JelajahController::class, 'index'])->name('jelajah');
Route::get('/peta', [PetaController::class, 'index'])->name('peta');
Route::get('/peta/data', [PetaController::class, 'data'])->name('peta.data');
Route::get('/destinasi/{destinasi}', [DestinasiController::class, 'show'])->name('destinasi.show');
Route::get('/destinasi/{destinasi}/rute', [DestinasiController::class, 'rute'])->name('destinasi.rute');
Route::get('/komunitas', [KomunitasController::class, 'index'])->name('komunitas.index');
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/rencana', [ItineraryController::class, 'index'])->name('itinerary.index');
Route::get('/rencana/{itinerary}', [ItineraryController::class, 'show'])
    ->whereNumber('itinerary')
    ->name('itinerary.show');

// Autentikasi pengguna
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthController::class, 'store']);
    Route::get('/lupa-sandi', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('/atur-sandi/{token}', [PasswordResetController::class, 'form'])->name('password.reset');
    Route::post('/atur-sandi', [PasswordResetController::class, 'update'])->name('password.update');
    Route::get('/daftar', [RegisterController::class, 'peran'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'simpanPeran'])->name('register.peran');
    Route::get('/daftar/akun', [RegisterController::class, 'akun'])->name('register.akun');
    Route::post('/daftar/akun', [RegisterController::class, 'store'])->name('register.store');
});

// Fitur interaktif pengguna terautentikasi
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/daftar/verifikasi', [RegisterController::class, 'verifikasi'])->name('register.verifikasi');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    // Paspor Jejak Rasa
    Route::post('/pusaka/{pusaka}/jejak', [PusakaController::class, 'simpanJejak'])->name('pusaka.jejak');
    Route::delete('/pusaka/{pusaka}/jejak', [PusakaController::class, 'hapusJejak'])->name('pusaka.jejak.destroy');

    // Komunitas: Tanya Warga Lokal & Jurnal Cerita
    Route::post('/komunitas/tanya', [KomunitasController::class, 'storeTanya'])->name('komunitas.tanya.store');
    Route::put('/komunitas/tanya/{tanya}', [KomunitasController::class, 'updateTanya'])->name('komunitas.tanya.update');
    Route::delete('/komunitas/tanya/{tanya}', [KomunitasController::class, 'destroyTanya'])->name('komunitas.tanya.destroy');
    Route::post('/komunitas/tanya/{tanya}/jawab', [KomunitasController::class, 'storeJawaban'])->name('komunitas.jawab.store');
    Route::post('/komunitas/jawaban/{jawaban}/vote', [KomunitasController::class, 'toggleVote'])->name('komunitas.jawab.vote');
    Route::patch('/komunitas/jawaban/{jawaban}/terbaik', [KomunitasController::class, 'markTerbaik'])->name('komunitas.jawab.terbaik');

    Route::post('/komunitas/cerita', [KomunitasController::class, 'storeCerita'])->name('komunitas.cerita.store');
    Route::put('/komunitas/cerita/{cerita}', [KomunitasController::class, 'updateCerita'])->name('komunitas.cerita.update');
    Route::delete('/komunitas/cerita/{cerita}', [KomunitasController::class, 'destroyCerita'])->name('komunitas.cerita.destroy');
    Route::post('/komunitas/cerita/{cerita}/suka', [KomunitasController::class, 'sukaCerita'])->name('komunitas.cerita.suka');

    // Kontribusi Komunitas, Wiki-Edit, & Laporan Kondisi Lapangan
    Route::get('/kontribusi', [KontribusiController::class, 'index'])->name('kontribusi.index');
    Route::post('/kontribusi', [KontribusiController::class, 'store'])->name('kontribusi.store');
    Route::get('/kontribusi/{usulan}/edit', [KontribusiController::class, 'edit'])->name('kontribusi.edit');
    Route::put('/kontribusi/{usulan}', [KontribusiController::class, 'update'])->name('kontribusi.update');
    Route::delete('/kontribusi/{usulan}', [KontribusiController::class, 'destroy'])->name('kontribusi.destroy');
    Route::post('/kontribusi/{usulan}/dukung', [KontribusiController::class, 'dukung'])->name('kontribusi.dukung');
    Route::post('/destinasi/{destinasi}/kabar', [KontribusiController::class, 'laporKabarLapangan'])->name('destinasi.kabar');

    // Ulasan, balasan diskusi, & reaksi
    Route::get('/destinasi/{destinasi}/ulasan/baru', [UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/destinasi/{destinasi}/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/ulasan/{ulasan}/edit', [UlasanController::class, 'edit'])->name('ulasan.edit');
    Route::put('/ulasan/{ulasan}', [UlasanController::class, 'update'])->name('ulasan.update');
    Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');
    Route::post('/ulasan/{ulasan}/balas', [KontribusiController::class, 'balasUlasan'])->name('ulasan.balas');
    Route::post('/ulasan/{ulasan}/reaksi', [KontribusiController::class, 'reaksiUlasan'])->name('ulasan.reaksi');

    // Rencana kunjungan & komentar tips
    Route::get('/rencana/baru', [ItineraryController::class, 'create'])->name('itinerary.create');
    Route::post('/rencana', [ItineraryController::class, 'store'])->name('itinerary.store');
    Route::put('/rencana/{itinerary}', [ItineraryController::class, 'update'])->name('itinerary.update');
    Route::patch('/rencana/{itinerary}/posisi-awal', [ItineraryController::class, 'updatePosisiAwal'])->name('itinerary.posisi-awal');
    Route::patch('/rencana/{itinerary}/status', [ItineraryController::class, 'ubahStatus'])->name('itinerary.status');
    Route::post('/rencana/{itinerary}/duplikat', [ItineraryController::class, 'duplicate'])->name('itinerary.duplicate');
    Route::post('/rencana/{itinerary}/komentar', [ItineraryController::class, 'storeKomentar'])->name('itinerary.komentar');
    Route::delete('/rencana/{itinerary}', [ItineraryController::class, 'destroy'])->name('itinerary.destroy');
    Route::post('/rencana/{itinerary}/stop', [ItineraryController::class, 'tambahStop'])->name('itinerary.stop');
    Route::patch('/rencana/stop/{item}/urutan', [ItineraryController::class, 'geserStop'])->name('itinerary.stop.urutan');
    Route::delete('/rencana/stop/{item}', [ItineraryController::class, 'hapusStop'])->name('itinerary.stop.hapus');

    // Profil & Paspor Jejak Rasa
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/paspor', [ProfilController::class, 'paspor'])->name('profil.paspor');
    Route::get('/profil/rencana', [ProfilController::class, 'rencanaSaya'])->name('profil.rencana');
    Route::get('/profil/keamanan', [ProfilController::class, 'keamanan'])->name('profil.keamanan');
    Route::put('/profil/keamanan', [ProfilController::class, 'ubahSandi'])->name('profil.sandi');
    Route::get('/profil/ulasan', [ProfilController::class, 'ulasanSaya'])->name('profil.ulasan');
});

// Konsol Dewan Kurator & Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/masuk', [Admin\AuthController::class, 'login'])->name('login');
        Route::post('/masuk', [Admin\AuthController::class, 'store']);
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/verifikasi', [Admin\VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::post('/verifikasi/lengkapi-foto', [Admin\VerifikasiController::class, 'lengkapiFoto'])->name('verifikasi.lengkapi-foto');
        Route::get('/verifikasi/{destinasi}', [Admin\VerifikasiController::class, 'show'])->name('verifikasi.show');
        Route::post('/verifikasi/{destinasi}/setujui', [Admin\VerifikasiController::class, 'setujui'])->name('verifikasi.setujui');
        Route::post('/verifikasi/{destinasi}/tolak', [Admin\VerifikasiController::class, 'tolak'])->name('verifikasi.tolak');
        Route::post('/verifikasi/{destinasi}/revisi', [Admin\VerifikasiController::class, 'revisi'])->name('verifikasi.revisi');
        Route::post('/verifikasi/{destinasi}/label', [Admin\VerifikasiController::class, 'label'])->name('verifikasi.label');

        // Persetujuan usulan kontribusi User & manajemen langsung oleh Admin
        Route::post('/usulan/{usulan}/setujui', [Admin\VerifikasiController::class, 'setujuiUsulan'])->name('usulan.setujui');
        Route::post('/usulan/{usulan}/revisi', [Admin\VerifikasiController::class, 'revisiUsulan'])->name('usulan.revisi');
        Route::post('/destinasi', [Admin\VerifikasiController::class, 'storeDestinasiLangsung'])->name('destinasi.store');
        Route::post('/destinasi/{destinasi}/menu', [Admin\VerifikasiController::class, 'storeMenuLangsung'])->name('menu.store');
        Route::post('/destinasi/{destinasi}/cerita', [Admin\VerifikasiController::class, 'storeCeritaBudaya'])->name('cerita-budaya.store');
        Route::put('/cerita-budaya/{ceritaBudaya}', [Admin\VerifikasiController::class, 'updateCeritaBudaya'])->name('cerita-budaya.update');
        Route::delete('/cerita-budaya/{ceritaBudaya}', [Admin\VerifikasiController::class, 'destroyCeritaBudaya'])->name('cerita-budaya.destroy');

        // Ensiklopedia Hidangan Pusaka (Cerita Induk dikelola Kurator)
        Route::post('/pusaka', [Admin\VerifikasiController::class, 'storePusaka'])->name('pusaka.store');
        Route::put('/pusaka/{pusaka}', [Admin\VerifikasiController::class, 'updatePusaka'])->name('pusaka.update');
        Route::delete('/pusaka/{pusaka}', [Admin\VerifikasiController::class, 'destroyPusaka'])->name('pusaka.destroy');

        Route::get('/peta', [Admin\PetaController::class, 'index'])->name('peta');
        Route::get('/ulasan', [Admin\UlasanController::class, 'index'])->name('ulasan.index');
        Route::patch('/ulasan/{ulasan}', [Admin\UlasanController::class, 'moderasi'])->name('ulasan.moderasi');
        Route::patch('/cerita/{cerita}', [Admin\UlasanController::class, 'moderasiCerita'])->name('cerita.moderasi');
        Route::delete('/tanya/{tanya}', [Admin\UlasanController::class, 'hapusTanya'])->name('tanya.destroy');

        Route::get('/master', [Admin\MasterController::class, 'index'])->name('master');
        Route::resource('kategori', Admin\KategoriController::class)->only(['store', 'update', 'destroy']);
        Route::resource('wilayah', Admin\WilayahController::class)->only(['store', 'update', 'destroy']);
        Route::resource('pengguna', Admin\PenggunaController::class)
            ->parameters(['pengguna' => 'user'])->except(['show']);
        Route::patch('/pengguna/{user}/blokir', [Admin\PenggunaController::class, 'blokir'])->name('pengguna.blokir');
        Route::get('/profil', [Admin\ProfilController::class, 'index'])->name('profil');
        Route::get('/profil/log/export', [Admin\ProfilController::class, 'exportLog'])->name('profil.log');
    });
});