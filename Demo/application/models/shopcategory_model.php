<?php
class shopcategory_model extends CI_Model
{
    public function getdata()
    {
        return $this->db->get('shop_category')->result();
    }

    public function status($id)
    {
        $this->db->where('scat_id',$id);
        $data=$this->db->get('shop_category')->row();

        if($data->scat_status=='block')
        {
            $up=array
            (
                'scat_status'=>'unblock'
            );
        }
        else
        {
            {
                $up=array
                (
                    'scat_status'=>'block'
                );
            }
        }

        $this->db->where('scat_id',$id);
        $this->db->update('shop_category',$up);
    }

    public function insertshop()
    {
        $shopcat=$this->input->post('shopname');
    
        $ins=array
        (
            'scat_name'=>$shopcat
        );

        $this->db->insert('shop_category',$ins);
        redirect('shopcategorycontroller'); 

    }

    public function edit($id)
    {
        $this->db->where('scat_id',$id);
        return $this->db->get('shop_category')->row();
    }
}
?>