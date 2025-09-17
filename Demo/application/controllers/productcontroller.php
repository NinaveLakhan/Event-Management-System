<?php 
class productcontroller extends CI_Controller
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
        $this->load->model('product_model');
        $file['data']=$this->product_model->getdata();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('product/showproduct',$file);
    }

    public function getshopcat($id)
    {
        $this->db->where('scat_id',$id);
        $data=$this->db->get('shop_subcategory')->result();
        foreach($data as $row)
        {
            ?>
            <option value="<?php echo $row->ssubcat_id?>"><?php echo $row->ssubcat_name ?></option>
            <?php
        }

    }

    public function addpro()
    {
        $file['data1']=$this->db->get('shop_category')->result();
        $file['data2']=$this->db->get('shop_subcategory')->result();

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('product/addproduct',$file);
    }

    public function edit($id)
    {
        $this->load->model('product_model');
        $file['edit']=$this->product_model->edit($id);

        $file['data1']=$this->db->get('shop_category')->result();
        $file['data2']=$this->db->get('shop_subcategory')->result();
        
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('product/updateproduct',$file);
    }

    public function insert()    
    {
        $this->load->model('product_model');
        $this->product_model->insertone();
        redirect('productcontroller');   
    }

    public function update($id)
    {
        $this->load->model('product_model');
        $this->product_model->update($id);
        redirect('productcontroller');
    }

    public function delete($id)
    {
        $this->db->where('p_id',$id);
        $this->db->delete('product');
        redirect('productcontroller');
    }
}
?>