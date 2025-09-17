<?php
class addtocartcontroller extends CI_Controller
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
        $this->load->model('addtocart_model');
        $file['data']=$this->addtocart_model->getdata();
       
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Addtocart/showaddtocart',$file);
    }

    public function edit($id)
    {
        $this->load->model('addtocart_model');
        $file['edit']=$this->addtocart_model->edit($id);

        $file['user']=$this->db->get('user')->result();
        $file['pro']=$this->db->get('product')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Addtocart/updateaddtocart',$file);
    }

    public function update($id)
    {
        $this->load->model('addtocart_model');
        $this->addtocart_model->update($id);
        redirect('addtocartcontroller');
    }

    public function delete($id)
    {
        $this->db->where('atc_id',$id);
        $this->db->delete('addtocart');
        redirect('addtocartcontroller');
    }

}
?>