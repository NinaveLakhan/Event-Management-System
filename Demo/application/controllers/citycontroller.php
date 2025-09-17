<?php 
class citycontroller extends CI_Controller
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
        $this->load->model('city_model');
        $file['data']=$this->city_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('city/showcity',$file);
    }

    public function addcity()
    {
        $file['country']=$this->db->get('country')->result();
        $file['state']=$this->db->get('state')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('city/addcity',$file);    
    }

    public function status($id)
    {
        $this->load->model('city_model');
        $this->city_model->update_status($id);
        redirect('citycontroller');
    }

    public function insert()
    {
        $this->load->model('city_model');
        $this->city_model->insertone();
        $this->index();
    }

    public function getcity($id)
    {
       $this->db->where('country_id',$id);
       $data=$this->db->get('state')->result();
       foreach($data as $row)
       {
        ?>
        <option value="<?php echo $row->state_id ?>"><?php echo $row->state_name ?></option>
        <?php
       }
    }

    public function edit($id)
    {
        $this->load->model('city_model');
        $file['edit']=$this->city_model->edit($id);

        $file['country']=$this->db->get('country')->result();
        $file['state']=$this->db->get('state')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('city/updatecity',$file);
    }

    public function update($id)
    {
        $this->load->model('city_model');
        $this->city_model->updatecity($id);
        $this->index();
    }

    public function delete($id)
    {
        $this->db->where('city_id',$id);
        $this->db->delete('city');
        $this->index();
    }
}
?>