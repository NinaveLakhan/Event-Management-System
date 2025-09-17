<?php
class addtocart_model extends CI_Model
{
    public function getdata()
    {

        $this->db->from('addtocart');
        $this->db->join('user','user.user_id=addtocart.user_id');
        $this->db->join('product','product.p_id=addtocart.p_id');


        return $this->db->get()->result();
    }

    public function edit($id)
    {
        $this->db->where('atc_id',$id);
        return $this->db->get('addtocart')->row();
    }

    public function update($id)
    {
        $user=$this->input->post('user');
        $pro=$this->input->post('product');
        $qty=$this->input->post('qty');
        $total=$this->input->post('total');

        $up=array
        (
            'user_id'=>$user,
            'p_id'=>$pro,
            'qty'=>$qty,
            'totalamt'=>$total
        );

        $this->db->where('atc_id',$id);
        $this->db->update('addtocart',$up);

    }
}
?>