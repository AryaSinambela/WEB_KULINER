<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cerita_budaya')) {
            Schema::table('cerita_budaya', function (Blueprint $table) {
                if (!Schema::hasColumn('cerita_budaya', 'menu_destinasi_id')) {
                    $table->unsignedBigInteger('menu_destinasi_id')->nullable()->after('destinasi_id')->index();
                }
                if (!Schema::hasColumn('cerita_budaya', 'waktu_sajian')) {
                    $table->text('waktu_sajian')->nullable()->after('asal_usul');
                }
                if (!Schema::hasColumn('cerita_budaya', 'profil_rasa')) {
                    $table->text('profil_rasa')->nullable()->after('waktu_sajian');
                }
            });
        }

        if (Schema::hasTable('hidangan_pusaka')) {
            Schema::table('hidangan_pusaka', function (Blueprint $table) {
                if (!Schema::hasColumn('hidangan_pusaka', 'waktu_sajian_detail')) {
                    $table->text('waktu_sajian_detail')->nullable()->after('asal_usul');
                }
                if (!Schema::hasColumn('hidangan_pusaka', 'profil_rasa')) {
                    $table->text('profil_rasa')->nullable()->after('waktu_sajian_detail');
                }
            });
        }

        if (Schema::hasTable('menu_destinasi')) {
            Schema::table('menu_destinasi', function (Blueprint $table) {
                if (!Schema::hasColumn('menu_destinasi', 'has_auto_cerita')) {
                    $table->boolean('has_auto_cerita')->default(false)->after('status_kurasi');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cerita_budaya')) {
            Schema::table('cerita_budaya', function (Blueprint $table) {
                $cols = array_values(array_filter(
                    ['menu_destinasi_id', 'waktu_sajian', 'profil_rasa'],
                    fn (string $c) => Schema::hasColumn('cerita_budaya', $c)
                ));
                if ($cols !== []) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('hidangan_pusaka')) {
            Schema::table('hidangan_pusaka', function (Blueprint $table) {
                $cols = array_values(array_filter(
                    ['waktu_sajian_detail', 'profil_rasa'],
                    fn (string $c) => Schema::hasColumn('hidangan_pusaka', $c)
                ));
                if ($cols !== []) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('menu_destinasi') && Schema::hasColumn('menu_destinasi', 'has_auto_cerita')) {
            Schema::table('menu_destinasi', function (Blueprint $table) {
                $table->dropColumn('has_auto_cerita');
            });
        }
    }
};
