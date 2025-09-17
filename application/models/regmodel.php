<?php

class regmodel extends CI_Model
{
    public function insertdata()
    {
        $name=$this->input->post('name');
        $email=$this->input->post('email');
        $mobile=$this->input->post('mob');
        $password=$this->input->post('pass');
        $address=$this->input->post('add');
        $pincode=$this->input->post('pin');

        $sign=array
        (
            'u_name'=>$name,
            'u_email'=>$email,
            'u_mobile'=>$mobile,
            'u_password'=>$password,
            'u_address'=>$address,
            'u_pincode'=>$pincode
        );

        $this->db->insert('user',$sign);

    }
}

?>