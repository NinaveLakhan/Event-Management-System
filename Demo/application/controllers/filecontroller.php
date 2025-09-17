<?php 
class filecontroller extends CI_Controller
{
    public function index()
    {
        $this->load->view('view2');
    }
    public function insert()
    {
        $this->load->model('filemodel');
        $this->filemodel->insertstud();
    }
    public function disp3()
    {
        $this->load->model('filemodel');
        $file['data']=$this->filemodel->studisp();
        $this->load->view('disp2',$file);
    }
}

?>