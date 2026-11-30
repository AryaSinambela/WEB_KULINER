<?php

namespace Tests\Feature;

use App\Models\Destinasi;
use App\Models\Itinerary;
use App\Models\User;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    public function test_public_routes()
    {
        $this->get('/')->assertStatus(200);
        $this->get('/jelajah')->assertStatus(200);
        $this->get('/peta')->assertStatus(200);
        $this->get('/peta/data')->assertStatus(200)->assertJsonStructure(['total', 'data', 'wisata_alam']);
        $this->get('/tentang')->assertStatus(200);
        $this->get('/masuk')->assertStatus(200);
        $this->get('/lupa-sandi')->assertStatus(200);
        $this->get('/daftar')->assertStatus(200);
        $this->get('/daftar/akun')->assertStatus(200);

        $destinasi = Destinasi::where('status_verifikasi', 'disetujui')->first();
        if ($destinasi) {
            $this->get("/destinasi/{$destinasi->id}")->assertStatus(200);
        }
    }

    public function test_wisatawan_authenticated_routes()
    {
        $user = User::where('email', 'wisatawan@tobakuliner.id')->first();
        $this->actingAs($user);

        $this->get('/notifikasi')->assertStatus(200);
        $this->get('/rencana')->assertStatus(200);
        $this->get('/rencana/baru')->assertStatus(200);
        $this->get('/profil')->assertStatus(200);
        $this->get('/profil/keamanan')->assertStatus(200);
        $this->get('/profil/ulasan')->assertStatus(200);

        $destinasi = Destinasi::where('status_verifikasi', 'disetujui')->first();
        if ($destinasi) {
            $response = $this->get("/destinasi/{$destinasi->id}/ulasan/baru");
            $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
        }
    }

    public function test_umkm_authenticated_routes()
    {
        $umkm = User::where('email', 'mitra@tobakuliner.id')->first();
        $this->actingAs($umkm);

        $this->get('/mitra/dashboard')->assertStatus(200);
        $this->get('/mitra/usaha')->assertStatus(200);
        $this->get('/mitra/menu')->assertStatus(200);
        $this->get('/mitra/menu/create')->assertRedirect(route('umkm.menu.index'));
        $this->get('/mitra/label')->assertStatus(200);
        $this->get('/mitra/peta')->assertStatus(200);
        $this->get('/mitra/pratinjau')->assertStatus(200);
        $this->get('/mitra/notifikasi')->assertStatus(200);
        $this->get('/mitra/akun')->assertStatus(200);
    }

    public function test_admin_authenticated_routes()
    {
        $admin = User::where('email', 'admin@tobakuliner.id')->first();
        $this->actingAs($admin);

        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/verifikasi')->assertStatus(200);

        $destinasi = Destinasi::first();
        if ($destinasi) {
            $this->get("/admin/verifikasi/{$destinasi->id}")->assertStatus(200);
        }

        $this->get('/admin/peta')->assertStatus(200);
        $this->get('/admin/ulasan')->assertStatus(200);
        $this->get('/admin/master')->assertStatus(200);
        $this->get('/admin/pengguna')->assertStatus(200);
        $this->get('/admin/profil')->assertStatus(200);
    }
}
