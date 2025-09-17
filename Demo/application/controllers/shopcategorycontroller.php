<?php 
class shopcategorycontroller extends CI_Controller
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
        $this->load->model('shopcategory_model');
        $file['data']=$this->shopcategory_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('shop_category/showshopcat',$file);
    }

    public function status($id)
    {
        $this->load->model('shopcategory_model');
        $this->shopcategory_model->status($id);
        redirect('shopcategorycontroller');
    }

    public function addshopcat()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('shop_category/addshopcat');
    }
    
    public function insert()
    {
        $this->load->model('shopcategory_model');
        $this->shopcategory_model->insertshop();
        redirect('shopcategorycontroller');
    }

    public function delete($id)
    {
        $this->db->where('scat_id',$id);
        $this->db->delete('shop_category');
        redirect('shopcategorycontroller');
    }

    public function edit($id)
    {
        $this->load->model('shopcategory_model');
        $file['edit']=$this->shopcategory_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('shop_category/updateshop',$file);
    }

    public function update($id)
    {
        $shop=$this->input->post('shopname');

        $up=array
        (
            'scat_name'=>$shop
        );
    $this->db->where('scat_id',$id);
    $this->db->update('shop_category',$up);
    redirect('shopcategorycontroller');
    }
    
}
?>