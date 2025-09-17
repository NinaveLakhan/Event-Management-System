<?php
    class crudcontroller extends CI_Controller
    {
        public function index()
        {
            $file['error']="";
            $this->load->view('login',$file);
        }

        public function home()
        {
            $this->load->view('view1');   
        }

        public function login()
        {
            $this->load->model('crudmodel');
            $cnt=$this->crudmodel->login();
            if($cnt > 0)
            {
                $this->home();
            }
            else{
                $file['error']="Invalid Email and Pass";
                $this->load->view('login',$file);
            }
        }
    

        public function insert()
        {
            $this->load->model('crudmodel');
            $this->crudmodel->insertstud();
            $this->disp1();
        }
        public function disp1()
        {
            $this->load->model('crudmodel');
            $file['data']=$this->crudmodel->studisp();
            $this->load->view('disp',$file);
        }

        public function del($id)
        {
            $this->load->model('crudmodel');
            $this->crudmodel->del($id);
            // redirect('crudcontroller');
            $this->disp1();
        }
        public function edit($sid)
        {
            $this->load->model('crudmodel');
            $file['edit']=$this->crudmodel->edit($sid);
            $this->load->view('edit',$file);
        }

        public function update()
        {
            $this->load->model('crudmodel');
            $this->crudmodel->update();
            // redirect('crudcontroller');
            $this->disp1();  
        }
    }
?>