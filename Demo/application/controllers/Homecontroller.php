<?php 
class Homecontroller extends CI_Controller
{
    public function index()
    {
        $this->load->view('form');
    }
    public function insert()
    {
       $this->load->model('homemodel');
       $this->homemodel->insertstudent();
       redirect('Homecontroller');
    }
    public function studdata()
    {
       $this->load->model('homemodel');
       $file['data']=$this->homemodel->studview();

       $this->load->view('studview',$file);
    }
    
    public function update()
    {
        $this->load->model('homemodel');
        $this->homemodel->updatestud();
        redirect('Homecontroller');
    }

    public function edit($id)
    {
        $this->load->model('homemodel');
        $file['data']=$this->homemodel->edit($id);

        $this->load->view('edit',$file);
    }

}

?>  

