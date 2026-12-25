<?php
$post     = $query[0];
$dateStr  = !empty($post->date) ? $post->date : (!empty($post->timestamp) ? date('M d, Y', strtotime($post->timestamp)) : '');
$imgSrc   = blog_image_url($post->image);
$tags     = array_filter(array_map('trim', explode(',', (string) $post->tags)));
$author   = trim((string) $post->author);
// Root-relative links in the article ("/blog/x") point to this site, also when it runs in a sub-folder
$bodyHtml = preg_replace('#href="/(?!/)#', 'href="' . rtrim(base_url(), '/') . '/', blog_clean_html($post->description));

// "Frequently asked questions" section: <h3> question followed by <p> answers, used for FAQPage data
$faqs = [];
if (preg_match('#<h2>\s*Frequently asked questions\s*</h2>(.*)$#is', $bodyHtml, $faqPart)) {
    preg_match_all('#<h3>(.*?)</h3>(.*?)(?=<h3>|<h2>|$)#is', $faqPart[1], $pairs, PREG_SET_ORDER);
    foreach ($pairs as $pair) {
        $q = trim(html_entity_decode(strip_tags($pair[1]), ENT_QUOTES, 'UTF-8'));
        $a = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($pair[2]), ENT_QUOTES, 'UTF-8')));
        if ($q !== '' && $a !== '') {
            $faqs[] = ['q' => $q, 'a' => $a];
        }
    }
}

$orgName = $company3 ?? 'Kukumuki Business Consulting Pvt. Ltd.';
$articleSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post->title,
    'description' => $description ?? '',
    'datePublished' => !empty($post->timestamp) ? date('c', strtotime($post->timestamp)) : '',
    'dateModified' => !empty($post->timestamp) ? date('c', strtotime($post->timestamp)) : '',
    'inLanguage' => 'en-IN',
    'author' => ($author === '' || stripos($author, 'kukumuki') !== false)
        ? ['@type' => 'Organization', 'name' => $author !== '' ? $author : $orgName, 'url' => base_url()]
        : ['@type' => 'Person', 'name' => $author],
    'publisher' => ['@type' => 'Organization', 'name' => $orgName, 'url' => base_url(), 'logo' => ['@type' => 'ImageObject', 'url' => base_url('assets/images/logo/logo.webp')]],
    'mainEntityOfPage' => current_url(),
];
if ($imgSrc !== '') { $articleSchema['image'] = $imgSrc; }
?>
<script type="application/ld+json"><?= json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<section class="page-intro">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= site_url('/') ?>">Home</a><span>/</span>
            <a href="<?= site_url('blog') ?>">Blog</a><span>/</span>
            <span aria-current="page">Article</span>
        </nav>
        <p class="eyebrow"><span class="eyebrow__line"></span> Kukumuki blog</p>
        <h1><?= esc($post->title) ?></h1>
        <p class="article-date">
            <?= esc($dateStr) ?>
            <?php if ($author !== ''): ?> · <?= esc($author) ?><?php endif; ?>
            <?php if (!empty($post->time)): ?> · <?= esc($post->time) ?><?php endif; ?>
        </p>
    </div>
</section>

<section class="section section--article">
    <div class="container article-layout">
        <article class="article-content">
            <?php if ($imgSrc !== ''): ?>
                <img class="article-image" src="<?= esc($imgSrc, 'attr') ?>" alt="<?= esc($post->title, 'attr') ?>">
            <?php endif; ?>
            <div class="blog-content"><?= $bodyHtml ?></div>
            <?php if ($tags): ?>
                <p class="article-date"><?php foreach ($tags as $t): ?><span>#<?= esc($t) ?></span> <?php endforeach; ?></p>
            <?php endif; ?>
            <div class="article-end">
                <a class="text-link" href="<?= site_url('blog') ?>"><i class="bi bi-arrow-left"></i> Back to blog</a>
                <a class="button" href="<?= site_url('contact') ?>">Talk to us <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </article>
        <aside class="insight-aside">
            <?php if (!empty($recent_posts)): ?>
                <p class="eyebrow"><span class="eyebrow__line"></span> More articles</p>
                <ul class="resource-links">
                    <?php foreach ($recent_posts as $r): ?>
                        <li><a href="<?= site_url('blog/' . (!empty($r->slug) ? $r->slug : $r->b_id)) ?>"><?= esc($r->title) ?> <i class="bi bi-arrow-up-right"></i></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <p class="eyebrow"><span class="eyebrow__line"></span> Continue the conversation</p>
            <h2>Have a business question?</h2>
            <p>Share the context and we’ll help identify the right next step.</p>
            <a class="text-link" href="<?= site_url('contact') ?>">Contact Kukumuki <i class="bi bi-arrow-right"></i></a>
        </aside>
    </div>
</section>
<?= view('Modules\Locations\Views\page_schema', [
    'faqs'   => $faqs,
    'crumbs' => ['Home' => site_url('/'), 'Blog' => site_url('blog'), $post->title => null],
]) ?>
