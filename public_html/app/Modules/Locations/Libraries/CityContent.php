<?php

namespace Modules\Locations\Libraries;

/**
 * Reads the text of a city page from Modules/Locations/Content/{slug}.md
 *
 * File format:
 *   title: SEO title          (these lines come first; h1 is optional)
 *   h1: Page heading
 *   meta: Meta description
 *   hero: Short text under the H1
 *   answer: Two or three sentences shown as a "quick answer" box (landing pages)
 *   points: Hero bullet points separated by " ; " (landing pages)
 *   service: Service slug used for the banner form (landing pages)
 *   crumb: Last breadcrumb label (landing pages)
 *   updated: Date the text was last reviewed, e.g. 2026-12-09
 *
 *   ## Section heading        (use "## FAQ: heading" for the question accordion)
 *   ### Sub heading           (inside a FAQ section this is the question)
 *   Paragraph, "- " list, "1. " list, or | table | rows |
 *   [link text](@gst) or [link text](https://...)   **bold**
 */
class CityContent
{
    private const LINKS = [
        'home'    => '',
        'contact' => 'contact',
        'reg'     => 'services/business-registration',
        'gst'     => 'services/gst-registration',
        'tax'     => 'services/income-tax-itr',
        'acc'     => 'services/accounting-bookkeeping',
        'fin'     => 'services/financial-planning-business-strategy',
        'msme'    => 'services/msme-udyam',
        'fund'    => 'services/project-finance',
        'pay'     => 'services/payroll',
        'cfo'     => 'services/cfo-services',
        // Hyderabad pages
        'hyd'        => 'business-consultants-in-hyderabad',
        'hyd-gst'    => 'gst-registration-in-hyderabad',
        'hyd-reg'    => 'company-registration-in-hyderabad',
        'hyd-tax'    => 'income-tax-return-filing-in-hyderabad',
        'hyd-acc'    => 'accounting-and-bookkeeping-services-in-hyderabad',
        'hyd-pay'    => 'payroll-services-in-hyderabad',
        'hyd-cfo'    => 'virtual-cfo-services-in-hyderabad',
        'hyd-msme'   => 'udyam-registration-in-hyderabad',
        'ca-hyd'     => 'ca-services-in-hyderabad',
        'taxc-hyd'   => 'tax-consultant-in-hyderabad',
        'gstc-hyd'   => 'gst-consultant-in-hyderabad',
        'llp-hyd'    => 'llp-registration-in-hyderabad',
        'pvt-hyd'    => 'private-limited-company-registration-in-hyderabad',
        'blog'       => 'blog',
    ];

    public function load(string $slug): ?array
    {
        return $this->loadFile(APPPATH . 'Modules/Locations/Content/' . basename($slug) . '.md');
    }

    public function loadFile(string $file): ?array
    {
        if (!is_file($file)) {
            return null;
        }

        $page  = ['title' => '', 'h1' => '', 'meta' => '', 'hero' => '', 'answer' => '', 'points' => '', 'service' => '', 'crumb' => '', 'updated' => '', 'sections' => [], 'faqs' => []];
        $lines = preg_split('/\R/', file_get_contents($file));
        $current = null;

        foreach ($lines as $line) {
            if ($current === null && preg_match('/^(title|h1|meta|hero|answer|points|service|crumb|updated):\s*(.+)$/', $line, $m)) {
                $page[$m[1]] = trim($m[2]);
                continue;
            }
            if (str_starts_with($line, '## ')) {
                if ($current !== null) {
                    $page['sections'][] = $this->finish($current);
                }
                $heading = trim(substr($line, 3));
                $isFaq   = str_starts_with($heading, 'FAQ:');
                $current = ['heading' => $isFaq ? trim(substr($heading, 4)) : $heading, 'faq' => $isFaq, 'lines' => []];
                continue;
            }
            if ($current !== null) {
                $current['lines'][] = rtrim($line);
            }
        }
        if ($current !== null) {
            $page['sections'][] = $this->finish($current);
        }
        $page['answer'] = $page['answer'] !== '' ? $this->inline($page['answer']) : '';
        foreach ($page['sections'] as $section) {
            array_push($page['faqs'], ...$section['qa']);
        }

        return $page;
    }

    private function finish(array $section): array
    {
        $html = $section['faq'] ? $this->faq($section['lines']) : $this->blocks($section['lines']);
        $qa   = $section['faq'] ? $this->questions($section['lines']) : [];

        return [
            'qa'      => $qa,
            'id'      => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($section['heading'])), '-'),
            'heading' => $section['heading'],
            'faq'     => $section['faq'],
            'html'    => $html,
        ];
    }

    private function faq(array $lines): string
    {
        $chunks = preg_split('/^### /m', implode("\n", $lines));
        $html = $this->blocks(explode("\n", array_shift($chunks)));
        $html .= '<div class="service-faq-list">';
        foreach ($chunks as $index => $chunk) {
            $parts = explode("\n", $chunk);
            $question = array_shift($parts);
            $html .= '<details class="service-faq"' . ($index === 0 ? ' open' : '') . '><summary><h3>'
                . $this->inline($question) . '</h3></summary><div class="service-faq__answer">' . $this->blocks($parts) . '</div></details>';
        }

        return $html . '</div>';
    }

    /** Question and plain-text answer pairs of a FAQ section, for FAQPage structured data. */
    private function questions(array $lines): array
    {
        $chunks = preg_split('/^### /m', implode("\n", $lines));
        array_shift($chunks);
        $out = [];
        foreach ($chunks as $chunk) {
            $parts    = explode("\n", $chunk);
            $question = trim(array_shift($parts));
            $answer   = trim(preg_replace('/\s+/', ' ', strip_tags($this->blocks($parts))));
            if ($question !== '' && $answer !== '') {
                $out[] = ['q' => html_entity_decode(strip_tags($this->inline($question)), ENT_QUOTES, 'UTF-8'), 'a' => html_entity_decode($answer, ENT_QUOTES, 'UTF-8')];
            }
        }

        return $out;
    }

    private function blocks(array $lines): string
    {
        $html = '';
        $groups = preg_split('/\n\s*\n/', trim(implode("\n", $lines)));
        foreach ($groups as $group) {
            $rows = array_values(array_filter(explode("\n", $group), static fn ($r) => trim($r) !== ''));
            if ($rows === []) {
                continue;
            }
            if (str_starts_with($rows[0], '### ')) {
                $html .= '<h3>' . $this->inline(substr(array_shift($rows), 4)) . '</h3>';
                if ($rows === []) {
                    continue;
                }
            }
            if (str_starts_with($rows[0], '|')) {
                $html .= $this->table($rows);
            } elseif (preg_match('/^(- |\d+\. )/', $rows[0])) {
                $tag = str_starts_with($rows[0], '- ') ? 'ul' : 'ol';
                $html .= "<$tag>";
                foreach ($rows as $row) {
                    $html .= '<li>' . $this->inline(preg_replace('/^(- |\d+\. )/', '', $row)) . '</li>';
                }
                $html .= "</$tag>";
            } else {
                $html .= '<p>' . $this->inline(implode(' ', $rows)) . '</p>';
            }
        }

        return $html;
    }

    private function table(array $rows): string
    {
        $html = '<div class="copy-table"><table>';
        foreach ($rows as $index => $row) {
            $cells = array_map('trim', explode('|', trim($row, "| \t")));
            if (preg_match('/^[-: ]+$/', $cells[0])) {
                continue;
            }
            if ($index === 0) {
                $html .= '<thead><tr>' . implode('', array_map(fn ($c) => '<th scope="col">' . $this->inline($c) . '</th>', $cells)) . '</tr></thead><tbody>';
            } else {
                $html .= '<tr>' . implode('', array_map(fn ($c) => '<td>' . $this->inline($c) . '</td>', $cells)) . '</tr>';
            }
        }

        return $html . '</tbody></table></div>';
    }

    private function inline(string $text): string
    {
        $text = htmlspecialchars(trim($text), ENT_NOQUOTES, 'UTF-8');
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);

        return preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', static function (array $m): string {
            [, $label, $target] = $m;
            if (str_starts_with($target, '@')) {
                $key = substr($target, 1);

                return isset(self::LINKS[$key]) ? '<a href="' . site_url(self::LINKS[$key]) . '">' . $label . '</a>' : $label;
            }
            if (str_starts_with($target, '/')) {
                return '<a href="' . esc(site_url(ltrim($target, '/')), 'attr') . '">' . $label . '</a>';
            }
            if (str_starts_with($target, 'https://')) {
                return '<a href="' . esc($target, 'attr') . '" target="_blank" rel="noopener noreferrer">' . $label . '</a>';
            }

            return $label;
        }, $text);
    }
}
