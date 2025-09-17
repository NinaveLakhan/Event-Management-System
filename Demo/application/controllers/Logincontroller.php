<?php
class Logincontroller extends CI_Controller
{
    public function index()
    {
        if($this->session->userdata('adminname')=="")
        {
        $file['err']="";
        $this->load->view("login2",$file);
        }
        else
        {
            redirect('Logincontroller/deshboard');
        }
    }
    public function login2()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('template/deshboard');
    }
    public function deshboard()
    {
       if($this->session->userdata('adminlogin')=="")
       {
            redirect('Logincontroller');
       }
       else
       {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('template/deshboard');
       }
    } 

    public function chklogin()
    {
        $email=$this->input->post('txtemail');
        $password=$this->input->post('txtpassword');

        $this->db->where('admin_email',$email);
        $this->db->where('admin_password',$password);
        $data=$this->db->get('admin')->row();
        
        $this->db->where('admin_email',$email);
        $this->db->where('admin_password',$password);
        $data2=$this->db->get('admin')->result();
        

        if(count($data2)>0)
        {
            $this->session->set_userdata('adminlogin',$data->admin_name);
            redirect('Logincontroller/deshboard');
        }
        else
        {
            $file['err']="Invalid Email Or Password";
            $this->load->view("login2",$file);
        }

    }
    public function logout()
        {
            $this->session->unset_userdata('adminlogin');
            redirect('Logincontroller');      
        }
}
?>