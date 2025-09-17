<?php 
class eventreviewscontroller extends CI_Controller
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
        $this->load->model('review_moodel');
        $file['data']=$this->review_moodel->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsreviews/showeventreview',$file);
    }

    public function addeventreview()
    {
        $file['data']=$this->db->get('events')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsreviews/addreviews',$file);
    }

    public function insert()
    {
        $this->load->model('review_moodel');
        $this->review_moodel->insertewview();
    }

    public function update($id)
    {
        $this->load->model('review_moodel');
        $this->review_moodel->updatereviews($id);
        redirect('eventreviewscontroller');
    }

    public function edit($id)
    {
        $file['data']=$this->db->get('events')->result();

        $this->load->model('review_moodel');
        $file['edit']=$this->review_moodel->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Eventsreviews/updatereviews',$file);

    }

    public function delete($id)
    {
        $this->db->where('er_id',$id);
        $this->db->delete('event_reviewes');
        redirect('eventreviewscontroller');
    }
}
?>