<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Login extends MX_Controller 
{
 	function index()
	{
		if ($this->session->userdata('username')) {
			redirect('app');
		}
		$data['heading']="LOGIN";
		$data['title']="Login Section ";
		$this->load->view('login',$data);
	}
	function check_valid_session()
	{
	    if($this->session->userdata('username'))
	        echo "1";
	    else echo "0";
	}
	function test(){
		print_r($_SESSION);
	}
	function check()
	{
		$this->load->library('form_validation');
	
		$this->form_validation->set_rules('user','Username','trim|required');
		$this->form_validation->set_rules('pass','Password','trim|required|min_length[6]');
	
		if($this->form_validation->run()==true)
		{
		    
			$this->load->model('mdl_login');
			if($this->mdl_login->validate()==true)
			{
				redirect('app');
			}
			else
			{
				$data['msg']= "Unauthorise User !!! ";
				$data['heading']="LOGIN";
        		$data['title']="Login Section ";
        		$this->load->view('login',$data);
			}
		}
		else
		{
			$this->index();
		}
	}
	
	
    function change_password()
    {
        $this->require_login();
        $this->load->view('account');
    }

    private function require_login()
    {
        if (!$this->session->userdata('username')) {
            echo "<div class='alert alert-danger'>Your session has expired. Please log in again.</div>";
            die();
        }
    }

    function change_password_submit()
    {
        $this->require_login();

        $current = trim((string) $this->input->post('currentpass'));
        $new     = trim((string) $this->input->post('newpass'));
        $confirm = trim((string) $this->input->post('cmpassword'));

        $errors = array();
        if ($current === '') { $errors[] = 'The Current Password field is required.'; }
        if ($new === '') { $errors[] = 'The New Password field is required.'; }
        elseif (strlen($new) < 6 || strlen($new) > 15) { $errors[] = 'The New Password must be 6 to 15 characters long.'; }
        if ($confirm !== $new) { $errors[] = 'The Confirm Password does not match the New Password.'; }
        if (!$errors && $current === $new) { $errors[] = 'The New Password must be different from the Current Password.'; }

        if ($errors) {
            echo "<div class='alert alert-danger'>" . implode('<br>', array_map('htmlspecialchars', $errors)) . "</div>";
            return;
        }

        $this->load->model('mdl_login');
        if ($this->mdl_login->change_pwd($current, $new)) {
            echo "<div class='alert alert-success'>Password Changed Successfully</div>";
        } else {
            echo "<div class='alert alert-danger'>Current password is incorrect.</div>";
        }
    }

	 function logout()
	 {	
		$this->session->set_userdata('');
		$this->session->sess_destroy();
		redirect('login');
	}

    function update_profile_submit()
    {
        $this->require_login();

        $name     = trim(strip_tags((string) $this->input->post('profile_name')));
        $username = trim(strip_tags((string) $this->input->post('profile_username')));

        $errors = array();
        if ($name === '') { $errors[] = 'The Name field is required.'; }
        if ($username === '') { $errors[] = 'The Username field is required.'; }
        elseif (!preg_match('/^[A-Za-z0-9_.@-]{3,50}$/', $username)) { $errors[] = 'Username must be 3 to 50 characters (letters, numbers, . _ - @).'; }

        if ($errors) {
            echo "<div class='alert alert-danger'>" . implode('<br>', array_map('htmlspecialchars', $errors)) . "</div>";
            return;
        }

        $this->load->model('mdl_login');
        if ($this->mdl_login->update_profile($name, $username)) {
            $this->session->set_userdata(array('name' => $name, 'username' => $username));
            echo "<div class='alert alert-success'>Profile Updated Successfully. Reloading...</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to update profile. Username might already exist.</div>";
        }
    }
	//Copyright @ Groveus (www.groveus.com)
}


