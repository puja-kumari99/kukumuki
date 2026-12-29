<?php

namespace Modules\Locations\Models;

/**
 * City pages served at /business-consultants-in-{slug}.
 * The text of each page is in Modules/Locations/Content/{slug}.md.
 * The office is in Hyderabad, so the Hyderabad page describes in-person support and the
 * other pages describe remote support. Do not add local addresses, clients or reviews
 * unless they are real.
 *
 * To add a city: add it here and create its .md file.
 */
class CityModel
{
    private array $cities = [
        'hyderabad' => ['name' => 'Hyderabad'],
        'mumbai' => ['name' => 'Mumbai'],
        'delhi' => ['name' => 'Delhi'],
        'bengaluru' => ['name' => 'Bengaluru'],
        'chennai' => ['name' => 'Chennai'],
        'kolkata' => ['name' => 'Kolkata'],
        'pune' => ['name' => 'Pune'],
        'ahmedabad' => ['name' => 'Ahmedabad'],
        'jaipur' => ['name' => 'Jaipur'],
        'surat' => ['name' => 'Surat'],
        'lucknow' => ['name' => 'Lucknow'],
    ];

    /**
     * City service pages, served at /{seo-slug}-in-{city}, e.g. /gst-registration-in-mumbai.
     * Keys are the service slugs of ServiceModel. The text of each page is in
     * Modules/Locations/Content/services/{city}/{service-slug}.md and every city has its own text.
     * A page without a file is not linked or listed in the sitemap; its card links to the general service page.
     */
    public const SERVICE_SLUGS = [
        'business-registration'                => 'company-registration',
        'gst-registration'                     => 'gst-registration',
        'income-tax-itr'                       => 'income-tax-return-filing',
        'accounting-bookkeeping'               => 'accounting-and-bookkeeping-services',
        'financial-planning-business-strategy' => 'business-financial-planning',
        'msme-udyam'                           => 'udyam-registration',
        'project-finance'                      => 'project-finance-consultants',
        'payroll'                              => 'payroll-services',
        'cfo-services'                         => 'virtual-cfo-services',
    ];

    /**
     * Hyderabad landing pages served at /{slug}, text in Content/landing/{slug}.md.
     * Value: the service whose enquiry form and related links the page uses.
     */
    public const LANDING_PAGES = [
        'ca-services-in-hyderabad'                          => 'accounting-bookkeeping',
        'tax-consultant-in-hyderabad'                       => 'income-tax-itr',
        'gst-consultant-in-hyderabad'                       => 'gst-registration',
        'llp-registration-in-hyderabad'                     => 'business-registration',
        'private-limited-company-registration-in-hyderabad' => 'business-registration',
        'chartered-accountant-in-hyderabad'                 => 'accounting-bookkeeping',
        'chartered-accountant-firms-in-hyderabad'           => 'accounting-bookkeeping',
        'ca-firms-in-hyderabad'                             => 'accounting-bookkeeping',
        'gst-registration-near-me'                          => 'gst-registration',
        'gst-for-house-registration-in-hyderabad'          => 'gst-registration',
        'ca-companies-in-hyderabad'                         => 'accounting-bookkeeping',
        'ca-firms-in-ameerpet-hyderabad'                    => 'accounting-bookkeeping',
        'ca-firms-in-banjara-hills-hyderabad'               => 'accounting-bookkeeping',
        'ca-firms-in-madhapur-hyderabad'                    => 'accounting-bookkeeping',
        'cost-accountant-in-hyderabad'                      => 'accounting-bookkeeping',
        'chartered-accountants-in-secunderabad'         => 'accounting-bookkeeping',
        'gst-registration-charges-in-hyderabad'          => 'gst-registration',
        'llc-registration'                               => 'business-registration',
        'big-four-accounting-firms'                      => 'accounting-bookkeeping',
        'food-licence-registration-in-hyderabad'         => 'business-registration',
        'labour-licence-registration-in-hyderabad'       => 'business-registration',
    ];

    public static function landingFile(string $slug): string
    {
        return APPPATH . 'Modules/Locations/Content/landing/' . basename($slug) . '.md';
    }

    /** Landing pages that have a text file, slug => service slug */
    public static function landingPages(): array
    {
        return array_filter(self::LANDING_PAGES, static fn ($service, $slug) => is_file(self::landingFile($slug)), ARRAY_FILTER_USE_BOTH);
    }

    public function getAll(): array
    {
        return $this->cities;
    }

    public function getBySlug(string $slug): ?array
    {
        return isset($this->cities[$slug]) ? $this->cities[$slug] + ['slug' => $slug] : null;
    }

    public static function serviceFile(string $citySlug, string $serviceSlug): string
    {
        return APPPATH . 'Modules/Locations/Content/services/' . basename($citySlug) . '/' . basename($serviceSlug) . '.md';
    }

    public static function hasServicePage(string $citySlug, string $serviceSlug): bool
    {
        return isset(self::SERVICE_SLUGS[$serviceSlug]) && is_file(self::serviceFile($citySlug, $serviceSlug));
    }

    /** e.g. /gst-registration-in-mumbai */
    public static function serviceUrl(string $citySlug, string $serviceSlug): string
    {
        return site_url(self::SERVICE_SLUGS[$serviceSlug] . '-in-' . $citySlug);
    }
}
