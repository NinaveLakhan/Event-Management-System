<?php
class orders_model extends CI_Model
{
    public function getdata()
    {
       return $this->db->get('order')->result();
    }

    public function insertone()
    {
        $cname=$this->input->post('cname');
        $cemail=$this->input->post('cemail');
        $cpass=$this->input->post('cpass');
        $cmob=$this->input->post('cmob');
        $cadd=$this->input->post('cadd');
        $cpin=$this->input->post('cpin');
        $corder=$this->input->post('corder');
        $ctype=$this->input->post('cordertype');
        $cpay=$this->input->post('cpaymenttype');
    
    
        $ins=array
        (
            'cust_name'=>$cname,
            'cust_email'=>$cemail,
            'cust_password'=>$cpass,
            'cust_mobile'=>$cmob,
            'cust_address'=>$cadd,
            'cust_pincode'=>$cpin,
            'order_no'=>$corder,
            'order_type'=>$ctype,
            'payment_type'=>$cpay
        );

        $this->db->insert('order',$ins);
    }

    public function edit($id)
    {
        $this->db->where('o_id',$id);
        return $this->db->get('order')->row();
    }

    public function update($id)
    {
        $cname=$this->input->post('cname');
        $cemail=$this->input->post('cemail');
        $cpass=$this->input->post('cpass');
        $cmob=$this->input->post('cmob');
        $cadd=$this->input->post('cadd');
        $cpin=$this->input->post('cpin');
        $corder=$this->input->post('corder');
        $ctype=$this->input->post('cordertype');
        $cpay=$this->input->post('cpaymenttype');
    
    
        $ins=array
        (
            'cust_name'=>$cname,
            'cust_email'=>$cemail,
            'cust_password'=>$cpass,
            'cust_mobile'=>$cmob,
            'cust_address'=>$cadd,
            'cust_pincode'=>$cpin,
            'order_no'=>$corder,
            'order_type'=>$ctype,
            'payment_type'=>$cpay
        );

        $this->db->where('o_id',$id);
        $this->db->update('order',$ins);
    }
}
?>