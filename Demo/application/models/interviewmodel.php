<?php
class interviewmodel extends CI_Model
{
    public function insert()
    {
        $name=$this->input->post('name');
        $email=$this->input->post('email');
        $password=$this->input->post('pass');

        $ins=array
        (
            "name"=>$name,
            "email"=>$email,
            "password"=>$password
        );

        $this->db->insert('interview',$ins);
    }

    public function viewdata()
    {
        return $this->db->get('interview')->result();
    }

    public function edit($id)
    {
        $this->db->where('id',$id);
        return $this->db->get('interview')->row();
    }

    public function update($id)
    {
        $name=$this->input->post('name');
        $email=$this->input->post('email');
        $pass=$this->input->post('pass');

        $up=array
        (
            'name'=>$name,
            'email'=>$email,
            'password'=>$pass
        );

        $this->db->where('id',$id);
        $this->db->update('interview',$up);

    }
}

?>