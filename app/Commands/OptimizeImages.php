<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Libraries\ImageOptimizer;

class OptimizeImages extends BaseCommand
{
    protected $group       = 'Content';
    protected $name        = 'images:optimize';
    protected $description = 'Pre-generates WebP/AVIF versions of all existing upload images.';

    public function run(array $params)
    {
        if (!ImageOptimizer::isAvailable()) {
            CLI::error('Imagick extension is not installed. Cannot optimize images.');
            return;
        }

        $optimizer = new ImageOptimizer();
        $formats   = $optimizer->supportedFormats();

        if (empty($formats)) {
            CLI::error('No output formats (WebP/AVIF) are supported by the installed Imagick.');
            return;
        }

        CLI::write('Supported formats: ' . implode(', ', $formats), 'green');
        CLI::write('Scanning uploads directory...', 'yellow');

        $uploadsDir = FCPATH . 'uploads';
        if (!is_dir($uploadsDir)) {
            CLI::error('Uploads directory not found: ' . $uploadsDir);
            return;
        }

        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'tif'];
        $files      = $this->findImages($uploadsDir, $extensions);

        if (empty($files)) {
            CLI::write('No images found to optimize.', 'yellow');
            return;
        }

        CLI::write(count($files) . ' images found. Starting optimization...', 'white');

        $optimized = 0;
        $skipped   = 0;
        $failed    = 0;

        foreach ($files as $absolutePath) {
            // Convert absolute path to relative path from public_html
            $relativePath = str_replace(rtrim(FCPATH, '/') . '/', '', $absolutePath);

            try {
                $result = $optimizer->optimize($relativePath);
                if ($result !== $relativePath) {
                    $optimized++;
                    CLI::write("  ✓ {$relativePath} → {$result}", 'green');
                } else {
                    $skipped++;
                    CLI::write("  - {$relativePath} (skipped/unchanged)", 'light_gray');
                }
            } catch (\Exception $e) {
                $failed++;
                CLI::write("  ✗ {$relativePath}: " . $e->getMessage(), 'red');
            }
        }

        CLI::newLine();
        CLI::write("Done! Optimized: {$optimized}, Skipped: {$skipped}, Failed: {$failed}", 'green');
    }

    /**
     * Recursively find image files in a directory.
     */
    protected function findImages(string $dir, array $extensions): array
    {
        $files = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (in_array($ext, $extensions)) {
                $files[] = $file->getPathname();
            }
        }

        sort($files);
        return $files;
    }
}
