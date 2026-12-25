<?php
/**
 * FAQPage and BreadcrumbList structured data for content pages.
 * Expects: $faqs (list of ['q' => question, 'a' => answer]), $crumbs (label => url, last url null).
 * Optional: $updated (Y-m-d) and $pageName/$pageUrl/$pageDesc for a WebPage node.
 */
$jsonOptions = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
$graph = [];

if (!empty($crumbs)) {
    $items = [];
    $position = 0;
    foreach ($crumbs as $label => $url) {
        $item = ['@type' => 'ListItem', 'position' => ++$position, 'name' => $label];
        if ($url !== null) {
            $item['item'] = $url;
        }
        $items[] = $item;
    }
    $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

if (!empty($pageUrl)) {
    $webPage = [
        '@type'       => 'WebPage',
        '@id'         => $pageUrl . '#webpage',
        'url'         => $pageUrl,
        'name'        => $pageName ?? '',
        'description' => $pageDesc ?? '',
        'inLanguage'  => 'en-IN',
        'isPartOf'    => ['@type' => 'WebSite', 'name' => 'Kukumuki Business Consulting', 'url' => base_url()],
        'about'       => ['@type' => 'Organization', 'name' => 'Kukumuki Business Consulting Pvt. Ltd.', 'url' => base_url()],
    ];
    if (!empty($updated)) {
        $webPage['dateModified'] = $updated;
    }
    $graph[] = $webPage;
}

if (!empty($faqs)) {
    $graph[] = [
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(static fn ($f) => [
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ], $faqs),
    ];
}

if ($graph !== []): ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], $jsonOptions) ?></script>
<?php endif;
