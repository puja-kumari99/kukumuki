<?php

namespace Modules\Home\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;
use Modules\Services\Models\ServiceModel;

class Home extends BaseController
{
    public function index(): string
    {
        $serviceModel = new ServiceModel();

        $data['title']       = 'Business Consultants in Hyderabad, India | GST, Tax & ITR | Kukumuki';
        $data['description'] = 'Hyderabad business consultants (KPHB Colony) for GST registration, income tax, company and LLP registration, accounting and CFO support across India. Call +91 92814 02235.';
        $data['page']        = 'home';
        $data['module']      = 'home';
        $data['view_file']   = 'Modules\Home\Views\home';
        $data['services']    = $serviceModel->getAll();

        return Template::layout1($data);
    }
}
