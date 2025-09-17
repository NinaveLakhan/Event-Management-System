<?php
class storecartcontroller extends CI_Controller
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
        $this->load->model('storecart_model');
        $file['data']=$this->storecart_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('store_cart/showstorecart',$file);
    }

    public function getpro($id)
    {
        $this->db->where('sc_id',$id);
        $data=$this->db->get('store_cart')->result();
        foreach($data as $row)
        {
            ?>
                <option value="<?php echo $row->sc_id?>"><?php echo $row->sc_name ?></option>
            <?php
        }
    }

    public function addstorecart()
    {
        $file['data']=$this->db->get('user')->result();
        $file['data1']=$this->db->get('product')->result();


        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('store_cart/addstorecart',$file);
    }
    
    public function insert()
    {
        $this->load->model('storecart_model');
        $this->storecart_model->insertone(); 
        redirect('storecartcontroller');
    }
}
?>