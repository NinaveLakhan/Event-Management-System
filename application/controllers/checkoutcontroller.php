<?php 

class checkoutcontroller extends CI_Controller
{
    
    public function order()
    {
        $cust_name=$this->input->post('name');
        $cust_email=$this->input->post('email');
        $cust_password=$this->input->post('password');
        $cust_mobile=$this->input->post('number');
        $cust_address=$this->input->post('add');
        $cust_pincode=$this->input->post('pin');
        $order_type=$this->input->post('ordertype');
        $payment_type=$this->input->post('payment');



        $this->db->where('user_id',$this->session->userdata('userid'));
        $cart=$this->db->get('addtocart')->result();

        $orderno=rand(10,10000);
        foreach($cart as $store)
        {
            $ins=array
            (
            "user_id"=>$store->user_id, 
            "p_id"=>$store->p_id,
            "qty"=>$store->qty,
            "totalamt"=>$store->totalamt,
            "order_no"=>$orderno
            );
            $this->db->insert('store_cart',$ins);

        }
        
        //$this->db->where('user_id',$this->session->userdata('userid'));
        //$this->db->delete('addtocart');




        $ins2=array
        (

            "cust_name"=>$cust_name,
            "cust_email"=>$cust_email,
            "cust_mobile"=>$cust_mobile,
            "cust_address"=>$cust_address,
            "cust_pincode"=>$cust_pincode,
            "order_no"=>$orderno,
            "payment_type"=>$payment_type,
            "order_staus"=>"pending"
        );

        $this->db->insert('order',$ins2);
        redirect('checkoutcontroller/orderplace');
    }
     
    public function getstatus($id)
    {
        $this->db->where('order_no',$id);
        $ordno=$this->db->get('order')->row();
        echo $ordno->order_staus;
    }

    public function orderplace()
    {
        $this->db->where('user_id',$this->session->userdata('user_id'));
        $file['storedata']=$this->db->get('store_cart')->result();
        $this->load->view('template/header');
        $this->load->view('event/orderplace',$file);
        $this->load->view('template/footer');
    }

    public function getstoredata()  
    {
        $this->db->where('user_id',$this->session->userdata('user_id'));
        $file['storedata']=$this->db->get('store_cart')->result();

        $this->load->view('template/header');
        $this->load->view('cart/orderplace',$file);
        $this->load->view('template/footer');
    }

    
    
}

?>