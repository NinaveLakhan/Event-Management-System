<?php
class orderscontroller extends CI_Controller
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
        $this->load->model('orders_model');
        $file['data']=$this->orders_model->getdata();
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('orders/showorders',$file);
    }

    public function addorder()
    {
        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('orders/addorder');
    }

    public function insert()
    {
        $this->load->model('orders_model');
        $this->orders_model->insertone();
        $this->index();
    }

    public function edit($id)
    {
        $this->load->model('orders_model');
        $file['edit']=$this->orders_model->edit($id);

        $this->load->view('template/header');
        $this->load->view('template/sitebar');
        $this->load->view('orders/updateorder',$file);

    }

    public function update($id)
    {
        $this->load->model('orders_model');
        $this->orders_model->update($id);
        $this->index();
    }

    public function delete($id)
    {
        $this->db->where('o_id',$id);
        $this->db->delete('order');
        redirect('orderscontroller');
    }

    public function order_staus($id)
    {
        $this->db->where('o_id',$id);
        $order=$this->db->get('order')->row();
        if($order->order_staus=="pending")
        {
            $up=array(
                    "order_staus"=>"confirmed"
            );
        }
        else if($order->order_staus=="confirmed")
        {
            $up=array(
                "order_staus"=>"dispatched"
            );
        }
        else if($order->order_staus=="dispatched")
        {
            $up=array(
                "order_staus"=>"delivered"
            );
        }
        else
        {
            $up=array(
                "order_staus"=>"delivered"
            );
        }

        $this->db->where('o_id',$id);
        $this->db->update('order',$up);
        
        redirect('orderscontroller');
    }
}
?>