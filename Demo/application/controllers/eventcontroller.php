<?php 
class eventcontroller extends CI_Controller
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
        $this->load->model('event_model');
        $file['data']=$this->event_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Events/showevent',$file);
    }

    public function getsubcat($id)
    {
       $this->db->where('cat_id',$id);
       $data=$this->db->get('subcategory')->result();
       foreach($data as $row)
       {
        ?>
            <option value="<?php echo $row->subcat_id?>"><?php echo $row->subcat_name ?></option>
        <?php
       }
    }
 
    public function getsubcattype($id)
    {
       $this->db->where('subcat_id',$id);
       $data=$this->db->get('subcat_type')->result();
       foreach($data as $row)
       {
        ?>
            <option value="<?php echo $row->subcattype_id?>"><?php echo $row->subcattype_name ?></option>
        <?php
       }
    }

    public function addevent()
    {
        $file['data']=$this->db->get('category')->result();
        $file['data1']=$this->db->get('subcategory')->result();
        $file['data2']=$this->db->get('subcat_type')->result();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('Events/addevents',$file);
    }

    public function insert()
    {
        $this->load->model('event_model');
        $this->event_model->insertevent();
        $this->index();
    }

    public function delete($id)
    {
        $this->db->where('event_id',$id);
        $this->db->delete('events');
        redirect('eventcontroller');
    }

    public function edit($id)
    {
        $file['data']=$this->db->get('category')->result();
        $file['data1']=$this->db->get('subcategory')->result();
        $file['data2']=$this->db->get('subcat_type')->result();

        $this->load->model('event_model');
        $file['edit']=$this->event_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('events/updateevent',$file);
    }

    public function update($id)
    {
        $this->load->model('event_model');
        $this->event_model->updateevent($id);
        redirect('eventcontroller');
    }
}
?>