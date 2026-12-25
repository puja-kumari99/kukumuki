<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class App extends MX_Controller
{
    function index()
    {
        if ($this->session->userdata('username'))
        {
            $this->load->view('header');
            $this->load->view('navigation');
            $this->load->view('body');
            $this->load->view('footer');
        }
        else redirect('login');
    }

    function login_layout($data)
    {
        $this->load->view('header',$data);
        $this->load->view('body');
        $this->load->view('footer');
    }

    function app_main()
    {
        header('Content-Type: application/javascript');
        if ($this->session->userdata('username'))
        {
            //app
            $this->load->view('main/main.js');
            //controllers

            $this->load->view('login/ctrl_login.js');
            $this->load->view('dashboard/ctrl_dashboard.js');
            $this->load->view('reviews/ctrl_reviews.js');
            $this->load->view('contact/ctrl_enquiries.js');
            $this->load->view('newsletter/ctrl_newsletter.js');
            $this->load->view('blog/ctrl_blog.js');
            $this->load->view('city/ctrl_city.js');
            $this->load->view('offers/ctrl_offers.js');
            $this->load->view('contactinfo/ctrl_contactinfo.js');
            $this->load->view('sitemap/ctrl_sitemap.js');
            $this->load->view('settings/ctrl_settings.js');
        }
        else redirect('login');
    }

    function pagination()
    {
        $this->load->view('dirPagination.tpl.html');
    }
    function help()
    {
        $this->load->view('help/help');
    }

}
