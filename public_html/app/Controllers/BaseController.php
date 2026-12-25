<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * Site company configuration accessible in all controllers ($this->comp['company3'], etc.)
     *
     * @var array<string, mixed>
     */
    public $comp = [];

    /**
     * Database connection instance accessible in all controllers ($this->db)
     * Configured once in app/Config/Database.php
     *
     * @var \CodeIgniter\Database\BaseConnection|null
     */
    public $db = null;

    /**
     * Helpers loaded automatically for all controllers.
     *
     * @var list<string>
     */
    protected $helpers = ['url', 'html', 'form'];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload company details ($this->comp) exactly like CI3
        $site = config('Site');
        if ($site && method_exists($site, 'getComp')) {
            $this->comp = $site->getComp();
        } else {
            $this->comp = [
                'company3'      => 'Kukumuki Business Consulting Pvt. Ltd.',
                'companydomain' => 'kukumukibc.in',
                'phone'         => '+91 92814 02235',
                'phonehtml'     => 'href="tel:+919281402235"',
                'mail'          => '',
                'mailhtml'      => '',
                'whatsapphtml'  => 'https://wa.me/919281402235',
                'address'       => 'MIG-76, D R Colony-1, KPHB Colony, beside GHMC NTR Park, JNTU, Hyderabad, Telangana, India - 500072',
                'address1'      => 'MIG-76, D R Colony-1, KPHB Colony',
                'address2'      => 'Beside GHMC NTR Park, JNTU, Hyderabad',
                'facebookhtml'  => 'https://www.facebook.com/kukumukiconsultants',
                'instagramhtml' => 'https://www.instagram.com/kukumukiconsultants/',
                'youtubehtml'   => 'https://www.youtube.com/@KukumukiBusinessConsulting',
                'googlehtml'    => 'https://share.google/fvHjmFaQl2aISXXr1',
            ];
        }

        // Single database connection point - configured in app/Config/Database.php
        try {
            $this->db = \Config\Database::connect();
        } catch (\Throwable $e) {
            $this->db = null;
        }
    }
}
