<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 * Application Routes - ONLY Frontend Routes (Exact CI3 Pattern)
 */

// Custom "page not found" page (not indexed by search engines)
$routes->set404Override('\Modules\Errors\Controllers\Errors::show404');

// Default & Home
$routes->get('/', '\Modules\Home\Controllers\Home::index');
$routes->addRedirect('home', '/', 301);
$routes->addRedirect('index.html', '/', 301);
$routes->addRedirect('about.html', 'about', 301);
$routes->addRedirect('what-we-do.html', 'what-we-do', 301);
$routes->addRedirect('contact.html', 'contact', 301);
$routes->addRedirect('services.html', 'services', 301);

// Company / About Routes
$routes->get('about', '\Modules\About\Controllers\About::index');
$routes->addRedirect('about-us', 'about', 301);
$routes->get('what-we-do', '\Modules\About\Controllers\About::whatWeDo');
$routes->get('how-we-work', '\Modules\About\Controllers\About::howWeWork');
$routes->get('why-us', '\Modules\About\Controllers\About::whyUs');
$routes->get('faqs', '\Modules\About\Controllers\About::faqs');
$routes->get('reviews', '\Modules\About\Controllers\About::reviews');
$routes->get('reviews/captcha', '\Modules\About\Controllers\About::captcha');
$routes->post('reviews/submit', '\Modules\About\Controllers\About::submitReview');
$routes->addRedirect('testimonials', 'reviews', 301);
$routes->get('privacy-policy', '\Modules\About\Controllers\About::privacy');
$routes->addRedirect('privacy', 'privacy-policy', 301);
$routes->get('terms-and-conditions', '\Modules\About\Controllers\About::terms');
$routes->addRedirect('terms', 'terms-and-conditions', 301);

// Contact Us & Enquiries Routes
$routes->get('contact', '\Modules\Contacts\Controllers\Contacts::index');
$routes->addRedirect('contact-us', 'contact', 301);
$routes->match(['get', 'post'], 'contacts/booking', '\Modules\Contacts\Controllers\Contacts::booking');
$routes->match(['get', 'post'], 'contacts/contact', '\Modules\Contacts\Controllers\Contacts::contact');
$routes->post('contact/send', '\Modules\Contacts\Controllers\Contacts::send');
$routes->get('contacts/quoteform', '\Modules\Contacts\Controllers\Contacts::quoteform');
$routes->get('contacts/quotemodal', '\Modules\Contacts\Controllers\Contacts::quotemodal');
$routes->get('contacts/review_modal', '\Modules\Contacts\Controllers\Contacts::review_modal');

// Services Routes
$routes->addRedirect('our-services', 'services', 301);
$routes->get('services', '\Modules\Services\Controllers\Services::index');
$serviceSlugs = [
    'business-registration',
    'gst-registration',
    'income-tax-itr',
    'accounting-bookkeeping',
    'financial-planning-business-strategy',
    'msme-udyam',
    'project-finance',
    'payroll',
    'cfo-services',
];
foreach ($serviceSlugs as $serviceSlug) {
    $routes->addRedirect('services/' . $serviceSlug . '.html', 'services/' . $serviceSlug, 301);
}
foreach ($serviceSlugs as $serviceSlug) {
    $routes->get('services/' . $serviceSlug, '\Modules\Services\Controllers\Services::detail/' . $serviceSlug);
}
// Location Routes: /locations and /business-consultants-in-{city}
$citySlugs = array_keys((new \Modules\Locations\Models\CityModel())->getAll());
$routes->get('locations', '\Modules\Locations\Controllers\Locations::index');
foreach ($citySlugs as $citySlug) {
    $routes->get('business-consultants-in-' . $citySlug, '\Modules\Locations\Controllers\Locations::city/' . $citySlug);
}
// City service pages: /gst-registration-in-mumbai
foreach ($citySlugs as $citySlug) {
    foreach (\Modules\Locations\Models\CityModel::SERVICE_SLUGS as $serviceSlug => $seoSlug) {
        $routes->get($seoSlug . '-in-' . $citySlug, '\Modules\Locations\Controllers\Locations::cityService/' . $citySlug . '/' . $serviceSlug);
    }
}

// Hyderabad landing pages: /ca-services-in-hyderabad, /llp-registration-in-hyderabad ...
foreach (array_keys(\Modules\Locations\Models\CityModel::landingPages()) as $landingSlug) {
    $routes->get($landingSlug, '\Modules\Locations\Controllers\Locations::landing/' . $landingSlug);
}
$routes->addRedirect('ca-in-hyderabad', 'ca-services-in-hyderabad', 301);
$routes->addRedirect('ca-firms-in-hyderabad', 'ca-services-in-hyderabad', 301);
$routes->addRedirect('pvt-ltd-company-registration-in-hyderabad', 'private-limited-company-registration-in-hyderabad', 301);

// XML sitemap of the public pages (a static public/sitemap.xml written from admin > Sitemap is served first by the web server)
$routes->get('sitemap.xml', static function () {
    return service('response')->setContentType('application/xml')->setBody((new \App\Libraries\SitemapBuilder())->xml());
});

// Blog Routes
$routes->get('blog', '\Modules\Blog\Controllers\Blog::index');
$routes->get('blog/view', static function () {
    return redirect()->to(site_url('blog'), 301);
});
$routes->addRedirect('blog/view/(:num)', 'blog', 301);
$routes->get('blog/(:segment)', '\Modules\Blog\Controllers\Blog::read/$1');

$routes->addRedirect('reviews/single/(:num)', 'reviews', 301);

// Admin Logout Shortcuts
$routes->get('login/logout', '\Admin\Core\AdminDispatcher::dispatch/login/logout');
$routes->get('logout', '\Admin\Core\AdminDispatcher::dispatch/login/logout');

// Admin Panel Routes (Isolated in admin/routes.php)
if (is_file(ROOTPATH . 'admin/routes.php')) {
    require ROOTPATH . 'admin/routes.php';
}

