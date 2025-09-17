<?php 
class eventbookcontroller extends CI_Controller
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
        $this->load->model('eventbook_model');
        $file['data']=$this->eventbook_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsbook/showeventbook',$file);
    }

    public function edit($id)
    {
        $file['data']=$this->db->get('events')->result();
     
        $this->load->model('eventbook_model');
        $file['edit']=$this->eventbook_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsbook/updatebook',$file);

    }

    public function update($id)
    {
        $this->load->model('eventbook_model');
        $this->eventbook_model->updatebook($id); 
        redirect('eventbookcontroller');
    }

    public function delete($id)
    {
        $this->db->where('ebn_id',$id);
        $this->db->delete('eventbooknow');
        redirect('eventbookcontroller');
    }
}
?>