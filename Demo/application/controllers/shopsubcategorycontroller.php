<?php 
class shopsubcategorycontroller extends CI_Controller
{

    public function __construct()
    {
        parent ::__construct();
        if($this->session->userdata('adminlogin')=="")
        {
            redirect('Logincontroller');
        }
    }

    
    public function index()
    {
        $this->load->model('shopsubcategory_model');
        $file['data']=$this->shopsubcategory_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('shopsub_category/showshopsubcat',$file);
    }


    public function status($id)
    {
        $this->load->model('shopsubcategory_model');
        $this->shopsubcategory_model->status($id);
        redirect('shopsubcategorycontroller');
    }

    public function addshopsubcat()
    {
        $file['data']=$this->db->get('shop_category')->result();
        
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('shopsub_category/addshopcat',$file);   
    }
    
    public function insert()
    {
        $this->load->model('shopsubcategory_model');
        $this->shopsubcategory_model->insertone();
        $this->index();
    }

    public function edit($id)
    {
        $this->load->model('shopsubcategory_model');
        $file['edit']=$this->shopsubcategory_model->edit($id); 
        $file['data']=$this->db->get('shop_category')->result();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('shopsub_category/updateshopsub',$file);
    }

    public function update($id)
    {
        $this->load->model('shopsubcategory_model');
        $this->shopsubcategory_model->updateshopsub($id);
        $this->index();
    }

    public function delete($id)
    {
        $this->db->where('ssubcat_id',$id);
        $this->db->delete('shop_subcategory');
        redirect('shopsubcategorycontroller');
    }
}
?>