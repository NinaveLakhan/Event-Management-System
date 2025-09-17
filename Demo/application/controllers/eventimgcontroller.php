<?php 
class eventimgcontroller extends CI_Controller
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
        $this->load->model('eventimg_model');
        $file['data']=$this->eventimg_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsimages/showeventimg',$file);
    }

    public function status_update($id)  
    {
        $this->load->model('eventimg_model');
        $this->eventimg_model->update_status($id);
        redirect('eventimgcontroller');
    }

    public function addeventimg()
    {
        $file['data']=$this->db->get('events')->result();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsimages/addimages',$file);
    }

    public function edit($id)
    {
        $file['data']=$this->db->get('events')->result();

        $this->load->model('eventimg_model');
        $file['edit']=$this->eventimg_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsimages/updateeventimg',$file);
    }

    public function update($id)
    {
        $this->load->model('eventimg_model');
        $this->eventimg_model->updateeventimg($id);
        redirect('eventimgcontroller');
    }

    public function insert()
    {
        $this->load->model('eventimg_model');
        $this->eventimg_model->insertimg();
        redirect('eventimgcontroller');
    }

    public function delete($id)
    {
        $this->db->where('eventimg_id',$id);
        $this->db->delete('eventimages');
        redirect('eventimgcontroller');
    }
}
?>