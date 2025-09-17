<?php 
class showsubcategory_controller extends CI_Controller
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
        $this->load->model('showsubcategory_model');
        $file['data']=$this->showsubcategory_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('subcategory/showsubcategory',$file);
    }

    public function status($id)
    {
        $this->load->model('showsubcategory_model');
        $this->showsubcategory_model->status($id);
        redirect('showsubcategory_controller');
    }
    public function addsub_cat()
    {
        $file['cat']=$this->db->get('category')->result();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('subcategory/addsub_cat',$file);
    }

    public function insert()
    {
        $this->load->model('showsubcategory_model');
        $this->showsubcategory_model->insertone();
        redirect("showsubcategory_controller");
    }

    public function edit($id)
    {
        $this->load->model('showsubcategory_model');
        $file['edit']=$this->showsubcategory_model->edit($id);
        $file['cat']=$this->db->get('category')->result();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('subcategory/updatesubcat',$file); 
    }
    
    public function update($id)
    {       
        $this->load->model('showsubcategory_model');
        $this->showsubcategory_model->updatesubcat($id);
        $this->index();
    }

    public function delete($id)
    {
        $this->db->where('subcat_id',$id);
        $this->db->delete('subcategory');
        redirect('showsubcategory_controller');
    }

}
?>