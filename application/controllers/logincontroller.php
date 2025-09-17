<?php
class logincontroller extends CI_Controller
{
    public function index()
    {
        $file['err']="";
        $this->load->view('template/header');
        $this->load->view('Login',$file);
        $this->load->view('template/footer');
    }

    public function deshboard()
    {
       if($this->session->userdata('userlogin')=="")
       {
            redirect('logincontroller');
       }
       else
       {
        $file['err']="";
        $this->load->view('template/header');
        $this->load->view('Login',$file);
        $this->load->view('template/footer');
       }
    } 

    public function chklogin()
    {
        $email=$this->input->post('email');
        $pass=$this->input->post('password');

        $this->db->where('u_email',$email);
        $this->db->where('u_password',$pass);
        $data=$this->db->get('user')->result();


        $this->db->where('u_email',$email);
        $this->db->where('u_password',$pass);
        $data2=$this->db->get('user')->row();
        if(count($data)>0)
        {
            $this->session->set_userdata('userid',$data2->user_id);
            
            $this->session->set_userdata('userlogin',$data2->u_name);
              redirect('homecontroller');
        }
        else
        {
            $file['err']="Invalid Email Or Password";
            $this->load->view('template/header');
            $this->load->view("Login",$file);
            $this->load->view('template/footer');
  
        }

    }


    public function logout()
    {
        session_destroy();
        redirect('logincontroller');
    }

    public function sign()
    {
        $this->load->model('regmodel');
        $this->regmodel->insertdata();
        redirect('homecontroller');
    }
}

?>