<?php

namespace App\Libraries;

use Modules\Locations\Models\CityModel;

/**
 * Builds sitemap.xml for the public pages.
 * Used by the /sitemap.xml route (when no static file exists) and by admin > Sitemap.
 */
class SitemapBuilder
{
    public const SERVICE_SLUGS = [
        'business-registration', 'gst-registration', 'income-tax-itr', 'accounting-bookkeeping',
        'financial-planning-business-strategy', 'msme-udyam', 'project-finance', 'payroll', 'cfo-services',
    ];

    private const STATIC_PAGES = [
        '', 'about', 'services', 'blog', 'faqs', 'contact', 'privacy-policy', 'terms-and-conditions',
        'locations', 'reviews', 'what-we-do', 'how-we-work', 'why-us',
    ];

    /** @return array<int, array{path:string, lastmod:string}> */
    public function entries(): array
    {
        $today = date('Y-m-d');
        $rows  = [];
        foreach (self::STATIC_PAGES as $path) {
            $rows[] = ['path' => $path, 'lastmod' => $today];
        }

        $citySlugs = array_keys((new CityModel())->getAll());
        foreach ($citySlugs as $slug) {
            $rows[] = ['path' => 'business-consultants-in-' . $slug, 'lastmod' => $today];
        }
        foreach (self::SERVICE_SLUGS as $slug) {
            $rows[] = ['path' => 'services/' . $slug, 'lastmod' => $today];
        }
        foreach ($citySlugs as $citySlug) {
            foreach (CityModel::SERVICE_SLUGS as $serviceSlug => $seoSlug) {
                if (CityModel::hasServicePage($citySlug, $serviceSlug)) {
                    $rows[] = ['path' => $seoSlug . '-in-' . $citySlug, 'lastmod' => $today];
                }
            }
        }

        foreach (array_keys(CityModel::landingPages()) as $slug) {
            $rows[] = ['path' => $slug, 'lastmod' => $today];
        }

        // Blog articles written in admin
        foreach (db_connect()->table('blog')->select('slug, b_id, timestamp')->orderBy('b_id', 'DESC')->get()->getResultArray() as $post) {
            $rows[] = [
                'path'    => 'blog/' . (($post['slug'] ?? '') !== '' ? $post['slug'] : $post['b_id']),
                'lastmod' => !empty($post['timestamp']) ? date('Y-m-d', strtotime($post['timestamp'])) : $today,
            ];
        }

        return $rows;
    }

    public function xml(): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($this->entries() as $row) {
            $loc = $row['path'] === '' ? base_url() : base_url($row['path']);
            $xml .= '  <url><loc>' . esc($loc) . '</loc><lastmod>' . $row['lastmod'] . '</lastmod></url>' . "\n";
        }

        return $xml . '</urlset>' . "\n";
    }

    public static function file(): string
    {
        return FCPATH . 'sitemap.xml';
    }

    /** Writes public/sitemap.xml. Returns the number of URLs, or -1 when the file cannot be written. */
    public function write(): int
    {
        $xml = $this->xml();
        if (@file_put_contents(self::file(), $xml) === false) {
            return -1;
        }

        return substr_count($xml, '<url>');
    }
}
