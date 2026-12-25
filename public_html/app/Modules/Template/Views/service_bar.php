<?php
// Quick links shown in the strip under the header: label => service slug
$quickServiceLinks = [
    'Company Registration' => 'business-registration',
    'LLP Registration'     => 'business-registration',
    'GST Registration'     => 'gst-registration',
    'GST Filing'           => 'gst-registration',
    'Income Tax Return'    => 'income-tax-itr',
    'Udyam Registration'   => 'msme-udyam',
    'Accounting'           => 'accounting-bookkeeping',
    'Virtual CFO'          => 'cfo-services',
];

// On a city page the links go to that city's service pages (when they exist) and the strip stays fixed under the header
$barCity = (($page ?? '') === 'locations' && !empty($city['slug'])) ? $city['slug'] : null;
// Hyderabad has its own pages for some labels
$hydPages = ['LLP Registration' => 'llp-registration-in-hyderabad', 'GST Filing' => 'gst-consultant-in-hyderabad'];
$barUrl  = static function (string $slug, string $label = '') use ($barCity, $hydPages): string {
    if ($barCity === 'hyderabad' && isset($hydPages[$label]) && isset(\Modules\Locations\Models\CityModel::landingPages()[$hydPages[$label]])) {
        return site_url($hydPages[$label]);
    }
    return ($barCity !== null && \Modules\Locations\Models\CityModel::hasServicePage($barCity, $slug))
        ? \Modules\Locations\Models\CityModel::serviceUrl($barCity, $slug)
        : site_url('services/' . $slug);
};
?>
<nav class="service-bar<?= $barCity !== null ? ' service-bar--fixed' : '' ?>" aria-label="Popular services">
    <ul class="container service-bar__list">
        <?php foreach ($quickServiceLinks as $label => $slug): ?>
            <li><a href="<?= esc($barUrl($slug, $label)) ?>"><i class="bi bi-check-lg" aria-hidden="true"></i> <?= esc($label) ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
<?php if ($barCity !== null): ?>
<script>
    // Keep the strip directly under the sticky header
    (() => {
        const header = document.querySelector('.site-header');
        if (!header) return;
        const set = () => document.documentElement.style.setProperty('--bar-top', header.offsetHeight + 'px');
        window.addEventListener('resize', set);
        set();
    })();
</script>
<?php endif; ?>
