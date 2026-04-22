<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\ProjectModel;
use App\Models\PostModel;
use App\Models\PageModel;
use App\Models\SettingsModel;

class GenerateContent extends BaseCommand
{
    protected $group       = 'Content';
    protected $name        = 'content:generate';
    protected $description = 'Generates sitemap.xml and llms.txt files.';

    public function run(array $params): void
    {
        helper('text');

        CLI::write('Starting content generation...', 'yellow');

        $publicPath = $this->resolvePublicPath();
        CLI::write('  Web root: ' . $publicPath, 'dark_gray');

        // Query each model once and reuse the data
        $projects = (new ProjectModel())->findAll();
        $posts    = (new PostModel())->findAll();
        $pages    = (new PageModel())->findAll();

        $this->generateSitemap($projects, $posts, $pages, $publicPath);
        $this->generateLlmsTxt($projects, $posts, $pages, $publicPath);

        // Clear page cache so updated content is served immediately
        cache()->clean();
        CLI::write('Page cache cleared.', 'white');

        CLI::write('Content generation completed!', 'green');
    }

    // -------------------------------------------------------------------------
    // Path resolver
    // -------------------------------------------------------------------------

    /**
     * Resolve the web-root (public) directory where sitemap.xml / llms.txt
     * should be written.
     *
     * Resolution order:
     *  1. PUBLIC_HTML_PATH env variable – absolute path set in .env (shared hosting)
     *  2. <project-root>/public_html/   – standard layout of this project
     *  3. <project-root>/public/        – vanilla CI4 layout fallback
     *  4. FCPATH                        – CI4's front-controller directory
     */
    private function resolvePublicPath(): string
    {
        // 1. Explicit override via .env
        $envPath = env('PUBLIC_HTML_PATH', '');
        if ($envPath !== '' && is_dir($envPath)) {
            return rtrim($envPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        }

        // 2. <project-root>/public_html
        $projectPublicHtml = rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'public_html' . DIRECTORY_SEPARATOR;
        if (is_dir($projectPublicHtml)) {
            return $projectPublicHtml;
        }

        // 3. <project-root>/public  (vanilla CI4)
        $projectPublic = rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR;
        if (is_dir($projectPublic)) {
            return $projectPublic;
        }

        // 4. FCPATH fallback
        return FCPATH;
    }

    // -------------------------------------------------------------------------
    // Sitemap
    // -------------------------------------------------------------------------

    /**
     * Generate sitemap.xml with all public URLs.
     */
    protected function generateSitemap(array $projects, array $posts, array $pages, string $publicPath): void
    {
        CLI::write('Generating sitemap.xml...', 'white');

        $baseUrl = rtrim(base_url(), '/') . '/';
        $today   = date('Y-m-d');
        $urls    = [];

        // Static pages
        $urls[] = ['loc' => $baseUrl,              'lastmod' => $today, 'priority' => '1.0', 'changefreq' => 'daily'];
        $urls[] = ['loc' => $baseUrl . 'contact',  'lastmod' => $today, 'priority' => '0.8', 'changefreq' => 'daily'];
        $urls[] = ['loc' => $baseUrl . 'projects', 'lastmod' => $today, 'priority' => '0.9', 'changefreq' => 'daily'];
        $urls[] = ['loc' => $baseUrl . 'posts',    'lastmod' => $today, 'priority' => '0.9', 'changefreq' => 'daily'];

        // Dynamic projects
        foreach ($projects as $project) {
            $urls[] = [
                'loc'        => $baseUrl . 'projects/' . $project['slug'],
                'lastmod'    => date('Y-m-d', strtotime($project['updated_at'] ?? $project['created_at'])),
                'priority'   => '0.85',
                'changefreq' => 'daily',
            ];
        }

        // Dynamic posts
        foreach ($posts as $post) {
            $urls[] = [
                'loc'        => $baseUrl . 'posts/' . $post['slug'],
                'lastmod'    => date('Y-m-d', strtotime($post['updated_at'] ?? $post['created_at'])),
                'priority'   => '0.75',
                'changefreq' => 'daily',
            ];
        }

        // Dynamic pages
        foreach ($pages as $page) {
            $urls[] = [
                'loc'        => $baseUrl . 'page/' . $page['slug'],
                'lastmod'    => date('Y-m-d', strtotime($page['updated_at'] ?? $page['created_at'])),
                'priority'   => '0.65',
                'changefreq' => 'daily',
            ];
        }

        // Build XML
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $url) {
            $xml .= '  <url>' . PHP_EOL;
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8') . '</loc>' . PHP_EOL;
            $xml .= '    <lastmod>' . $url['lastmod'] . '</lastmod>' . PHP_EOL;
            $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . PHP_EOL;
            $xml .= '    <priority>' . $url['priority'] . '</priority>' . PHP_EOL;
            $xml .= '  </url>' . PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        $dest = $publicPath . 'sitemap.xml';

        if (file_put_contents($dest, $xml) !== false) {
            CLI::write('  sitemap.xml written to ' . $dest . ' (' . count($urls) . ' URLs).', 'green');
        } else {
            CLI::error('  Failed to write sitemap.xml to ' . $dest);
        }
    }

    // -------------------------------------------------------------------------
    // LLMs.txt
    // -------------------------------------------------------------------------

    /**
     * Generate llms.txt for LLM-friendly site description.
     */
    protected function generateLlmsTxt(array $projects, array $posts, array $pages, string $publicPath): void
    {
        CLI::write('Generating llms.txt...', 'white');

        $settingsModel = new SettingsModel();
        $siteName      = $settingsModel->getValue('site_name') ?? 'Constructions Innovation';
        $desc          = $settingsModel->getValue('meta_description') ?? 'A leading construction innovation company.';

        $lines   = [];
        $lines[] = "# {$siteName}";
        $lines[] = '';
        $lines[] = $desc;
        $lines[] = '';

        // Projects
        if (! empty($projects)) {
            $lines[] = '## Projets';
            foreach ($projects as $project) {
                $summary = $this->cleanSummary($project['description'] ?? $project['content'] ?? '');
                $lines[] = '- [' . $project['title'] . '](' . base_url('projects/' . $project['slug']) . '): ' . $summary;
            }
            $lines[] = '';
        }

        // Posts
        if (! empty($posts)) {
            $lines[] = '## Articles';
            foreach ($posts as $post) {
                $summary = $this->cleanSummary($post['content'] ?? '');
                $lines[] = '- [' . $post['title'] . '](' . base_url('posts/' . $post['slug']) . '): ' . $summary;
            }
            $lines[] = '';
        }

        // Pages
        if (! empty($pages)) {
            $lines[] = '## Pages';
            foreach ($pages as $page) {
                $lines[] = '- [' . $page['title'] . '](' . base_url('page/' . $page['slug']) . ')';
            }
            $lines[] = '';
        }

        $content = implode("\n", $lines);
        $dest    = $publicPath . 'llms.txt';
        $total   = count($projects) + count($posts) + count($pages);

        if (file_put_contents($dest, $content) !== false) {
            CLI::write('  llms.txt written to ' . $dest . ' (' . $total . ' entries).', 'green');
        } else {
            CLI::error('  Failed to write llms.txt to ' . $dest);
        }
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Strip HTML, collapse whitespace, decode entities, and truncate to ~25 words.
     */
    private function cleanSummary(string $html, int $words = 25): string
    {
        $text  = strip_tags($html);
        $text  = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text  = preg_replace('/\s+/', ' ', $text);
        $text  = trim($text);
        $parts = explode(' ', $text);

        if (count($parts) > $words) {
            $text = implode(' ', array_slice($parts, 0, $words)) . '…';
        }

        return $text;
    }
}