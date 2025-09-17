<?php
class whislist_model extends CI_Model
{
    public function getdata()
    {
       $this->db->from('wishlist');
       $this->db->join('user','user.user_id=wishlist.user_id');
       $this->db->join('product','product.p_id=wishlist.p_id'); 
       
        
       return $this->db->get()->result();
    }

    public function edit($id)
    {
        $this->db->where('wi_id',$id);
        return $this->db->get('wishlist')->row();
    }

    public function update($id)
    {
        $user=$this->input->post('user');
        $pro=$this->input->post('pro');

        $up=array
        (
            'user_id'=>$user,
            'p_id'=>$pro
        );

        $this->db->where('wi_id',$id);
        $this->db->update('wishlist',$up);
    }
}
?>