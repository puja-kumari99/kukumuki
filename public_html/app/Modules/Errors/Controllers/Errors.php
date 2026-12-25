<?php

namespace Modules\Errors\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Errors extends BaseController
{
    /** Shown for every address that does not exist (set in Config/Routes.php) */
    public function show404()
    {
        $data['title']     = 'Page Not Found | Kukumuki';
        $data['page']      = 'error';
        $data['module']    = 'errors';
        $data['view_file'] = 'Modules\Errors\Views\error_404';

        return $this->response
            ->setStatusCode(404)
            ->setHeader('X-Robots-Tag', 'noindex, nofollow')
            ->setBody(Template::layoutError($data));
    }
}
