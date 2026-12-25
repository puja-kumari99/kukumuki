<?php
$currentPath = trim((string) service('uri')->getPath(), '/');
$canonicalUrl = $currentPath === '' ? base_url() : rtrim(base_url($currentPath), '/');
$organization = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $company3 ?? 'Kukumuki Business Consulting Pvt. Ltd.',
    'url' => base_url(),
    'image' => base_url('assets/images/logo/logo.webp'),
    'hasMap' => 'https://maps.app.goo.gl/eDvb2HUAQS6eh1Tw5',
    'areaServed' => ['Hyderabad', 'Telangana', 'India'],
    'telephone' => $phone ?? '',
    'description' => 'Business consultant in Hyderabad providing GST, tax, accounting, registration, financial planning and CFO advisory support.',
    'sameAs' => array_values(array_filter([
        $facebookhtml ?? '',
        $instagramhtml ?? '',
        $linkedinhtml ?? '',
        $youtubehtml ?? '',
        $googlehtml ?? '',
    ])),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $address1 ?? '',
        'addressLocality' => $addressLocality ?? 'Hyderabad',
        'addressRegion' => $addressRegion ?? 'Telangana',
        'postalCode' => $postalCode ?? '',
        'addressCountry' => 'IN',
    ],
];
$serviceSchema = null;
if (!empty($service) && ($page ?? '') !== 'locations') {
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service['title'],
        'description' => $service['desc'],
        'url' => $canonicalUrl,
        'provider' => [
            '@type' => 'Organization',
            'name' => $company3 ?? 'Kukumuki Business Consulting Pvt. Ltd.',
            'url' => base_url(),
        ],
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'India',
        ],
    ];
}
$jsonOptions = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
?>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5QHT9MRM"></script>
<!-- Event snippet for Submit lead form conversion page
In your html page, add the snippet and call gtag_report_conversion when someone clicks on the chosen link or button. -->
<script>
function gtag_report_conversion(url) {
  var callback = function () {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  };
  gtag('event', 'conversion', {
      'send_to': 'AW-18624557173/Rwv2CKyfq8kdEPXg8LBF',
      'value': 1.0,
      'currency': 'INR',
      'event_callback': callback
  });
  return false;
}
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= esc($themeColor ?? '#1d4ed8') ?>">
    <title><?= esc($title ?? 'Kukumuki Business Consulting') ?></title>
    <meta name="description" content="<?= esc($description ?? '') ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('assets/images/logo/favicon-48.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/images/logo/apple-touch-icon.png') ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc($company3 ?? '') ?>">
    <meta property="og:title" content="<?= esc($title ?? '') ?>">
    <meta property="og:description" content="<?= esc($description ?? '') ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
    <meta property="og:image" content="<?= esc(base_url('assets/images/logo/logo.webp')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preload" href="<?= base_url('assets/fonts/inter-latin-var.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <?php $cssBundle = \App\Libraries\CssBundle::url(); ?>
    <?php if ($cssBundle !== null): ?>
    <link rel="stylesheet" href="<?= esc($cssBundle, 'attr') ?>">
    <?php else: ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/vendor/bootstrap.purged.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/vendor/fonts.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/vendor/icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/premium.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/premium.css') ?>">
    <?php endif; ?>
    <script type="application/ld+json"><?= json_encode($organization, $jsonOptions) ?></script>
    <?php if ($serviceSchema !== null): ?>
        <script type="application/ld+json"><?= json_encode($serviceSchema, $jsonOptions) ?></script>
    <?php endif; ?>
</head>
<body>
