<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Writes public/sitemap.xml from the live site pages (static pages, services, cities, blog articles).
 */
class Sitemap extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
    }

    function index()
    {
        $this->load->view('form');
    }

    private function info()
    {
        $file = \App\Libraries\SitemapBuilder::file();
        $exists = is_file($file);
        return array(
            'exists'  => $exists,
            'updated' => $exists ? date('d M Y, h:i A', filemtime($file)) : '',
            'count'   => $exists ? substr_count((string) file_get_contents($file), '<url>') : 0,
            'url'     => site_url('sitemap.xml'),
            'pending' => count((new \App\Libraries\SitemapBuilder())->entries()),
        );
    }

    function get_data()
    {
        $this->output->set_content_type('application/json')->set_output(json_encode($this->info()));
    }

    function update()
    {
        $count = (new \App\Libraries\SitemapBuilder())->write();
        $out = $this->info();
        $out['ok'] = $count >= 0;
        $out['message'] = $count >= 0
            ? "Sitemap updated with $count URLs."
            : "Could not write public/sitemap.xml. Please check the folder permissions.";
        $this->output->set_content_type('application/json')->set_output(json_encode($out));
    }
}
?>
