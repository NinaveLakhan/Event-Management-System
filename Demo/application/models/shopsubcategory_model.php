<?php
class shopsubcategory_model extends CI_MOdel
{
    public function getdata()
    {
       $this->db->from('shop_subcategory');
       $this->db->join('shop_category','shop_category.scat_id=shop_subcategory.scat_id'); 

       return $this->db->get()->result();
    }

    public function status($id)
    {
        $this->db->where('ssubcat_id',$id);
        $data=$this->db->get('shop_subcategory')->result();

        if($data->ssubcat_status=='block')
        {
            $up=array
            (
                'ssubcat_status'=>'unblock'
            );
        }
        else
        {
            $up=array
            (
                'ssubcat_status'=>'block'
            );
        }

        update('shop_subcategory',$up);
    }

    public function insertone()
    {
        $shop=$this->input->post('shopcat');
        $shopsub=$this->input->post('shopsub');

        $ins=array
        (
            'scat_id'=>$shop,
            'ssubcat_name'=>$shopsub
        );

        $this->db->insert('shop_subcategory',$ins);
        

    }

    public function edit($id)
    {
        $this->db->where('ssubcat_id',$id);
        return $this->db->get('shop_subcategory')->row();
    }

    public function updateshopsub($id)
    {
        $shop=$this->input->post('shopcat');
        $shopsub=$this->input->post('shopsub');

        $ins=array
        (
            'scat_id'=>$shop,
            'ssubcat_name'=>$shopsub
        );

        $this->db->where('ssubcat_id',$id);
        $this->db->update('shop_subcategory',$ins);
    }
    
}
?>