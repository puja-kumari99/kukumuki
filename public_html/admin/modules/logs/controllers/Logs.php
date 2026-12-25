<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Silent audit trail: other modules call add_data() when something is deleted.
 * There is no logs screen in the admin panel any more.
 */
class Logs extends MX_Controller{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
        $this->load->model('logs_mdl');
    }
	function add_data($title, $object)
	{
	    $data['data']=$object;
	    $data['data_title']=$title;
	    $data['date'] = date("d/m/Y");
	    $data['time'] = date("h:i:s");
	    $data['user']=$this->session->userdata('username');
	   
	    return $this->logs_mdl->add_data($data);
	}
	//Copyright @ Groveus (www.groveus.com)	
}
