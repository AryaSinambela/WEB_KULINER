<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\FotoDestinasi;
use App\Models\HidanganPusaka;
use App\Models\JejakRasaUser;
use App\Models\PasarOnan;
use App\Models\Ulasan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class KulinerRecommendationService
{
    private const ALLOWED_MODES = ['otomatis', 'halal', 'pemula', 'andaliman', 'adat', 'belum_dicoba'];

    /**
     * Susun daftar cerita makanan terurut berdasarkan konteks waktu Toba, jadwal Onan,
     * riwayat pengguna, mode preferensi, dan Gemini AI (bila GEMINI_API_KEY tersedia).
     *
     * @return array<string, mixed>
     */
    public function recommend(?User $user = null, string $preferensi = 'otomatis', string $suasana = ''): array
    {
        $mode = in_array($preferensi, self::ALLOWED_MODES, true) ? $preferensi : 'otomatis';
        $suasanaClean = trim(mb_substr($suasana, 0, 140));

        $nowToba = Carbon::now('Asia/Jakarta');
        $jam = (int) $nowToba->format('H');
        $waktuSlot = $jam >= 5 && $jam < 11 ? 'pagi' : ($jam >= 11 && $jam < 15 ? 'siang' : 'sore');
        $waktuLabel = match ($waktuSlot) {
            'pagi' => 'Pagi (Sarapan Hangat)',
            'siang' => 'Siang (Santap Utama)',
            default => 'Sore & Malam',
        };

        $hariMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $hariIni = $hariMap[$nowToba->dayOfWeek] ?? 'Jumat';
        $onansHariIni = PasarOnan::with('wilayah')->where('hari_pekan', $hariIni)->get();

        $pusakas = HidanganPusaka::with([
            'kategori',
            'menus.destinasi.wilayah',
            'menus.destinasi.fotoUtama',
            'menus.destinasi.ulasans',
            'menus.ceritaBudaya',
        ])->withCount('jejakUsers')->get();

        $userProfile = $this->buildUserProfile($user, $pusakas);
        $intentTerms = $this->extractIntentTokens($suasanaClean);

        $scoredItems = [];
        foreach ($pusakas as $pusaka) {
            $bestStore = $this->pickBestVerifiedStore($pusaka);
            $storeStory = $this->pickMatchingMenuStory($pusaka);

            $scoreData = $this->scoreDish(
                $pusaka,
                $bestStore,
                $waktuSlot,
                $hariIni,
                $onansHariIni,
                $mode,
                $intentTerms,
                $userProfile
            );

            $waktuSajian = $pusaka->waktu_sajian_detail
                ?: ($storeStory?->waktu_sajian ?: 'Disajikan hangat sesuai ketersediaan bahan segar di kedai.');
            $profilRasa = $pusaka->profil_rasa
                ?: ($storeStory?->profil_rasa ?: $pusaka->subjudul);

            $fotoUrl = FotoDestinasi::resolveImageUrl($pusaka->foto)
                ?? $bestStore?->url_foto_utama
                ?? FotoDestinasi::resolveImageUrl('images/hero/hero-arsik-toba.jpg');

            $scoredItems[] = [
                'id' => $pusaka->id,
                'slug' => $pusaka->slug,
                'nama' => $pusaka->nama,
                'subjudul' => $pusaka->subjudul,
                'kategori' => $pusaka->kategori?->nama ?? 'Kuliner Khas Toba',
                'foto_url' => $fotoUrl,
                'status_halal' => $pusaka->status_halal,
                'label_halal' => $pusaka->label_halal,
                'badge_halal_class' => $pusaka->badge_halal_class,
                'level_andaliman' => (int) $pusaka->level_andaliman,
                'label_andaliman' => $pusaka->label_andaliman,
                'karakter_rasa' => $pusaka->karakter_rasa,
                'waktu_terbaik' => $pusaka->waktu_terbaik,
                'kisaran_harga' => (int) $pusaka->kisaran_harga,
                'asal_usul' => $pusaka->asal_usul,
                'waktu_sajian' => $waktuSajian,
                'profil_rasa' => $profilRasa,
                'makna_adat' => $pusaka->makna_adat,
                'istilah_lokal' => $pusaka->istilah_lokal,
                'sudah_dicoba' => in_array($pusaka->id, $userProfile['tried_ids'], true),
                'jejak_count' => (int) ($pusaka->jejak_users_count ?? 0),
                'url_cerita' => route('pusaka.show', $pusaka->slug),
                'kedai_utama' => $bestStore ? [
                    'id' => $bestStore->id,
                    'nama' => $bestStore->nama,
                    'wilayah' => trim(($bestStore->wilayah?->nama_kecamatan ?? '') . ', ' . ($bestStore->wilayah?->kabupaten ?? 'Toba'), ', '),
                    'skor_berbobot' => $bestStore->skor_berbobot,
                    'url' => route('destinasi.show', $bestStore->id),
                ] : null,
                'skor' => $scoreData['score'],
                'alasan_list' => $scoreData['reasons'],
                'alasan_ai' => null,
            ];
        }

        usort($scoredItems, fn (array $a, array $b) => $b['skor'] <=> $a['skor']);

        if ($mode === 'halal') {
            $halalOnly = array_values(array_filter($scoredItems, fn (array $i) => $i['status_halal'] === 'halal'));
            if ($halalOnly !== []) {
                $scoredItems = $halalOnly;
            }
        }

        $engine = 'smart_scoring';
        $engineLabel = 'Rekomendasi Kontekstual (Waktu Toba, Hari Onan, & Selera)';

        $apiKey = (string) config('services.gemini.api_key', '');
        if ($apiKey !== '' && $scoredItems !== []) {
            $aiResult = $this->rerankWithGemini(
                $apiKey,
                (string) config('services.gemini.model', 'gemini-2.5-flash'),
                $scoredItems,
                $waktuLabel,
                $hariIni,
                $mode,
                $suasanaClean,
                $userProfile
            );
            if ($aiResult !== null) {
                $scoredItems = $aiResult;
                $engine = 'gemini_ai';
                $engineLabel = 'Rekomendasi Gemini AI & Konteks Lokal Toba';
            }
        }

        return [
            'engine' => $engine,
            'engine_label' => $engineLabel,
            'mode' => $mode,
            'suasana' => $suasanaClean,
            'waktu_slot' => $waktuSlot,
            'waktu_label' => $waktuLabel,
            'hari_ini' => $hariIni,
            'items' => array_values($scoredItems),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildUserProfile(?User $user, $pusakas): array
    {
        if (!$user) {
            return [
                'is_logged_in' => false,
                'tipe_penilai' => 'wisatawan',
                'tried_ids' => [],
                'liked_karakter' => [],
                'preferred_andaliman' => null,
                'halal_bias' => null,
            ];
        }

        $jejaks = JejakRasaUser::where('user_id', $user->id)->get();
        $triedIds = $jejaks->pluck('hidangan_pusaka_id')->map(fn ($id) => (int) $id)->all();

        $likedIds = $jejaks->where('rating_pribadi', '>=', 4)->pluck('hidangan_pusaka_id')->all();
        $likedPusakas = $pusakas->whereIn('id', $likedIds);
        $likedKarakter = $likedPusakas->pluck('karakter_rasa')->filter()->values()->all();
        $preferredAndaliman = $likedPusakas->isNotEmpty()
            ? (int) round($likedPusakas->avg('level_andaliman'))
            : null;

        $halalReviews = Ulasan::with('destinasi')
            ->where('user_id', $user->id)
            ->where('rating_umum', '>=', 4)
            ->get()
            ->pluck('destinasi.status_halal')
            ->filter();

        $halalBias = $halalReviews->isNotEmpty() && $halalReviews->every(fn ($s) => $s === 'halal')
            ? 'halal'
            : null;

        return [
            'is_logged_in' => true,
            'tipe_penilai' => $user->tipe_penilai ?? 'wisatawan',
            'tried_ids' => $triedIds,
            'liked_karakter' => $likedKarakter,
            'preferred_andaliman' => $preferredAndaliman,
            'halal_bias' => $halalBias,
        ];
    }

    private function pickBestVerifiedStore(HidanganPusaka $pusaka): ?Destinasi
    {
        $candidates = $pusaka->menus
            ->pluck('destinasi')
            ->filter(fn ($d) => $d && $d->status_verifikasi === 'disetujui')
            ->unique('id');

        if ($candidates->isEmpty()) {
            $firstWord = explode(' ', $pusaka->nama)[0] ?? $pusaka->nama;
            $candidates = Destinasi::with(['wilayah', 'fotoUtama', 'ulasans'])
                ->where('status_verifikasi', 'disetujui')
                ->whereHas('menus', fn ($q) => $q->where('nama_menu', 'like', "%{$firstWord}%"))
                ->get();
        }

        return $candidates
            ->sortByDesc(fn ($d) => ($d->skor_berbobot ?? 0) + ($d->is_otentik_batak ? 0.5 : 0))
            ->first();
    }

    private function pickMatchingMenuStory(HidanganPusaka $pusaka)
    {
        foreach ($pusaka->menus as $menu) {
            if ($menu->ceritaBudaya) {
                return $menu->ceritaBudaya;
            }
        }
        return null;
    }

    /**
     * @return array<int, string>
     */
    private function extractIntentTokens(string $suasana): array
    {
        if ($suasana === '') {
            return [];
        }

        $clean = preg_replace('/[^\p{L}\p{N}\s-]+/u', ' ', mb_strtolower($suasana));
        $parts = preg_split('/\s+/', trim((string) $clean)) ?: [];

        return array_values(array_filter($parts, fn (string $w) => mb_strlen($w) >= 3));
    }

    /**
     * @param  array<int, string>  $intentTerms
     * @param  array<string, mixed>  $userProfile
     * @return array{score: float, reasons: array<int, string>}
     */
    private function scoreDish(
        HidanganPusaka $pusaka,
        ?Destinasi $bestStore,
        string $waktuSlot,
        string $hariIni,
        $onansHariIni,
        string $mode,
        array $intentTerms,
        array $userProfile
    ): array {
        $score = 10.0;
        $reasons = [];

        if ($pusaka->waktu_terbaik === $waktuSlot) {
            $score += 32;
            $reasons[] = match ($waktuSlot) {
                'pagi' => 'Pas dinikmati untuk sarapan pagi Toba',
                'siang' => 'Sajian utama favorit untuk jam makan siang',
                default => 'Cocok untuk suasana sore hingga malam di kaldera',
            };
        }

        $nameTokens = array_values(array_filter(
            preg_split('/\s+/', mb_strtolower(str_replace(['(', ')', '&', '-'], ' ', $pusaka->nama))) ?: [],
            fn (string $tok) => mb_strlen($tok) >= 4 && !in_array($tok, ['ikan', 'mas', 'kuah', 'tepung', 'beras', 'keju', 'susu', 'kerbau', 'rempah', 'adat', 'non', 'halal', 'aso'], true)
        ));
        foreach ($onansHariIni as $onan) {
            $sajianLower = mb_strtolower((string) $onan->sajian_khas);
            foreach ($nameTokens as $tok) {
                if (str_contains($sajianLower, $tok)) {
                    $score += 22;
                    $reasons[] = "Tersedia di {$onan->nama_pasar} (Onan hari {$hariIni})";
                    break 2;
                }
            }
        }

        if ($mode === 'halal' && $pusaka->status_halal === 'halal') {
            $score += 55;
            $reasons[] = 'Terverifikasi 100% Halal';
        } elseif ($mode === 'pemula') {
            if ((int) $pusaka->level_andaliman === 1) {
                $score += 50;
                $reasons[] = 'Ramah pemula tanpa sensasi pedas menyengat';
            } elseif ((int) $pusaka->level_andaliman === 2) {
                $score += 24;
                $reasons[] = 'Getar andaliman tingkat sedang';
            }
        } elseif ($mode === 'andaliman') {
            if ((int) $pusaka->level_andaliman >= 3) {
                $score += 55;
                $reasons[] = 'Menonjolkan getar andaliman kuat khas Toba';
            } elseif ((int) $pusaka->level_andaliman === 2) {
                $score += 20;
            }
        } elseif ($mode === 'adat') {
            $adatKeywords = ['arsik', 'naniura', 'ombus', 'lappet', 'dali', 'saksang'];
            $namaLower = mb_strtolower($pusaka->nama);
            foreach ($adatKeywords as $ak) {
                if (str_contains($namaLower, $ak)) {
                    $score += 40;
                    $reasons[] = 'Memiliki peran penting dalam tata adat Dalihan Na Tolu';
                    break;
                }
            }
        }

        if ($userProfile['is_logged_in']) {
            $isTried = in_array($pusaka->id, $userProfile['tried_ids'], true);
            if ($mode === 'belum_dicoba' && !$isTried) {
                $score += 48;
                $reasons[] = 'Belum ada di Daftar Cicip Anda';
            } elseif (!$isTried) {
                $score += 12;
                $reasons[] = 'Rekomendasi eksplorasi baru untuk Daftar Cicip Anda';
            }

            if (in_array($pusaka->karakter_rasa, $userProfile['liked_karakter'], true)) {
                $score += 16;
                $reasons[] = 'Selaras dengan karakter rasa yang Anda sukai';
            }
            if ($userProfile['halal_bias'] === 'halal' && $pusaka->status_halal === 'halal') {
                $score += 18;
            }
            if ($userProfile['preferred_andaliman'] !== null && (int) $pusaka->level_andaliman === $userProfile['preferred_andaliman']) {
                $score += 10;
            }
        } elseif ($userProfile['tipe_penilai'] === 'wisatawan' && $mode === 'otomatis' && (int) $pusaka->level_andaliman <= 2) {
            $score += 6;
        }

        if ($bestStore && $bestStore->skor_berbobot !== null) {
            $score += min(18, $bestStore->skor_berbobot * 3.2);
            $reasons[] = 'Skor berbobot warga lokal ' . number_format($bestStore->skor_berbobot, 1) . '/5';
        }

        if ($intentTerms !== []) {
            $searchable = mb_strtolower(implode(' ', [
                $pusaka->nama,
                $pusaka->subjudul,
                $pusaka->label_halal,
                $pusaka->karakter_rasa,
                $pusaka->waktu_terbaik,
                $pusaka->asal_usul,
                $pusaka->waktu_sajian_detail ?? '',
                $pusaka->profil_rasa ?? '',
                $pusaka->makna_adat,
                $bestStore?->wilayah?->kabupaten ?? '',
            ]));

            $hits = 0;
            foreach ($intentTerms as $token) {
                if (str_contains($searchable, $token)) {
                    $hits++;
                }
            }
            if ($hits > 0) {
                $score += $hits * 22;
                $reasons[] = 'Cocok dengan kata kunci keinginan Anda';
            }
        }

        if ($reasons === []) {
            $reasons[] = 'Kuliner khas unggulan dengan catatan budaya terverifikasi';
        }

        return [
            'score' => round($score, 2),
            'reasons' => array_values(array_unique($reasons)),
        ];
    }

    /**
     * Rerank dan beri kalimat alasan ringkas menggunakan Gemini API bila kunci aktif.
     * Kembali ke urutan lokal secara aman apabila API gagal atau tidak mengembalikan JSON valid.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<string, mixed>  $userProfile
     * @return array<int, array<string, mixed>>|null
     */
    private function rerankWithGemini(
        string $apiKey,
        string $model,
        array $items,
        string $waktuLabel,
        string $hariIni,
        string $mode,
        string $suasana,
        array $userProfile
    ): ?array {
        $catalogDigest = array_map(fn (array $item) => [
            'id' => $item['id'],
            'nama' => $item['nama'],
            'status_halal' => $item['label_halal'],
            'andaliman' => $item['label_andaliman'],
            'waktu_terbaik' => $item['waktu_terbaik'],
            'karakter_rasa' => $item['karakter_rasa'],
            'ringkasan_rasa' => Str::limit((string) $item['profil_rasa'], 120),
            'sudah_dicoba' => $item['sudah_dicoba'],
        ], $items);

        $contextPayload = [
            'waktu_sekarang_toba' => $waktuLabel,
            'hari_ini' => $hariIni,
            'mode_preferensi' => $mode,
            'permintaan_suasana_user' => $suasana !== '' ? $suasana : 'Tidak ada input khusus',
            'peran_user' => $userProfile['tipe_penilai'],
            'daftar_hidangan' => $catalogDigest,
        ];

        $instruction = 'Anda kurator kuliner Danau Toba. Urutkan seluruh id hidangan dari daftar_hidangan '
            . 'dari yang paling cocok untuk konteks pengguna saat ini, lalu tulis satu alasan singkat (maksimal 18 kata, '
            . 'bahasa Indonesia natural, tanpa karakter em dash) untuk setiap id berdasarkan fakta di daftar_hidangan. '
            . 'Kembalikan JSON valid persis berbentuk: {"ranked":[{"id":1,"alasan":"..."}]}.';

        try {
            $endpoint = sprintf(
                'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
                urlencode($model),
                urlencode($apiKey)
            );

            $response = Http::timeout(4)->post($endpoint, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $instruction . "\n\nDATA:\n" . json_encode($contextPayload, JSON_UNESCAPED_UNICODE)],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.3,
                ],
            ]);

            if (!$response->successful()) {
                return null;
            }

            $text = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
            $decoded = json_decode($text, true);
            $ranked = is_array($decoded) ? ($decoded['ranked'] ?? null) : null;
            if (!is_array($ranked) || $ranked === []) {
                return null;
            }

            $byId = [];
            foreach ($items as $item) {
                $byId[$item['id']] = $item;
            }

            $ordered = [];
            foreach ($ranked as $entry) {
                $id = (int) ($entry['id'] ?? 0);
                if (!isset($byId[$id])) {
                    continue;
                }
                $item = $byId[$id];
                $reasonText = trim(str_replace('—', '-', (string) ($entry['alasan'] ?? '')));
                if ($reasonText !== '') {
                    $item['alasan_ai'] = $reasonText;
                    array_unshift($item['alasan_list'], $reasonText);
                    $item['alasan_list'] = array_values(array_unique($item['alasan_list']));
                }
                $ordered[] = $item;
                unset($byId[$id]);
            }

            foreach ($byId as $remaining) {
                $ordered[] = $remaining;
            }

            return $ordered;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
