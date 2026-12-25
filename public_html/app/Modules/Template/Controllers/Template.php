<?php

namespace Modules\Template\Controllers;

use App\Controllers\BaseController;
use Config\Site;

class Template extends BaseController
{
    /**
     * Merges CI3 compatibility variables ($comp, $company3, $phone, etc.)
     */
    private static function prepareData(array $data): array
    {
        $site = config('Site');
        $comp = $site->getComp();

        // Merge $comp variables directly into data array (CI3 pattern)
        $data['site'] = $site;
        $data['comp'] = $comp;
        foreach ($comp as $k => $v) {
            if (!isset($data[$k])) {
                $data[$k] = $v;
            }
        }
        $data['data'] = $data;
        return $data;
    }

    /** Removes call / WhatsApp links everywhere when they are switched off in admin > Contact Info. */
    private static function finish(string $html): string
    {
        $comp = config('Site')->getComp();
        if (!empty($comp['_hide_phone'])) {
            $html = preg_replace('#<a\b[^>]*href="tel:[^"]*"[^>]*>.*?</a>#is', '', $html);
        }
        if (!empty($comp['_hide_wa'])) {
            $html = preg_replace('#<a\b[^>]*href="https://wa\.me/[^"]*"[^>]*>.*?</a>#is', '', $html);
        }
        return $html;
    }
    /**
     * Layout 1: Header + Navigation + Slider + Body + Footer (Used for Homepage)
     */
    public static function layout1(array $data = []): string
    {
        $data = self::prepareData($data);

        return self::finish(view('Modules\Template\Views\header', $data)
            . view('Modules\Template\Views\navigation', $data)
            . view('Modules\Template\Views\service_bar', $data)
            . view('Modules\Template\Views\slider', $data)
            . view('Modules\Template\Views\body', $data)
            . view('Modules\Template\Views\footer', $data));
    }

    /**
     * Error layout: noindex header + Navigation + Body + Footer
     */
    public static function layoutError(array $data = []): string
    {
        $data = self::prepareData($data);

        return self::finish(view('Modules\Template\Views\header_error', $data)
            . view('Modules\Template\Views\navigation', $data)
            . view('Modules\Template\Views\body', $data)
            . view('Modules\Template\Views\footer', $data));
    }

    /**
     * Layout 2: Header + Navigation + Body + Footer (Used for Inner Pages)
     */
    public static function layout2(array $data = []): string
    {
        $data = self::prepareData($data);

        return self::finish(view('Modules\Template\Views\header', $data)
            . view('Modules\Template\Views\navigation', $data)
            . view('Modules\Template\Views\service_bar', $data)
            . view('Modules\Template\Views\body', $data)
            . view('Modules\Template\Views\footer', $data));
    }
}
