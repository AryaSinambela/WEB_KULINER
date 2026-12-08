<?php

use App\Services\WikimediaImageFetcher;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('toba:fetch-images {--limit=30} {--force}', function (WikimediaImageFetcher $fetcher) {
    $limit = max(1, (int) $this->option('limit'));
    $force = (bool) $this->option('force');
    $result = $fetcher->fillMissing($limit, $force);

    $this->info("Diperiksa: {$result['checked']} | Disimpan lokal: {$result['saved']} | Tersisa tanpa foto: {$result['remaining']}");
})->purpose('Unduh gambar yang masih kosong dari Wikimedia Commons API ke penyimpanan lokal');
