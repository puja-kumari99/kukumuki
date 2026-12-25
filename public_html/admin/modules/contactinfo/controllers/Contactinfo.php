<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Website contact details (phone, mail, address, social links) and which of them are shown.
 * Saved in writable/site_settings.json and read by app/Config/Site.php.
 */
class Contactinfo extends MX_Controller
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

    function get_data()
    {
        $info = config('Site')->contactInfo();
        $this->output->set_content_type('application/json')->set_output(json_encode($info));
    }

    function save()
    {
        $site = config('Site');
        $clean = function ($v) { return trim(strip_tags((string) $v)); };
        $data = array();

        foreach (\Config\Site::EDITABLE as $k) {
            $data[$k] = $clean($this->input->post($k));
        }
        foreach (\Config\Site::TOGGLES as $k) {
            $data['show_' . $k] = $this->input->post('show_' . $k) === '1' ? '1' : '0';
        }

        // Light validation
        if ($data['mail'] !== '' && !filter_var($data['mail'], FILTER_VALIDATE_EMAIL)) {
            echo "Please enter a valid email address."; return;
        }
        if (strlen(preg_replace('/\D+/', '', $data['phone'])) < 10) {
            echo "Please enter a valid phone number (at least 10 digits)."; return;
        }
        foreach (array('facebook', 'instagram', 'linkedin', 'youtube', 'google') as $k) {
            if ($data[$k] !== '' && !preg_match('#^https?://#i', $data[$k])) {
                echo ucfirst($k) . " link must start with http:// or https://"; return;
            }
        }

        file_put_contents(WRITEPATH . 'site_settings.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo "1";
    }
}
?>
