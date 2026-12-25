<?php if ( !defined('BASEPATH')) exit('No direct script access allowed');
class Mdl_login extends CI_Model
{
    
	public function validate()
	{
// 	    echo "kjcbskjcsbkjcsbc"; die();
// 	    echo  "sjhvacjhsvchjasc"; die();
	    $where=array(
	        "username"=>$this->input->post('user'),
	        "password"=>md5($this->input->post('pass')),
	    );
	    
	    $query=$this->db->where($where)->get('admin_profile');
// 	    print_r($_SESSION);die();
	    if($query->num_rows()>0){
	        $res=$query->result();
	        $ses_data=array(
	            'name'=>$res[0]->name,
	            'username'=>$res[0]->username,
	            'user_id'=>$res[0]->id,
	            //'type'=>$res[0]->usertype,
	        );
	        $this->session->set_userdata($ses_data);
	        return true;
	    }else{
	        return false;
	    }
	}
    function change_pwd($current, $new)
    {
        $user_id = $this->session->userdata('user_id');
        $where = array('password' => md5($current));
        if ($user_id) { $where['id'] = $user_id; } else { $where['username'] = $this->session->userdata('username'); }

        $row = $this->db->where($where)->get('admin_profile');
        if ($row->num_rows() <= 0) {
            return false;
        }
        $this->db->where($where);
        $this->db->update('admin_profile', array('password' => md5($new)));
        return true;
    }

    function update_profile($new_name, $new_username)
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $row = $this->db->where('username', $this->session->userdata('username'))->get('admin_profile')->result();
            $user_id = $row ? $row[0]->id : 0;
        }
        if (!$user_id) { return false; }

        // Username must be unique among the other admins
        foreach ($this->db->where('username', $new_username)->get('admin_profile')->result() as $other) {
            if ((int) $other->id !== (int) $user_id) {
                return false;
            }
        }

        $this->db->where('id', $user_id);
        $this->db->update('admin_profile', array('name' => $new_name, 'username' => $new_username));
        return true;
    }
	//Copyright @ Groveus (www.groveus.com)
}
