<?php

class eventdetailcontroller extends CI_Controller
{
    public function eventdetail($id)
    {
        $this->db->where('event_id',$id);
        $file['eventdetail']=$this->db->get('events')->row();
        $this->load->view('template/header');
        $this->load->view('event/eventdetail',$file);
        $this->load->view('template/footer');
    }
}

?>