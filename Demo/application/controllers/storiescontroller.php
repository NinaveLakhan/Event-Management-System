<?php
class storiescontroller extends CI_Controller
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
        $this->load->model('stroies_model');
        $file['data']=$this->stroies_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('stories/showstories',$file);
    }

    public function status($id)
    {
        $this->load->model('stroies_model');
        $this->stroies_model->status($id);
        redirect('storiescontroller');
    }

    public function addstories()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('stories/addstories');
    }

    public function insert()
    {
        $this->load->model('stroies_model');
        $this->stroies_model->insertone();
        redirect('storiescontroller');
    }

    public function update($id)
    {
        $this->load->model('stroies_model');
        $this->stroies_model->update($id);
        redirect('storiescontroller');
    }

    public function edit($id)
    {
        $this->load->model('services_model');
        $file['edit']=$this->services_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('stories/updatestories',$file);
    }

    public function delete($id)
    {
        $this->db->where('stories_id',$id);
        $this->db->delete('stories');
        redirect('storiescontroller');
    }
}
?>