<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Mdl_contact extends CI_Model
{
    private $table = "bookings";

    function __construct()
    {
        parent::__construct();
    }

    function view_enquiries($where = null)
    {
        if ($where)
            $this->db->where($where);
        $this->db->order_by('id', 'desc');
        return $this->db->get($this->table);
    }

    function update_enquiry($where, $data)
    {
        $this->db->where($where);
        $this->db->update($this->table, $data);
        return $this->db->affected_rows();
    }

    function delete_enquiry($where)
    {
        $this->db->where($where);
        $this->db->delete($this->table);
        return $this->db->affected_rows();
    }
}
?>
