<?php 
class statecontroller extends CI_Controller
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
        $this->load->model('state_model');
        $file['data']=$this->state_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('state/showstate',$file);
    }
    public function status($id)
    {
        $this->load->model('state_model');
        $this->state_model->status($id);
        redirect('statecontroller');
    }

    public function addstate()
    {

        $file['data']=$this->db->get('country')->result();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('state/addstate',$file);
    }

    public function insert()
    {
        $this->load->model('state_model');
        $this->state_model->insertone();
        $this->index();
    }

    public function edit($id)
    {
        $this->load->model('state_model');
        $file['edit']=$this->state_model->edit($id);

        $file['data']=$this->db->get('country')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('state/updatestate',$file);

    }

    public function update($id)
    {
        $this->load->model('state_model');
        $this->state_model->updatestate($id);
        redirect('statecontroller');
    }

    public function delete($id)
    {
        $this->db->where('state_id',$id);
        $this->db->delete('state');
        redirect('statecontroller');
    }


}
?>