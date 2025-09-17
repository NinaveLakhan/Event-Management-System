<?php
    class filemodel extends CI_Model
    {
        public function insertstud()
        {
            $name1=$this->input->post('name');
            $email1=$this->input->post('email');
            $pwd1=$this->input->post('pwd');

            $ins=array(
                    'name'=>$name1,
                    'email'=>$email1,
                    'password'=>$pwd1
            );
            $this->db->insert('pro',$ins);
            echo"1 row inserted";
        }

        public function studisp()
        {
            return $this->db->get('pro')->result(); 
        }
    }
?>