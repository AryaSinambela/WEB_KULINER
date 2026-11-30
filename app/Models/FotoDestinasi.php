<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FotoDestinasi extends Model
{
    protected $table = 'foto_destinasi';
    public $timestamps = false;
    protected $guarded = [];

    public function getUrlFotoAttribute(): ?string
    {
        return self::resolveImageUrl($this->path_foto);
    }

    public static function resolveImageUrl(?string $path, ?string $fallback = null): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // 1. Jika mengarah ke folder public/images/...
        if (str_starts_with($path, 'images/')) {
            if (self::isRasterImageFile(public_path($path))) {
                return asset($path);
            }

            $base = preg_replace('/\.(jpg|jpeg|png|webp|svg)$/i', '', $path);

            // Cek jika tersedia foto raster asli dengan ekstensi lain (.webp, .jpg, .jpeg, .png)
            foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
                if (self::isRasterImageFile(public_path("{$base}.{$ext}"))) {
                    return asset("{$base}.{$ext}");
                }
            }

            return null;
        }

        // 2. Jika hasil upload form (storage/app/public/...)
        if (self::isRasterImageFile(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        if (self::isRasterImageFile(public_path($path))) {
            return asset($path);
        }

        return null;
    }

    private static function isRasterImageFile(string $fullPath): bool
    {
        if (!is_file($fullPath) || @filesize($fullPath) === 0) {
            return false;
        }

        if (strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) === 'svg') {
            return false;
        }

        // Pastikan file berekstensi raster tidak sebenarnya berisi markup SVG placeholder
        $header = @file_get_contents($fullPath, false, null, 0, 200);
        if ($header === false || stripos($header, '<svg') !== false || stripos($header, '<?xml') !== false) {
            return false;
        }

        return true;
    }
}