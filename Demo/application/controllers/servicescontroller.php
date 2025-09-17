<?php
class servicescontroller extends CI_Controller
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
        $this->load->model('services_model');
        $file['data']=$this->services_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('services/showoservice',$file);
    }

    public function status($id)
    {
        $this->load->model('services_model');
        $this->services_model->status($id);
        redirect('servicescontroller');
    }

    public function addservice()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('services/addservice');
    }

    public function insert()
    {
        $this->load->model('services_model');
        $this->services_model->insertone();
        redirect('servicescontroller');
    }

    public function edit($id)
    {
        $this->load->model('services_model');
        $file['edit']=$this->services_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('services/updateservice',$file);
    }

    public function update($id)
    {
        $this->load->model('services_model');
        $this->services_model->update($id);
        redirect('servicescontroller');
    }

    public function delete($id)
    {
        $this->db->where('service_id',$id);
        $this->db->delete('services');
        redirect('servicescontroller');
    }
}
?>