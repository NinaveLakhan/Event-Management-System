<?php
    class crudmodel extends CI_Model
    {

        
        public function login()
        {
            $email=$this->input->post('email');
            $pwd=$this->input->post('pwd');
            
            $this->db->where('email',$email);
            
            $this->db->where('password',$pwd);
            $db=$this->db->get('hey')->result();
            return count($db);

        }


        public function insertstud()
        {
            $name=$this->input->post('naav');
            $email=$this->input->post('ema');
            $pass=$this->input->post('pwd');

            $ins=array("std_name"=>$name,
                        "std_email"=>$email,
                        "std_password"=>$pass);

            $this->db->insert('hey',$ins);
            echo "1 row inserted";
        }

        public function studisp()
        {
            return $this->db->get('hey')->result(); 
        }
        public function del($id)
        {
            $this->db->where('id',$id);
            $this->db->delete('hey');
        }
        
        public function edit($sid)
        {
            $this->db->where('id',$sid);
            return $this->db->get('hey')->row(); 
        }

        public function update()
        {
            $id=$this->input->post('id');
            $name=$this->input->post('naav');
            $email=$this->input->post('ema');
            $pass=$this->input->post('pwd');

            $up=array
                    (
                        
                        "std_name"=>$name,
                        "std_email"=>$email,
                        "std_password"=>$pass
                    );
                    $this->db->where('id',$id);
                    $this->db->update('hey',$up);
        }
    }
?>