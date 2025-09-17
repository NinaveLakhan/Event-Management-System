<?php 
class regcontroller extends CI_Controller
{
    $this->load->view('login3');
}
public function login3 ()
    {
        $this->load->view('template1/header1');
        $this->load->view('template1/sitebar1');
        $this->load->view('template1si/deshboard1');

    }
?>