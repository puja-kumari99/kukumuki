<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Enquiries: every website form (callback box, quote popup, service page, contact page)
 * is stored in the single `bookings` table and managed from here.
 */
class Contact extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
        $this->load->model('mdl_contact');
    }

    function index()
    {
        $this->load->view('enquiries');
    }

    function enquiries()
    {
        $this->load->view('enquiries');
    }

    function view_enquiries()
    {
        $return = $this->mdl_contact->view_enquiries();
        $this->output->set_content_type('application/json')->set_output(json_encode($return->result_array()));
    }

    function update_enquiry()
    {
        $id = $this->input->post('id');
        if (!$id) {
            echo "Invalid enquiry id";
            return;
        }
        $status = $this->input->post('status') === 'converted' ? 'converted' : 'not_converted';
        $data = array(
            "status"      => $status,
            "drop_reason" => $status === 'converted' ? '' : $this->input->post('drop_reason')
        );
        echo $this->mdl_contact->update_enquiry(array("id" => $id), $data);
    }

    function delete_enquiry()
    {
        if (isset($_GET['id']) && $_GET['id'])
        {
            $where['id'] = $_GET['id'];
            $object = json_encode($this->mdl_contact->view_enquiries($where)->result());

            $this->load->module("logs");
            if ($this->logs->add_data("Enquiry Delete", $object)) {
                echo $this->mdl_contact->delete_enquiry($where);
            }
        }
    }
}
?>
