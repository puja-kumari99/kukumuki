<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Dashboard extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
    }
    function index()
    {
    }
    function admin()
    {
        $this->load->view('view');
    }
    function fetch_cards_data()
    {
        $recent_bookings = $this->db->order_by('id', 'DESC')->limit(4)->get('bookings')->result_array();

        $data = array(
            "bookings"        => $this->db->get('bookings')->num_rows(),
            "blog"            => $this->db->get('blog')->num_rows(),
            "reviews"         => $this->db->get('reviews')->num_rows(),
            "recent_bookings" => $recent_bookings,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    function fetch_notifications()
    {
        $recent_bookings = $this->db->order_by('id', 'DESC')->limit(4)->get('bookings')->result_array();

        $notifications = array();

        foreach ($recent_bookings as $b) {
            $name = !empty($b['name']) ? $b['name'] : 'Customer #' . $b['id'];
            $service = (!empty($b['service']) ? $b['service'] : (!empty($b['msg']) ? $b['msg'] : 'New enquiry')) . (!empty($b['source']) ? ' · ' . $b['source'] : '');
            $time = !empty($b['timestamp']) ? date('d M Y h:i A', strtotime($b['timestamp'])) : 'Recently';

            $notifications[] = array(
                'id'       => 'enquiry_' . $b['id'],
                'type'     => 'enquiry',
                'title'    => 'New Enquiry: ' . $name,
                'desc'     => $service,
                'time'     => $time,
                'link'     => '#/enquiries',
                'icon'     => 'fa-calendar-check-o',
                'bg_color' => 'notif-icon-blue'
            );
        }


        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'status'        => 'success',
            'notifications' => $notifications,
            'total'         => count($notifications)
        )));
    }
}
