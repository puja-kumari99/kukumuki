<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Blog extends MX_Controller
{
    //wGtRkO8VoEyUjS
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
        $this->load->model('mdl_blog');
    }
   
    function index()
    {
        $this->load->view('form');
    }
    
    function save_data()
    {
//         print_r($_FILES); die();
//         echo "swdsds";die();
        $this->load->library('form_validation');
        $this->form_validation->set_rules("title","Title","required|trim");
        $this->form_validation->set_rules("description","Description","required|trim");
        $this->form_validation->set_rules("date","Date","required|trim");
        $this->form_validation->set_rules("time","Time","required|trim");
        $this->form_validation->set_rules("author","Author","trim"); 
        $this->form_validation->set_rules("tags","Tags","trim"); 
        $this->form_validation->set_rules("meta_title","Meta Title","trim|max_length[255]");
        $this->form_validation->set_rules("meta_desc","Meta Description","trim|max_length[300]");
        $this->form_validation->set_rules("slug","Slug","trim|max_length[255]");
        
        if ($this->form_validation->run()==TRUE)
        {
            $data['title']=$_POST['title'];
            $data['description']=$_POST['description'];
            $data['author']=$_POST['author'];
             $data['date']=$_POST['date'];
            $data['time']=$_POST['time']; 
            $data['tags']=$_POST['tags']; 
            $data['meta_title']=$_POST['meta_title'];
            $data['meta_desc']=$_POST['meta_desc'];
            $data['slug']=$_POST['slug'];
            if (empty($data['slug'])) {
                $data['slug'] = $this->slugify($data['title']);
            }
            if (!isset($_POST['b_id']) || !$_POST['b_id']) {
                $data['views'] = 0;
                $data['main_title'] = $data['title'];
            }
          
            if (!empty($_FILES['image']['name'])) 
            {
                // $data['url_type']=0;
                $data['image']=$this->image_upload($data['title']);
                if ($_POST['old_image'])
                {
                    $this->remove_image($_POST['old_image']);
                }
            }else if ($this->input->post('image_url')){
                // $data['url_type']=1;
                $data['image']=$this->input->post('image_url');
                if ($_POST['old_image'])
                {
                    $this->remove_image($_POST['old_image']);
                }
            }else{
                if (!isset($_POST['b_id']) || !$_POST['b_id']) {
                    $data['image'] = '';
                }
            }
            
            if (isset($_POST['b_id']) && $_POST['b_id'])//update
            {
                $where['b_id']=$_POST['b_id'];
                echo $this->mdl_blog->update_data($where,$data);
            }
            else //add
            {
               
                echo $this->mdl_blog->add_data($data);
            }
        }
        else
        {
            echo validation_errors();
        }
    }
    
    function view_data()
    {
        $where=null;
        if (isset($_GET['b_id']))
	         $where['b_id']=$_GET['b_id'];
        
        if (isset($_GET['data']))
	        $select=$_GET['data'];
	    else $select="*";
        
	    
        $return=$this->mdl_blog->view_data($where,$select);
        $this->output->set_content_type('application/json')->set_output(json_encode($return->result_array()));
    }
    
    function delete_data()
    {
        if (isset($_GET['id']) && $_GET['id'])
        {
            
            $this->db->where('b_id', $_GET['id']);
            foreach ($this->db->get("blog")->result() as $row)
            {
                $image_delete_path1=FCPATH . "assets/uploads/blog/" . $row->image;
                 $image_delete_path2=FCPATH . "assets/uploads/blog/thumb/" . $row->image;
            }
            if (!empty($image_delete_path1) && file_exists($image_delete_path1)) {
                unlink($image_delete_path1);
            }
            if (!empty($image_delete_path2) && file_exists($image_delete_path2)) {
                unlink($image_delete_path2);
            }
           
            $where['b_id']=$_GET['id'];
            echo $this->mdl_blog->delete_data($where) ? "1" : "0";
        }else echo "Not Deleted";
    }
    /**
     * Saves the uploaded cover: a copy up to 720px wide in uploads/blog and a 100px thumbnail in uploads/blog/thumb.
     * Returns the stored file name, or prints the error and stops.
     */
    function image_upload($title)
    {
        $file = isset($_FILES['image']) ? $_FILES['image'] : null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            echo "Image upload failed. Please try again with a smaller file."; die();
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            echo "Image is larger than 5MB."; die();
        }
        $info = @getimagesize($file['tmp_name']);
        $types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp');
        if (!$info || !isset($types[$info[2]])) {
            echo "Only JPG, PNG, GIF or WEBP images are allowed."; die();
        }
        $ext  = $types[$info[2]];
        $name = mt_rand(0, 85) . time() . '.' . $ext;
        $dir  = FCPATH . 'assets/uploads/blog/';
        if (!is_dir($dir . 'thumb')) { @mkdir($dir . 'thumb', 0777, true); }

        if (!$this->resize_to($file['tmp_name'], $info[2], $dir . $name, 720)
            || !$this->resize_to($file['tmp_name'], $info[2], $dir . 'thumb/' . $name, 100)) {
            echo "Could not process the image."; die();
        }
        return $name;
    }

    private function resize_to($src, $type, $dest, $maxWidth)
    {
        $loaders = array(IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_GIF => 'imagecreatefromgif', IMAGETYPE_WEBP => 'imagecreatefromwebp');
        $img = @$loaders[$type]($src);
        if (!$img) { return false; }
        $w = imagesx($img); $h = imagesy($img);
        if ($w > $maxWidth) {
            $nh = (int) round($h * $maxWidth / $w);
            $out = imagecreatetruecolor($maxWidth, $nh);
            imagealphablending($out, false); imagesavealpha($out, true);
            imagecopyresampled($out, $img, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
            imagedestroy($img); $img = $out;
        }
        imagealphablending($img, false); imagesavealpha($img, true);
        switch ($type) {
            case IMAGETYPE_PNG:  $ok = imagepng($img, $dest); break;
            case IMAGETYPE_GIF:  $ok = imagegif($img, $dest); break;
            case IMAGETYPE_WEBP: $ok = imagewebp($img, $dest, 85); break;
            default:             $ok = imagejpeg($img, $dest, 85);
        }
        imagedestroy($img);
        return $ok;
    }

    function remove_image($title)
    {
        if ($title && substr($title, 0, 4) != "http")
        {
            foreach (array("assets/uploads/blog/", "assets/uploads/blog/thumb/") as $dir) {
                $path = FCPATH . $dir . basename($title);
                if (is_file($path)) { @unlink($path); }
            }
        }
    }
    private function slugify($text)
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
        
        
}
?>

