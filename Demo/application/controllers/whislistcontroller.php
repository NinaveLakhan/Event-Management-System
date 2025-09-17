<?php
class whislistcontroller extends CI_Controller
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
        $this->load->model('whislist_model');
        $file['data']=$this->whislist_model->getdata();
       
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('whislist/showwhislist',$file);
    }

    public function edit($id)
    {
        $this->load->model('whislist_model');
        $file['edit']=$this->whislist_model->edit($id);

        $file['user']=$this->db->get('user')->result();
        $file['pro']=$this->db->get('product')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('whislist/updatewishlist',$file);
    }

    public function update($id)
    {
        $this->load->model('whislist_model');
        $this->whislist_model->update($id);
        redirect('whislistcontroller');
    }

    public function delete($id)
    {
        $this->db->where('wi_id',$id);
        $this->db->delete('wishlist');
        redirect('whislistcontroller');
    }
}
?>