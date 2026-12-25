<?php

namespace Modules\Locations\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use Modules\Locations\Libraries\CityContent;
use Modules\Locations\Models\CityModel;
use Modules\Services\Models\ServiceModel;
use Modules\Template\Controllers\Template;

class Locations extends BaseController
{
    /** Main location page: /locations */
    public function index(): string
    {
        $data['title']       = 'Business Consultants in India – City Locations | Kukumuki';
        $data['description'] = 'Kukumuki works from its Hyderabad office and supports businesses remotely in Mumbai, Delhi, Bengaluru, Chennai, Pune and other Indian cities.';
        $data['page']        = 'locations';
        $data['module']      = 'locations';
        $data['view_file']   = 'Modules\Locations\Views\index';
        $data['cities']      = (new CityModel())->getAll();

        return Template::layout2($data);
    }

    /** City page: /business-consultants-in-{city} */
    public function city(string $slug): string
    {
        $cities = new CityModel();
        $city   = $cities->getBySlug($slug);

        if ($city === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $content = (new CityContent())->load($slug);
        if ($content === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['title']       = $content['title'];
        $data['description'] = $content['meta'];
        $data['content']     = $content;
        $data['page']        = 'locations';
        $data['module']      = 'locations';
        $data['view_file']   = 'Modules\Locations\Views\city';
        $data['city']        = $city;
        $data['cities']      = $cities->getAll();
        $data['services']    = (new ServiceModel())->getAll();

        return Template::layout2($data);
    }

    /** City service page: /{service}-in-{city}, e.g. /gst-registration-in-mumbai */
    public function cityService(string $citySlug, string $serviceSlug): string
    {
        $cities  = new CityModel();
        $city    = $cities->getBySlug($citySlug);
        $service = (new ServiceModel())->getBySlug($serviceSlug);

        if ($city === null || $service === null || !CityModel::hasServicePage($citySlug, $serviceSlug)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $content = (new CityContent())->loadFile(CityModel::serviceFile($citySlug, $serviceSlug));
        if ($content === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data['title']       = $content['title'];
        $data['description'] = $content['meta'];
        $data['content']     = $content;
        $data['page']        = 'locations';
        $data['module']      = 'locations';
        $data['view_file']   = 'Modules\Locations\Views\city_service';
        $data['city']        = $city;
        $data['cities']      = $cities->getAll();
        $data['service']     = $service;
        $data['services']    = (new ServiceModel())->getAll();

        return Template::layout2($data);
    }

    /** Hyderabad landing page: /{slug}, e.g. /ca-services-in-hyderabad */
    public function landing(string $slug): string
    {
        $pages = CityModel::landingPages();
        if (!isset($pages[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }

        $content = (new CityContent())->loadFile(CityModel::landingFile($slug));
        if ($content === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $service = (new ServiceModel())->getBySlug($content['service'] !== '' ? $content['service'] : $pages[$slug]);
        if ($service === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $cities = new CityModel();

        $data['title']       = $content['title'];
        $data['description'] = $content['meta'];
        $data['content']     = $content;
        $data['slug']        = $slug;
        $data['page']        = 'locations';
        $data['module']      = 'locations';
        $data['view_file']   = 'Modules\Locations\Views\landing';
        $data['city']        = $cities->getBySlug('hyderabad');
        $data['service']     = $service;
        $data['services']    = (new ServiceModel())->getAll();

        return Template::layout2($data);
    }
}
