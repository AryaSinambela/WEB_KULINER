<?php

use App\Services\TobaPlatformBootstrap;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        TobaPlatformBootstrap::ensureTables();
    }

    public function down(): void
    {
        Schema::dropIfExists('itinerary_komentar');
        Schema::dropIfExists('jejak_rasa_user');
        Schema::dropIfExists('ulasan_reaksi');
        Schema::dropIfExists('ulasan_balasan');
        Schema::dropIfExists('cerita_komunitas');
        Schema::dropIfExists('diskusi_vote');
        Schema::dropIfExists('diskusi_jawaban');
        Schema::dropIfExists('diskusi_tanya');
        Schema::dropIfExists('dukungan_kontribusi');
        Schema::dropIfExists('usulan_kontribusi');
        Schema::dropIfExists('pasar_onan');
        Schema::dropIfExists('hidangan_pusaka');
    }
};
