<?php 
    class homemodel extends CI_Model
    {
        public function insertstudent()
        {
            $name=$this->input->post('name');
            $email=$this->input->post('email');
            $pwd=$this->input->post('pwd');
            
            $ins =array
            (
                "name"=>$name,
                "email"=>$email,
                "password"=>$pwd
            );

            $this->db->insert('student',$ins);
            echo "1 row inserted";
        }

        public function studview()
        {
            return $this->db->get('student')->result();
        }

        public function updatestud($id)
        {
            $name=$this->input->post('name');
            $email=$this->input->post('email');
            $pwd=$this->input->post('pwd');
            
            $ins =array
            (
                "name"=>$name,
                "email"=>$email,
                "password"=>$pwd
            );

            $this->db->where('id',$id);
            $this->db->update('student',$ins);
        }

        public function edit($id)
        {
            $this->db->where('id',$id);
            return $this->db->get('student')->row();
        }
    }
?>