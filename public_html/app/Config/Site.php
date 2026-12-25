<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    /**
     * Single Unified Company Configuration (CI3 $comp format)
     * Ab aapko 2 jagah define karne ki bilkul zaroorat nahi hai.
     * Sirf is EK jagah details change kijiye, pure project (Controller, Views, Header, Footer, Schema) me apply ho jayega!
     */
    public $comp = [
        'company3'      => 'Kukumuki Business Consulting Pvt. Ltd.',
        'companydomain' => 'kukumukibc.in',
        'phone'         => '+91 92814 02235',
        'phonehtml'     => 'href="tel:+919281402235"',
        'mail'          => '',
        'mailhtml'      => '',
        'replyToMail'   => '',
        'whatsapp'      => '919281402235',
        'whatsapphtml'  => 'https://wa.me/919281402235',
        'address'       => 'MIG-76, D R Colony-1, KPHB Colony, beside GHMC NTR Park, JNTU, Hyderabad, Telangana, India - 500072',
        'address1'      => 'MIG-76, D R Colony-1, KPHB Colony',
        'address2'      => 'Beside GHMC NTR Park, JNTU, Hyderabad',
        'addressRegion' => 'Telangana',
        'postalCode'    => '500072',
        'companystate'  => 'Telangana',
        'themeColor'    => '#1d4ed8',
        'tagline'       => 'Business-first consulting for clearer decisions and steady growth.',
        'facebookhtml'  => 'https://www.facebook.com/kukumukiconsultants',
        'instagramhtml' => 'https://www.instagram.com/kukumukiconsultants/',
        'youtubehtml'   => 'https://www.youtube.com/@KukumukiBusinessConsulting',
        'googlehtml'    => 'https://share.google/fvHjmFaQl2aISXXr1',
    ];

    /**
     * Banner of every service page: badge and rating, shown on all of them.
     * IMPORTANT: the rating, prices and counts here and in $servicePages are sample values.
     * Replace them with the real figures before the site goes live. An empty value is hidden.
     */
    public array $serviceBanner = [
        'badge'  => '',
        'rating' => '4.5/5 Google Rating',
    ];

    /**
     * Banner details of each service page.
     * heading  : page heading (empty = "{service name} in India")
     * experts  : chip under the form, e.g. 'Verified GST Experts'
     * count    : chip under the form, e.g. '50K+ GST Returns Filed'
     */
    public array $servicePages = [
        'gst-registration' => [
            'heading'  => 'GST Registration Online in India',
            'experts'  => 'Verified GST Experts',
            'count'    => '50K+ GST Returns Filed',
        ],
        'business-registration'                => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'income-tax-itr'                       => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'accounting-bookkeeping'               => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'financial-planning-business-strategy' => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'msme-udyam'                           => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'project-finance'                      => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'payroll'                              => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
        'cfo-services'                         => ['heading' => '', 'price' => '', 'oldPrice' => '', 'note' => '', 'experts' => '', 'count' => ''],
    ];

    /**
     * Search titles and meta descriptions for pages whose text is not in a .md file.
     * Key: the page path. Keep titles under about 60 characters and descriptions under 155.
     */
    public array $seoPages = [
        'services/gst-registration' => [
            'title' => 'GST Registration Online in India: Process, Fees & Documents | Kukumuki',
            'meta'  => 'Register for GST online with help on documents, address proof, ARN tracking and queries. Government fee is nil. Returns and notice support after you get your GSTIN.',
        ],
        'services/business-registration' => [
            'title' => 'Company Registration: Pvt Ltd, LLP, OPC Incorporation | Kukumuki',
            'meta'  => 'Private limited company, LLP and OPC registration on the MCA portal. Structure advice, DSC, name approval, SPICe+ or FiLLiP filing and post-incorporation setup.',
        ],
        'services/income-tax-itr' => [
            'title' => 'Income Tax Consultant: ITR Filing & Notice Help | Kukumuki',
            'meta'  => 'Income tax return filing, tax computation, advance tax and notice replies for individuals, professionals and businesses. Talk to a tax consultant in Hyderabad.',
        ],
        'services/accounting-bookkeeping' => [
            'title' => 'Accounting & Bookkeeping Services for Small Businesses | Kukumuki',
            'meta'  => 'Bookkeeping, bank reconciliation, ledgers and monthly reports in Tally, Zoho Books or QuickBooks. Clean books for GST, ITR, loans and audits.',
        ],
    ];

    /** Fields editable from admin > Contact Info (saved in writable/site_settings.json). */
    public const EDITABLE = ['phone', 'whatsapp', 'mail', 'address', 'postalCode', 'facebook', 'instagram', 'linkedin', 'youtube', 'google'];
    /** Fields that can be switched on/off (show_<name>). */
    public const TOGGLES = ['phone', 'whatsapp', 'mail', 'address', 'facebook', 'instagram', 'linkedin', 'youtube', 'google'];

    public function __construct()
    {
        parent::__construct();
        $this->applyAdminSettings();
    }

    /** Current values (defaults + admin edits) incl. show_* flags, for the admin form. */
    public function contactInfo(): array
    {
        $c = $this->comp;
        $saved = $this->loadSaved();
        $out = [
            'phone'      => $c['phone'],
            'whatsapp'   => $c['whatsapp'],
            'mail'       => $c['mail'],
            'address'    => $c['address'],
            'postalCode' => $c['postalCode'],
            'facebook'   => $c['facebookhtml'],
            'instagram'  => $c['instagramhtml'],
            'linkedin'   => $c['linkedinhtml'] ?? '',
            'youtube'    => $c['youtubehtml'],
            'google'     => $c['googlehtml'],
        ];
        foreach (self::EDITABLE as $k) {
            if (isset($saved[$k])) { $out[$k] = $saved[$k]; }
        }
        foreach (self::TOGGLES as $k) {
            $out['show_' . $k] = !isset($saved['show_' . $k]) || $saved['show_' . $k] === '1';
        }
        return $out;
    }

    private function loadSaved(): array
    {
        $file = WRITEPATH . 'site_settings.json';
        if (!is_file($file)) { return []; }
        $data = json_decode((string) file_get_contents($file), true);
        return is_array($data) ? $data : [];
    }

    private function applyAdminSettings(): void
    {
        $defaults = $this->comp;
        $v = $this->contactInfo();
        $show = static fn (string $k): bool => $v['show_' . $k];

        $digits = preg_replace('/\D+/', '', (string) $v['phone']);
        $tel = $digits === '' ? '' : '+' . ((strlen($digits) === 10) ? '91' : '') . $digits;
        $wa  = preg_replace('/\D+/', '', (string) $v['whatsapp']);
        if (strlen($wa) === 10) { $wa = '91' . $wa; }

        // Street line is built from the full address: postal code, state and country are dropped
        $street = trim((string) preg_replace('/[\s,\-]*\b\d{6}\b/', '', (string) $v['address']));
        $parts  = array_map('trim', explode(',', $street));
        while (count($parts) > 1 && preg_match('/^(india|' . preg_quote((string) ($defaults['companystate'] ?? 'telangana'), '/') . ')$/i', end($parts))) {
            array_pop($parts);
        }

        $c = &$this->comp;
        $c['phone']      = $show('phone') ? $v['phone'] : '';
        $c['phonehtml']  = ($show('phone') && $tel !== '') ? 'href="tel:' . $tel . '"' : '';
        $c['whatsapp']   = $show('whatsapp') ? $wa : '';
        $c['whatsapphtml'] = ($show('whatsapp') && $wa !== '') ? 'https://wa.me/' . $wa : '';
        $c['mail']       = $show('mail') ? $v['mail'] : '';
        $c['mailhtml']   = ($show('mail') && $v['mail'] !== '') ? 'mailto:' . $v['mail'] : '';
        $c['replyToMail'] = $c['mail'];
        $c['address']    = $show('address') ? $v['address'] : '';
        // Last part left is the city (schema addressLocality), the rest is the street line
        $locality = count($parts) > 1 ? array_pop($parts) : '';
        $c['address1']   = $show('address') ? implode(', ', $parts) : '';
        $c['address2']   = '';
        $c['addressLocality'] = $show('address') ? ($locality !== '' ? $locality : 'Hyderabad') : '';
        $c['addressRegion']   = $defaults['addressRegion'] ?? 'Telangana';
        $c['postalCode'] = $v['postalCode'];
        foreach (['facebook', 'instagram', 'linkedin', 'youtube', 'google'] as $k) {
            $c[$k . 'html'] = $show($k) ? $v[$k] : '';
        }
        // Used by site_contact() and the output filter
        $c['_tel']        = $tel;
        $c['_phone']      = $v['phone'];
        $c['_wa']         = $wa;
        $c['_hide_phone'] = !$show('phone');
        $c['_hide_wa']    = !$show('whatsapp');
    }

    /**
     * Return exact $comp array
     */
    public function getComp(): array
    {
        return $this->comp;
    }

    /**
     * Dynamic getter: agar koi code $site->name ya $site->phone access kare
     * toh wo bhi isi $this->comp array se dynamically return ho jayega.
     */
    public function __get($key)
    {
        if ($key === 'name') {
            return $this->comp['company3'] ?? '';
        }
        if ($key === 'email') {
            return $this->comp['mail'] ?? '';
        }
        return $this->comp[$key] ?? null;
    }

    public function __isset($key)
    {
        if ($key === 'name') {
            return isset($this->comp['company3']);
        }
        if ($key === 'email') {
            return isset($this->comp['mail']);
        }
        return isset($this->comp[$key]);
    }
}
