<?php
/**
 * Header for error pages. Search engines are told not to index them, so there is
 * no canonical link, social sharing tags or schema here.
 */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= esc($themeColor ?? '#1d4ed8') ?>">
    <title><?= esc($title ?? 'Page Not Found | Kukumuki') ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('assets/images/logo/favicon-48.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/images/logo/apple-touch-icon.png') ?>">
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
</head>
<body>
