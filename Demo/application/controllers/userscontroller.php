<?php
class userscontroller extends CI_Controller
{

    public function __construct()
    {
        parent ::__construct();
        if($this->session->userdata('adminlogin')=="")
        {
            redirect('Logincontroller');
        }
    }

    
    public function index()
    {
        $this->load->model('users_model');
        $file['data']=$this->users_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('users/showusers',$file);
    }

    public function status($id)
    {
        $this->load->model('users_model');
        $this->users_model->status($id);
        redirect('userscontroller');
    }

    public function addusers()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('users/addusers');   
    }

    public function insert()
    {
        $this->load->model('users_model');
        $this->users_model->insertone();
        $this->index();
    }

    public function edit($id)
    {
        $this->load->model('users_model');
        $file['edit']=$this->users_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('users/updateuser',$file);
    }

    public function update($id)
    {
        $this->load->model('users_model');
        $this->users_model->update($id);
        redirect('userscontroller');
    }

    public function delete($id)
    {
        $this->db->where('user_id',$id);
        $this->db->delete('user');
        redirect('userscontroller');
    }
    
}
?>