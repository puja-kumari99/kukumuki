<?php

namespace Modules\Services\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;
use Modules\Services\Models\ServiceModel;

class Services extends BaseController
{
    public function index(): string
    {
        $serviceModel = new ServiceModel();

        $data['title']       = 'Our Services: Registration, GST, Accounting & CFO | Kukumuki';
        $data['description'] = 'Explore business registration, GST and income-tax support, accounting, financial planning, MSME advisory, project finance, payroll and CFO services.';
        $data['page']        = 'services';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\services';
        $data['services']    = $serviceModel->getAll();

        return Template::layout2($data);
    }

    public function detail(string $slug): string
    {
        $serviceModel = new ServiceModel();
        $service = $serviceModel->getBySlug($slug);

        if (!$service) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Optional search title and description per service in Config\Site::$seoPages
        $seo = config('Site')->seoPages['services/' . $slug] ?? [];
        $data['title']       = $seo['title'] ?? ($service['title'] . ' | Kukumuki Business Consulting');
        $data['description'] = $seo['meta'] ?? $service['desc'];
        $data['page']        = 'services';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\service_detail';
        $data['service']     = $service;
        $data['allServices'] = $serviceModel->getAll();

        return Template::layout2($data);
    }
}
