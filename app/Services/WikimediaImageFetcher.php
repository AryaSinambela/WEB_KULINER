<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\FotoDestinasi;
use App\Models\HidanganPusaka;
use App\Models\MenuDestinasi;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WikimediaImageFetcher
{
    private const API_ENDPOINT = 'https://commons.wikimedia.org/w/api.php';
    private const USER_AGENT = 'TobaKuliner/1.0 (https://tobakuliner.id; cultural-heritage-project)';
    private const CREDITS_RELATIVE_PATH = 'images/wikimedia-credits.json';

    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const STATIC_ASSETS = [
        'hero' => ['path' => 'images/hero/hero-arsik-toba.jpg', 'queries' => ['Arsik Batak', 'Lake Toba Indonesia', 'Danau Toba']],
        'kat_1' => ['path' => 'images/kategori/kategori-1-pusaka-ikan-kuah.jpg', 'queries' => ['Arsik ikan mas', 'Ikan mas masak']],
        'kat_2' => ['path' => 'images/kategori/kategori-2-mie-olahan-tepung.jpg', 'queries' => ['Mie Gomak', 'Mie kuah Indonesia']],
        'kat_3' => ['path' => 'images/kategori/kategori-3-kudapan-kue-adat.jpg', 'queries' => ['Ombus-ombus', 'Kue tradisional pisang daun Indonesia']],
        'kat_4' => ['path' => 'images/kategori/kategori-4-kopi-teh-dataran-tinggi.jpg', 'queries' => ['Kopi Arabika Sumatera', 'Coffee cup Indonesia']],
        'kat_5' => ['path' => 'images/kategori/kategori-5-olahan-daging-tradisi.jpg', 'queries' => ['Saksang Batak', 'Masakan daging rempah Indonesia']],
        'kat_6' => ['path' => 'images/kategori/kategori-6-bumbu-sambal-khas.jpg', 'queries' => ['Andaliman Zanthoxylum acanthopodium', 'Sambal Indonesia']],
    ];

    /**
     * Lengkapi foto raster lokal untuk item yang belum memiliki gambar asli.
     *
     * @return array<string, int>
     */
    public function fillMissing(int $limit = 12, bool $ignoreCooldown = false): array
    {
        $summary = [
            'checked' => 0,
            'saved' => 0,
            'skipped_cooldown' => 0,
            'failed' => 0,
            'remaining' => 0,
        ];

        $credits = $this->readCredits();
        $usedPageIds = $this->collectUsedPageIds($credits);

        foreach (self::STATIC_ASSETS as $key => $asset) {
            if ($summary['saved'] >= $limit) {
                break;
            }
            if (FotoDestinasi::resolveImageUrl($asset['path']) !== null) {
                continue;
            }

            $summary['checked']++;
            $cooldownKey = "wikimedia_miss_asset_{$key}";
            if (!$ignoreCooldown && Cache::has($cooldownKey)) {
                $summary['skipped_cooldown']++;
                continue;
            }

            $dir = trim(dirname($asset['path']), './');
            $base = pathinfo($asset['path'], PATHINFO_FILENAME);
            $result = $this->fetchAndSave($asset['queries'], $dir, $base, $usedPageIds, $asset['path']);

            if ($result) {
                $credits[$result['path']] = $result['credit'];
                $summary['saved']++;
            } else {
                Cache::put($cooldownKey, true, now()->addHours(6));
                $summary['failed']++;
            }
        }

        foreach (HidanganPusaka::orderBy('id')->get() as $pusaka) {
            if ($summary['saved'] >= $limit) {
                break;
            }
            if (FotoDestinasi::resolveImageUrl($pusaka->foto) !== null) {
                continue;
            }

            $summary['checked']++;
            $cooldownKey = "wikimedia_miss_pusaka_{$pusaka->id}";
            if (!$ignoreCooldown && Cache::has($cooldownKey)) {
                $summary['skipped_cooldown']++;
                continue;
            }

            if ($this->fillForPusaka($pusaka, $credits, $usedPageIds)) {
                $summary['saved']++;
            } else {
                Cache::put($cooldownKey, true, now()->addHours(6));
                $summary['failed']++;
            }
        }

        foreach (Destinasi::with(['wilayah', 'kategori', 'fotoUtama', 'fotos'])->orderBy('id')->get() as $dest) {
            if ($summary['saved'] >= $limit) {
                break;
            }
            if ($dest->url_foto_utama !== null) {
                continue;
            }

            $summary['checked']++;
            $cooldownKey = "wikimedia_miss_destinasi_{$dest->id}";
            if (!$ignoreCooldown && Cache::has($cooldownKey)) {
                $summary['skipped_cooldown']++;
                continue;
            }

            if ($this->fillForDestinasi($dest, $credits, $usedPageIds)) {
                $summary['saved']++;
            } else {
                Cache::put($cooldownKey, true, now()->addHours(6));
                $summary['failed']++;
            }
        }

        foreach (MenuDestinasi::with('destinasi')->orderBy('id')->get() as $menu) {
            if ($summary['saved'] >= $limit) {
                break;
            }
            if ($menu->url_foto !== null) {
                continue;
            }

            $summary['checked']++;
            $cooldownKey = "wikimedia_miss_menu_{$menu->id}";
            if (!$ignoreCooldown && Cache::has($cooldownKey)) {
                $summary['skipped_cooldown']++;
                continue;
            }

            if ($this->fillForMenu($menu, $credits, $usedPageIds)) {
                $summary['saved']++;
            } else {
                Cache::put($cooldownKey, true, now()->addHours(6));
                $summary['failed']++;
            }
        }

        $this->writeCredits($credits);
        $summary['remaining'] = $this->countMissingLocalMedia();

        if ($summary['remaining'] === 0) {
            Cache::put('toba_wikimedia_all_done', true, now()->addHours(12));
        } else {
            Cache::forget('toba_wikimedia_all_done');
        }

        return $summary;
    }

    public function fillForPusaka(HidanganPusaka $pusaka, ?array &$credits = null, ?array &$usedPageIds = null): bool
    {
        if (FotoDestinasi::resolveImageUrl($pusaka->foto) !== null) {
            return true;
        }

        $persistCredits = $credits === null;
        $credits ??= $this->readCredits();
        $usedPageIds ??= $this->collectUsedPageIds($credits);

        $queries = $this->buildSearchQueries($pusaka->nama . ' ' . ($pusaka->subjudul ?? ''), 'makanan');
        $baseName = 'pusaka-' . $pusaka->id . '-' . Str::slug(Str::before($pusaka->nama, '('));
        $result = $this->fetchAndSave($queries, 'images/pusaka', $baseName, $usedPageIds, $pusaka->foto);

        if (!$result) {
            return false;
        }

        $pusaka->update(['foto' => $result['path']]);
        $credits[$result['path']] = $result['credit'];

        if ($persistCredits) {
            $this->writeCredits($credits);
            Cache::forget('toba_wikimedia_all_done');
        }

        return true;
    }

    public function fillForDestinasi(Destinasi $dest, ?array &$credits = null, ?array &$usedPageIds = null): bool
    {
        if ($dest->url_foto_utama !== null) {
            return true;
        }

        $persistCredits = $credits === null;
        $credits ??= $this->readCredits();
        $usedPageIds ??= $this->collectUsedPageIds($credits);

        $dest->loadMissing(['wilayah', 'kategori', 'fotoUtama']);
        $context = trim(implode(' ', [
            $dest->nama,
            $dest->kategori?->nama ?? '',
            $dest->wilayah?->nama_kecamatan ?? '',
            $dest->wilayah?->kabupaten ?? '',
        ]));
        $queries = $this->buildSearchQueries($context, 'kedai');
        $baseName = 'toko-' . $dest->id . '-' . Str::slug($dest->nama);
        $oldPath = $dest->fotoUtama?->path_foto;

        $result = $this->fetchAndSave($queries, 'images/toko', $baseName, $usedPageIds, $oldPath);

        if (!$result) {
            return false;
        }

        FotoDestinasi::updateOrCreate(
            ['destinasi_id' => $dest->id, 'is_utama' => true],
            ['path_foto' => $result['path']]
        );
        $credits[$result['path']] = $result['credit'];

        if ($persistCredits) {
            $this->writeCredits($credits);
            Cache::forget('toba_wikimedia_all_done');
        }

        return true;
    }

    public function fillForMenu(MenuDestinasi $menu, ?array &$credits = null, ?array &$usedPageIds = null): bool
    {
        if ($menu->url_foto !== null) {
            return true;
        }

        $persistCredits = $credits === null;
        $credits ??= $this->readCredits();
        $usedPageIds ??= $this->collectUsedPageIds($credits);

        $queries = $this->buildSearchQueries($menu->nama_menu, 'makanan');
        $baseName = 'menu-' . $menu->id . '-' . Str::slug(Str::before($menu->nama_menu, '('));
        $result = $this->fetchAndSave($queries, 'images/menu', $baseName, $usedPageIds, $menu->path_foto);

        if (!$result) {
            return false;
        }

        $menu->update(['path_foto' => $result['path']]);
        $credits[$result['path']] = $result['credit'];

        if ($persistCredits) {
            $this->writeCredits($credits);
            Cache::forget('toba_wikimedia_all_done');
        }

        return true;
    }

    public function countMissingLocalMedia(): int
    {
        $missing = 0;

        foreach (self::STATIC_ASSETS as $asset) {
            if (FotoDestinasi::resolveImageUrl($asset['path']) === null) {
                $missing++;
            }
        }

        foreach (HidanganPusaka::all(['id', 'foto']) as $pusaka) {
            if (FotoDestinasi::resolveImageUrl($pusaka->foto) === null) {
                $missing++;
            }
        }

        foreach (Destinasi::with(['fotoUtama', 'fotos'])->get(['id']) as $dest) {
            if ($dest->url_foto_utama === null) {
                $missing++;
            }
        }

        foreach (MenuDestinasi::all(['id', 'path_foto']) as $menu) {
            if ($menu->url_foto === null) {
                $missing++;
            }
        }

        return $missing;
    }

    /**
     * Susun urutan kueri pencarian Wikimedia Commons paling relevan untuk sajian dan kawasan Toba.
     *
     * @return array<int, string>
     */
    private function buildSearchQueries(string $rawText, string $type): array
    {
        $lower = mb_strtolower($rawText);
        $queries = [];

        $keywordMap = [
            'arsik' => ['Arsik ikan mas', 'Arsik Batak', 'Ikan mas kuning'],
            'naniura' => ['Dekke naniura', 'Naniura Batak', 'Ikan mas Toba'],
            'mie gomak' => ['Mie Gomak', 'Mie Gomak Batak', 'Mie kuah santan Indonesia'],
            'lontong' => ['Lontong sayur Indonesia', 'Lontong gulai'],
            'ombus' => ['Ombus-ombus', 'Lapet Batak', 'Kue daun pisang Indonesia'],
            'lapet' => ['Lapet Batak', 'Lappet Batak', 'Ombus-ombus'],
            'lappet' => ['Lapet Batak', 'Ombus-ombus'],
            'pohul' => ['Pohul-pohul Batak', 'Kue tradisional tepung beras'],
            'sasagun' => ['Sasagun', 'Sagon kelapa sangrai'],
            'dali' => ['Dali ni horbo', 'Susu kerbau Samosir', 'Keju tradisional tahu putih'],
            'saksang' => ['Saksang Batak', 'Masakan daging rempah Indonesia'],
            'lomok' => ['Lomok-lomok Batak', 'Saksang Batak'],
            'panggang' => ['Babi panggang Karo', 'Ikan bakar arang Indonesia'],
            'tombur' => ['Ikan tombur Batak', 'Ikan bakar sambal Indonesia'],
            'siala' => ['Etlingera elatior Indonesia', 'Sup ikan Indonesia'],
            'daun ubi' => ['Daun ubi tumbuk', 'Sayur daun singkong santan'],
            'sihobuk' => ['Kacang Sihobuk', 'Roasted peanuts Indonesia'],
            'bandrek' => ['Bandrek Indonesia', 'Ginger drink Indonesia'],
            'kopi' => ['Kopi Lintong', 'Kopi Arabika Sumatera', 'Coffee plantation Lake Toba'],
            'teh daun' => ['Kawa daun Sumatera', 'Traditional tea Indonesia'],
            'pora-pora' => ['Danau Toba', 'Fried small fish Indonesia'],
            'nila' => ['Ikan nila bakar Indonesia', 'Danau Toba Parapat'],
            'tuktuk' => ['Sambal tuktuk', 'Andaliman Batak', 'Tuktuk Samosir'],
            'andaliman' => ['Andaliman Zanthoxylum acanthopodium', 'Zanthoxylum acanthopodium'],
            'napinadar' => ['Ayam panggang Indonesia', 'Grilled chicken spices'],
            'itak' => ['Kue tepung beras tradisional Indonesia'],
            'tipa-tipa' => ['Emping padi Indonesia'],
            'martabe' => ['Passion fruit juice Indonesia', 'Tamarillo Indonesia'],
        ];

        foreach ($keywordMap as $needle => $candidates) {
            if (str_contains($lower, $needle)) {
                $queries = array_merge($queries, $candidates);
            }
        }

        $cleanWords = preg_replace('/[^a-z0-9\s]/', ' ', $lower) ?? '';
        $tokens = array_values(array_filter(
            preg_split('/\s+/', trim($cleanWords)) ?: [],
            fn (string $w) => mb_strlen($w) >= 4 && !in_array($w, ['kedai', 'warung', 'rumah', 'makan', 'toko', 'pusat', 'paket', 'spesial', 'menu', 'asli'], true)
        ));

        if ($tokens !== []) {
            $queries[] = implode(' ', array_slice($tokens, 0, 3));
        }

        if ($type === 'kedai') {
            $queries[] = 'Lake Toba Sumatra Indonesia';
            $queries[] = 'Samosir Batak Toba';
            $queries[] = 'Balige Lake Toba';
        } else {
            $queries[] = 'Batak cuisine Indonesia';
            $queries[] = 'Indonesian traditional food';
        }

        return array_values(array_unique(array_filter($queries)));
    }

    /**
     * @param  array<int, string>  $queries
     * @param  array<int, int>  $usedPageIds
     * @return array{path: string, credit: array<string, mixed>}|null
     */
    private function fetchAndSave(
        array $queries,
        string $targetDir,
        string $baseName,
        array &$usedPageIds,
        ?string $existingPath = null
    ): ?array {
        $dirFull = public_path($targetDir);
        if (!is_dir($dirFull) && !@mkdir($dirFull, 0775, true)) {
            return null;
        }

        foreach ($queries as $query) {
            $candidates = $this->searchWikimedia($query);
            if ($candidates === []) {
                continue;
            }

            // Pilih kandidat yang belum terpakai terlebih dahulu agar foto kedai/menu bervariasi.
            usort($candidates, function (array $a, array $b) use ($usedPageIds) {
                $aUsed = in_array($a['pageid'], $usedPageIds, true) ? 1 : 0;
                $bUsed = in_array($b['pageid'], $usedPageIds, true) ? 1 : 0;
                return $aUsed <=> $bUsed;
            });

            foreach ($candidates as $cand) {
                $downloaded = $this->downloadValidatedRaster($cand['download_url']);
                if (!$downloaded) {
                    continue;
                }

                $safeBase = Str::limit(Str::slug($baseName), 80, '');
                $filename = ($safeBase !== '' ? $safeBase : 'foto-' . uniqid()) . '.' . $downloaded['ext'];
                $relativePath = trim($targetDir, '/') . '/' . $filename;
                $destination = public_path($relativePath);

                if (@file_put_contents($destination, $downloaded['bytes']) === false) {
                    continue;
                }

                if ($existingPath && $existingPath !== $relativePath) {
                    $this->cleanupFakeSvgPlaceholder(public_path($existingPath));
                }

                $usedPageIds[] = $cand['pageid'];

                return [
                    'path' => $relativePath,
                    'credit' => [
                        'pageid' => $cand['pageid'],
                        'title' => $cand['title'],
                        'license' => $cand['license'],
                        'artist' => $cand['artist'],
                        'source_url' => $cand['description_url'],
                        'saved_at' => now()->toIso8601String(),
                    ],
                ];
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchWikimedia(string $query): array
    {
        try {
            $response = Http::withHeaders(['User-Agent' => self::USER_AGENT])
                ->timeout(5)
                ->get(self::API_ENDPOINT, [
                    'action' => 'query',
                    'format' => 'json',
                    'generator' => 'search',
                    'gsrnamespace' => 6,
                    'gsrlimit' => 8,
                    'gsrsearch' => $query . ' filetype:bitmap',
                    'prop' => 'imageinfo',
                    'iiprop' => 'url|mime|size|extmetadata',
                    'iiurlwidth' => 800,
                ]);

            if (!$response->successful()) {
                return [];
            }

            $pages = data_get($response->json(), 'query.pages', []);
            if (!is_array($pages) || $pages === []) {
                return [];
            }

            $results = [];
            foreach ($pages as $page) {
                $title = (string) ($page['title'] ?? '');
                $lowerTitle = mb_strtolower($title);
                if (
                    str_contains($lowerTitle, 'flag of') ||
                    str_contains($lowerTitle, 'locator') ||
                    str_contains($lowerTitle, 'map') ||
                    str_contains($lowerTitle, 'logo') ||
                    str_contains($lowerTitle, 'coat of arms') ||
                    str_contains($lowerTitle, 'icon')
                ) {
                    continue;
                }

                $info = $page['imageinfo'][0] ?? null;
                if (!is_array($info)) {
                    continue;
                }

                $mime = strtolower((string) ($info['mime'] ?? ''));
                if (!isset(self::ALLOWED_MIMES[$mime])) {
                    continue;
                }

                $width = (int) ($info['thumbwidth'] ?? $info['width'] ?? 0);
                $height = (int) ($info['thumbheight'] ?? $info['height'] ?? 0);
                if ($width < 320 || $height < 180) {
                    continue;
                }

                $downloadUrl = (string) ($info['thumburl'] ?? $info['url'] ?? '');
                if ($downloadUrl === '' || !str_starts_with($downloadUrl, 'https://')) {
                    continue;
                }

                $license = trim(strip_tags((string) data_get($info, 'extmetadata.LicenseShortName.value', 'Wikimedia Commons')));
                if ($this->isRestrictedLicense($license)) {
                    continue;
                }

                $artist = trim(strip_tags((string) data_get($info, 'extmetadata.Artist.value', 'Kontributor Wikimedia Commons')));

                $results[] = [
                    'pageid' => (int) ($page['pageid'] ?? 0),
                    'title' => $title,
                    'download_url' => $downloadUrl,
                    'description_url' => (string) ($info['descriptionurl'] ?? $info['url'] ?? ''),
                    'license' => $license,
                    'artist' => Str::limit($artist !== '' ? $artist : 'Kontributor Wikimedia Commons', 120),
                ];
            }

            return $results;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * @return array{bytes: string, ext: string}|null
     */
    private function downloadValidatedRaster(string $url): ?array
    {
        try {
            $response = Http::withHeaders(['User-Agent' => self::USER_AGENT])
                ->timeout(6)
                ->get($url);

            if (!$response->successful()) {
                return null;
            }

            $bytes = $response->body();
            if ($bytes === '' || strlen($bytes) > 4 * 1024 * 1024) {
                return null;
            }

            $imgInfo = @getimagesizefromstring($bytes);
            if ($imgInfo === false) {
                return null;
            }

            $mime = strtolower((string) ($imgInfo['mime'] ?? ''));
            $ext = self::ALLOWED_MIMES[$mime] ?? null;
            if (!$ext || ($imgInfo[0] ?? 0) < 300 || ($imgInfo[1] ?? 0) < 180) {
                return null;
            }

            return [
                'bytes' => $bytes,
                'ext' => $ext,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function isRestrictedLicense(string $license): bool
    {
        $lower = mb_strtolower($license);
        return str_contains($lower, 'fair use') ||
            str_contains($lower, 'non-free') ||
            str_contains($lower, 'copyrighted');
    }

    private function cleanupFakeSvgPlaceholder(string $fullPath): void
    {
        if (!is_file($fullPath)) {
            return;
        }
        $header = @file_get_contents($fullPath, false, null, 0, 200);
        if ($header !== false && (stripos($header, '<svg') !== false || stripos($header, '<?xml') !== false)) {
            @unlink($fullPath);
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function readCredits(): array
    {
        $path = public_path(self::CREDITS_RELATIVE_PATH);
        if (!is_file($path)) {
            return [];
        }
        $decoded = json_decode((string) @file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param  array<string, array<string, mixed>>  $credits
     */
    private function writeCredits(array $credits): void
    {
        $path = public_path(self::CREDITS_RELATIVE_PATH);
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($path, json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /**
     * @param  array<string, array<string, mixed>>  $credits
     * @return array<int, int>
     */
    private function collectUsedPageIds(array $credits): array
    {
        $ids = [];
        foreach ($credits as $entry) {
            if (!empty($entry['pageid'])) {
                $ids[] = (int) $entry['pageid'];
            }
        }
        return array_values(array_unique($ids));
    }
}
