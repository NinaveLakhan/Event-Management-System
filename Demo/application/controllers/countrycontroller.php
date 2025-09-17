<?php 
class countrycontroller extends CI_Controller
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
        $this->load->model('country_model');
        $file['data']=$this->country_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('country/showcountry',$file);
    }

    public function status($id)
    {
        $this->load->model('country_model');
        $this->country_model->status($id);
        redirect('countrycontroller');
    }

    public function addcountry()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('country/addcountry');
    }

    public function insert()
    {
        $this->load->model('country_model');
        $this->country_model->insertone();
        $this->index();
    }

    public function edit($id)
    {
        $this->load->model('country_model');
        $file['edit']=$this->country_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('country/updatecountry',$file);
    }

    public function update($id)
    {
        $this->load->model('country_model');
        $this->country_model->update($id);
        $this->index();
    }

    public function delete($id)
    {
        $this->db->where('country_id',$id);
        $this->db->delete('country');
        redirect('countrycontroller');
    }
}
?>