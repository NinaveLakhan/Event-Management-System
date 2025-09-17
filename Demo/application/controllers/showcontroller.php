<?php
    class showcontroller extends CI_Controller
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
            $this->load->model('ategory_model');
            $file['event']=$this->ategory_model->getdata();
            $this->load->view('template/header');
            $this->load->view('template/sitebar');
            $this->load->view('category/showcategory',$file);
        }

        public function status($id)
        {
            $this->load->model('ategory_model');
            $this->ategory_model->status($id);
            redirect('showcontroller');
        }
         
        public function addcategory()
        {   
           // $file['category']=$this->ategory_model->getdata('category')->result();
            $this->load->view('template/header');
            $this->load->view('template/sitebar');
            $this->load->view('category/addcategory');   
        }
        
        public function insert()
        {
            $this->load->model('ategory_model');
            $this->ategory_model->insertstud();
            redirect('showcontroller');
        }
        public function edit($id)
        {
            $this->load->model('ategory_model');
            $file['edit']=$this->ategory_model->editcat($id);
            $this->load->view('template/header');
            $this->load->view('template/sitebar');
            $this->load->view('category/updatecat',$file); 
        }
        public function delete($id)
        {
            $this->load->model('ategory_model');
            $this->ategory_model->delete($id);
            redirect('showcontroller');
        }
        public function update($id)
        {
            $this->load->model('ategory_model');
            $this->ategory_model->updatecat($id);
            $this->index();
        }

    }
?>
