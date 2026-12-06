<?php

namespace App\Services;

use App\Models\ArticleImage;
use Illuminate\Support\Facades\File;

class ArticleGalleryStorageService
{
    /**
     * Target maksimal kapasitas penyimpanan galeri: 16 GB (16 * 1024^3 bytes).
     */
    public const TARGET_CAPACITY_BYTES = 17179869184; // 16 GB = 16.384 MB

    /**
     * Maksimal foto per pemilihan/upload dan maksimal ukuran per foto.
     */
    public const MAX_FILES_PER_BATCH = 25;
    public const MAX_FILE_SIZE_BYTES = 20971520; // 20 MB

    /**
     * Hitung statistik kapasitas penyimpanan galeri secara akurat
     * berdasarkan file yang benar-benar tersimpan di database & filesystem.
     */
    public function getStorageStats(): array
    {
        $usedBytes = 0;
        $totalFiles = 0;

        // Ambil seluruh record ArticleImage; hindari penghitungan ganda & verifikasi file fisik
        $images = ArticleImage::query()->select(['id', 'image_path', 'file_size'])->get();
        $countedPaths = [];

        foreach ($images as $img) {
            if (!$img->image_path || isset($countedPaths[$img->image_path])) {
                continue;
            }

            $fullPath = public_path('images/' . $img->image_path);
            if (!File::exists($fullPath) || !File::isFile($fullPath)) {
                // File fisik tidak ada di disk; jangan dihitung sebagai pemakaian storage
                continue;
            }

            $countedPaths[$img->image_path] = true;
            $actualSize = (int) File::size($fullPath);

            // Sinkronkan file_size di DB jika masih 0/berbeda agar konsisten
            if ((int) $img->file_size !== $actualSize) {
                ArticleImage::where('id', $img->id)->update(['file_size' => $actualSize]);
            }

            $usedBytes += $actualSize;
            $totalFiles++;
        }

        $targetBytes = self::TARGET_CAPACITY_BYTES;
        $remainingBytes = max(0, $targetBytes - $usedBytes);

        // Periksa kapasitas disk server aktual
        $galleryDir = public_path('images/articles/gallery');
        if (!File::isDirectory($galleryDir)) {
            $galleryDir = public_path('images');
        }
        $diskFreeRaw = @disk_free_space($galleryDir);
        $diskFreeBytes = $diskFreeRaw !== false ? (int) $diskFreeRaw : null;

        $isDiskLimited = $diskFreeBytes !== null && $diskFreeBytes < $remainingBytes;
        $effectiveRemainingBytes = $diskFreeBytes !== null
            ? min($remainingBytes, $diskFreeBytes)
            : $remainingBytes;

        $percentage = $targetBytes > 0
            ? min(100, round(($usedBytes / $targetBytes) * 100, 2))
            : 0;

        return [
            'used_bytes'                => $usedBytes,
            'used_formatted'            => self::formatBytes($usedBytes),
            'target_bytes'              => $targetBytes,
            'target_formatted'          => '16 GB',
            'remaining_bytes'           => $remainingBytes,
            'remaining_formatted'       => self::formatBytes($remainingBytes),
            'effective_remaining_bytes' => $effectiveRemainingBytes,
            'disk_free_bytes'           => $diskFreeBytes,
            'disk_free_formatted'       => $diskFreeBytes !== null ? self::formatBytes($diskFreeBytes) : 'Tidak diketahui',
            'is_disk_limited'           => $isDiskLimited,
            'percentage'                => $percentage,
            'percentage_formatted'      => number_format($percentage, 2, ',', '.') . '%',
            'total_files'               => $totalFiles,
        ];
    }

    /**
     * Periksa apakah penambahan sejumlah bytes masih muat di kapasitas galeri & disk server.
     */
    public function hasCapacityFor(int $additionalBytes): array
    {
        $stats = $this->getStorageStats();

        if ($additionalBytes > $stats['remaining_bytes']) {
            return [
                'allowed' => false,
                'message' => 'Kapasitas penyimpanan galeri (16 GB) tidak mencukupi. Tersisa ' . $stats['remaining_formatted'] . '.',
                'stats'   => $stats,
            ];
        }

        if ($stats['disk_free_bytes'] !== null && $additionalBytes > $stats['disk_free_bytes']) {
            return [
                'allowed' => false,
                'message' => 'Kapasitas disk server tidak mencukupi. Tersisa ' . $stats['disk_free_formatted'] . ' pada server.',
                'stats'   => $stats,
            ];
        }

        return [
            'allowed' => true,
            'message' => null,
            'stats'   => $stats,
        ];
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 KB';
        }

        $gb = 1073741824;
        $mb = 1048576;
        $kb = 1024;

        if ($bytes >= $gb) {
            return number_format($bytes / $gb, 2, ',', '.') . ' GB';
        }
        if ($bytes >= $mb) {
            return number_format($bytes / $mb, 2, ',', '.') . ' MB';
        }

        return number_format(max(1, $bytes / $kb), 2, ',', '.') . ' KB';
    }
}
