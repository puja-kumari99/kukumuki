<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 */

if (!function_exists('redirect')) {
    /**
     * Dual CI4/CI3 compatible redirect helper
     *
     * @param string|null $route
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     */
    function redirect(?string $route = null)
    {
        if ($route !== null) {
            if ($route === 'login' || $route === 'app' || strpos($route, 'admin') === 0) {
                $dest = site_url('admin/' . trim($route, '/'));
                header("Location: " . $dest);
                exit;
            }
            return service('redirectresponse')->to($route);
        }

        return service('redirectresponse');
    }
}

if (!function_exists('site_contact')) {
    /**
     * Contact details edited in admin > Contact Info.
     * Keys: phone (display text), tel (+91...), wa_url (https://wa.me/...), mail
     */
    function site_contact(string $key): string
    {
        $c = config('Site')->getComp();
        switch ($key) {
            case 'phone':  return (string) $c['_phone'];
            case 'tel':    return (string) $c['_tel'];
            case 'wa_url': return $c['_wa'] !== '' ? 'https://wa.me/' . $c['_wa'] : '';
            case 'mail':   return (string) $c['mail'];
        }
        return '';
    }
}

if (!function_exists('blog_image_url')) {
    /** Cover image of a blog article ('' when there is none). Admin may store an uploaded file name or a full URL. */
    function blog_image_url(?string $image): string
    {
        $image = trim((string) $image);
        if ($image === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $image)) {
            return $image;
        }
        return is_file(FCPATH . 'assets/uploads/blog/' . $image) ? base_url('assets/uploads/blog/' . $image) : '';
    }
}

if (!function_exists('blog_clean_html')) {
    /** Keeps the formatting written in the admin editor, drops scripts and event handlers. */
    function blog_clean_html(?string $html): string
    {
        $allowed = '<p><br><strong><b><em><i><u><s><ul><ol><li><h2><h3><h4><h5><a><img><blockquote><table><thead><tbody><tr><td><th><span><div><figure><figcaption><hr><pre><code>';
        $html = preg_replace('#<(script|style)\b.*?</>#is', '', (string) $html);
        $html = strip_tags((string) $html, $allowed);
        $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $html);
        return $html;
    }
}
