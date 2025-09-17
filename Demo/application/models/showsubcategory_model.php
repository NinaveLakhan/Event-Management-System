<?php
class showsubcategory_model extends CI_Model
{

    public function getdata()
    {

        $this->db->from('subcategory');
        $this->db->join('category','category.cat_id=subcategory.cat_id');


        return $this->db->get()->result();
    }

    public function status($sid)
    {
        $this->db->where('subcat_id',$sid);
        $data=$this->db->get('subcategory')->row();
        if($data->subcat_status=="block")
        {
            $up=array
                    (
                        "subcat_status"=>"unblock"
                    );
        }
        else
        {
            $up=array
                    (
                        "subcat_status"=>"block"
                    );
                    
        }
        
        $this->db->where('subcat_id',$sid);
        $this->db->update('subcategory',$up);
    }

    public function insertone()
    {
        $cat=$this->input->post('catname');
        $subcat=$this->input->post('subcat');

        $up=array
        (
            'cat_id'=>$cat,
            'subcat_name'=>$subcat
        );

        $this->db->insert('subcategory',$up);
        echo'inserted';
    }
    public function edit($id)
    {
        $this->db->where('subcat_id',$id);
        return $this->db->get('subcategory')->row();   
    }
    public function updatesubcat($cid)
    {
        $cat=$this->input->post('catname');
        $subcat=$this->input->post('subcat');

        $up=array
        (
            'cat_id'=>$cat,
            'subcat_name'=>$subcat
        );
        $this->db->where('subcat_id',$cid);
        $this->db->update('subcategory',$up);
    }
    
    
    
}
?>