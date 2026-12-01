<?php

namespace Tests\Feature;

use App\Models\Destinasi;
use App\Models\MenuDestinasi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityAndRefinementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_removes_kamus_section_and_preserves_other_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Kamus &amp; Filosofi Kuliner Batak', false);
        $response->assertDontSee('Kamus & Filosofi Kuliner Batak');
        $response->assertDontSee('kamus-card');
        $response->assertDontSee('kamus-tag');
        $response->assertSee('6 Pilar Kategori Warisan Kuliner');
        $response->assertSee('Sorotan Destinasi');
    }

    public function test_peta_has_aligned_halal_filter_labels(): void
    {
        $response = $this->get('/peta');

        $response->assertStatus(200);
        $response->assertSee('Semua Status Halal');
        $response->assertSee('✓ 100% Halal');
        $response->assertSee('◐ Halal-Friendly');
        $response->assertSee('● Non-Halal (Adat)');
    }

    public function test_inactive_user_is_blocked_from_general_authenticated_routes(): void
    {
        $inactiveUser = User::create([
            'nama'         => 'Pengguna Diblokir',
            'email'        => 'blocked-test@tobakuliner.id',
            'password'     => Hash::make('password123'),
            'role'         => 'wisatawan',
            'tipe_penilai' => 'wisatawan',
            'is_aktif'     => false,
        ]);

        foreach (['/profil', '/notifikasi', '/rencana/baru'] as $uri) {
            $response = $this->actingAs($inactiveUser)->get($uri);
            $response->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_ulasan_rejects_more_than_five_photos(): void
    {
        $user = User::where('email', 'wisatawan@tobakuliner.id')->firstOrFail();
        $destinasi = Destinasi::where('status_verifikasi', 'disetujui')->firstOrFail();

        $fotos = [];
        for ($i = 0; $i < 6; $i++) {
            $fotos[] = UploadedFile::fake()->image("foto-{$i}.jpg");
        }

        $response = $this->actingAs($user)->post(route('ulasan.store', $destinasi), [
            'rating_umum' => 5,
            'komentar'    => 'Komentar cukup panjang untuk memenuhi minimal sepuluh karakter.',
            'fotos'       => $fotos,
        ]);

        $response->assertSessionHasErrors('fotos');
    }

    public function test_umkm_cannot_modify_another_umkms_menu(): void
    {
        $otherUmkm = User::create([
            'nama'         => 'Mitra Lain',
            'email'        => 'mitra-lain@tobakuliner.id',
            'password'     => Hash::make('password123'),
            'role'         => 'umkm',
            'tipe_penilai' => 'lokal',
            'is_aktif'     => true,
        ]);

        $menu = MenuDestinasi::firstOrFail();

        $this->actingAs($otherUmkm)
            ->put(route('umkm.menu.update', $menu), [
                'nama_menu' => 'Menu Bajakan',
                'harga'     => 10000,
            ])
            ->assertStatus(403);

        $this->actingAs($otherUmkm)
            ->delete(route('umkm.menu.destroy', $menu))
            ->assertStatus(403);
    }
}
