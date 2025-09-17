<?php
class storecart_model extends CI_Model
{
    public function getdata()
    {
       $this->db->from('store_cart');
       $this->db->join('user','user.user_id=store_cart.user_id');
       $this->db->join('product','product.p_id=store_cart.p_id'); 


       return $this->db->get()->result();
    }

    public function insertone()
    {
        $uid=$this->input->post('uid');
        $pid=$this->input->post('pid');
        $qty=$this->input->post('qty');
        $total=$this->input->post('total');

        $ins=array
        (
            'user_id'=>$uid,
            'p_id'=>$pid,
            'qty'=>$qty,
            'totalamt'=>$total
        );

        $this->db->insert('store_cart',$ins);

    }
}
?>