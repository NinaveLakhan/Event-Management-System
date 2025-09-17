<?php

class eventbookcontroller extends CI_Controller
{
    public function eventbook($id)
    {
        $name=$this->input->post('name');
        $phone=$this->input->post('phone');
        $email=$this->input->post('email');
        $date=$this->input->post('date');
        $gust=$this->input->post('gust');
       
        $ins=array
        (
                "event_id"=>$id,
                "cust_name"=>$name,
                "cust_email"=>$email,
                "cust_mobile"=>$phone,
                "cust_address"=>$gust,
                "cust_otp"=>rand(10,10000)
        );

        $this->db->insert('eventbooknow',$ins);
        $this->load->view('template/header');
        $this->load->view('event/success');
        $this->load->view('template/footer');
    }







    public function eventbook1($id)
    {
        $name=$this->input->post('name');
        $phone=$this->input->post('phone');  
        
        $ins=array
        (
            "event_id"=>$id,
               
            "cust_name"=>$name,  
            "cust_email"=>"",
            "cust_mobile"=>$phone,
            "cust_address"=>"",

            "cust_otp"=>""
           
        );

        $this->db->insert('eventbooknow',$ins);
        $this->load->view('template/header');
        $this->load->view('event/success');
        $this->load->view('template/footer');
    }
}

?>