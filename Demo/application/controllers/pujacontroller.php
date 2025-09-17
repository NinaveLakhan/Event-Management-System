<?php
class pujacontroller extends CI_Controller
{
    public function index()
    {
        $this->load->view('form1');
    }
    public function insert()
    {
        $this->load->model('manoj');
        $this->model->manoj1();

    }
}
?>