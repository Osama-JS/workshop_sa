<?php

namespace App\Console\Commands;

use App\Models\HeroSlide;
use App\Models\Portfolio;
use App\Models\PortfolioAttachment;
use App\Models\Service;
use App\Services\ImageOptimizerService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ConvertImagesToWebp extends Command
{
    protected $signature = 'images:to-webp {--quality=82 : WebP compression quality (1-100)} {--max-width=1600 : Maximum image width in px} {--delete-originals : Delete original JPG/PNG files after successful conversion}';

    protected $description = 'Convert existing JPG/PNG images in services, portfolios, and hero slides to WebP and update database paths.';

    public function handle(ImageOptimizerService $optimizer): int
    {
        if (!function_exists('imagewebp')) {
            $this->error('PHP GD WebP support (imagewebp) is not enabled on this server.');
            return self::FAILURE;
        }

        $quality = (int) $this->option('quality');
        $maxWidth = (int) $this->option('max-width');
        $deleteOriginals = (bool) $this->option('delete-originals');
        $disk = Storage::disk('public');

        $converted = 0;

        $process = function (?string $currentPath) use ($optimizer, $disk, $quality, $maxWidth, $deleteOriginals, &$converted): ?string {
            if (empty($currentPath) || str_starts_with($currentPath, 'http')) {
                return $currentPath;
            }
            $ext = strtolower(pathinfo($currentPath, PATHINFO_EXTENSION));
            if ($ext === 'webp' || !in_array($ext, ['jpg', 'jpeg', 'png'])) {
                return $currentPath;
            }
            if (!$disk->exists($currentPath)) {
                return $currentPath;
            }

            $newPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', $currentPath);
            $ok = $optimizer->convertFileToWebp(
                $disk->path($currentPath),
                $disk->path($newPath),
                $maxWidth,
                $quality
            );

            if ($ok) {
                if ($deleteOriginals) {
                    $disk->delete($currentPath);
                }
                $converted++;
                return $newPath;
            }

            return $currentPath;
        };

        foreach (Service::whereNotNull('image')->get() as $service) {
            $new = $process($service->image);
            if ($new !== $service->image) {
                $service->update(['image' => $new]);
            }
        }

        foreach (Portfolio::whereNotNull('main_image')->get() as $portfolio) {
            $new = $process($portfolio->main_image);
            if ($new !== $portfolio->main_image) {
                $portfolio->update(['main_image' => $new]);
            }
        }

        foreach (PortfolioAttachment::where('media_type', 'image')->get() as $att) {
            $new = $process($att->file_path);
            if ($new !== $att->file_path) {
                $att->update(['file_path' => $new]);
            }
        }

        foreach (HeroSlide::whereNotNull('image')->get() as $slide) {
            $new = $process($slide->image);
            if ($new !== $slide->image) {
                $slide->update(['image' => $new]);
            }
        }

        $this->info("Converted {$converted} image(s) to WebP successfully.");
        return self::SUCCESS;
    }
}
