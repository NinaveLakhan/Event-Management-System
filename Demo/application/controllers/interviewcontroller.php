<?php
class interviewcontroller extends CI_Controller
{
    public function index()
    {
        $this->load->view('interview/interviewform');
    }

    public function insert()
    {
        $this->load->model('interviewmodel');
        $this->interviewmodel->insert();
        redirect('interviewcontroller');
    }

    public function viewdata()
    {
        $this->load->model('interviewmodel');
        $file['data']=$this->interviewmodel->viewdata();

        $this->load->view('interview/viewdata',$file);
    }
    
    public function edit($id)
    {
        $this->load->model('interviewmodel');
        $file['edit']=$this->interviewmodel->edit($id);

        $this->load->view('interview/updatedata',$file);
    }

    public function update($id)
    {
        $this->load->model('interviewmodel');
        $this->interviewmodel->update($id);
        redirect('interviewcontroller');
    }

    public function delete($id)
    {
        $this->db->where('id',$id);
        $this->db->delete('interview');
        redirect('interview/viewdata');
    }
}
?>