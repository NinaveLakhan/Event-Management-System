<?php
class subcategoryType_controller extends CI_Controller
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
        $this->load->model('subcattype_model');
        $file['data']=$this->subcattype_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('subcategory-type/showsubcategorytype',$file);
    }

    public function status($id)
    {
        $this->load->model('subcattype_model');
        $this->subcattype_model->status($id);
        redirect('subcategoryType_controller');
    }

    public function addsubcattype()
    {

        $file['data']=$this->db->get('category')->result();
        $file['data1']=$this->db->get('subcategory')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('subcategory-type/addsubcattype',$file);
    }

    public function insert()
    {
        $this->load->model('subcattype_model');
        $this->subcattype_model->insertone();
        redirect('subcategoryType_controller');
    }

    public function delete($id)
    {
        $this->db->where('subcattype_id',$id);
        $this->db->delete('subcat_type');
        redirect('subcategoryType_controller');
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

    public function edit($id)
    {
        $file['cat']=$this->db->get('category')->result();
        $file['subcat']=$this->db->get('subcategory')->result();

        $this->load->model('subcattype_model');
        $file['edit']=$this->subcattype_model->edit($id);
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('subcategory-type/updatesubcattype',$file);
    }

    public function update($id)
    {       
        $this->load->model('subcattype_model');
        $this->subcattype_model->updatesubcattype($id);
        $this->index();
    }
}
?>