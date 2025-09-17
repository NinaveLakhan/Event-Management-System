<?php
class subcattype_model extends CI_Model
{
    public function getdata()
    {
        $this->db->from('subcat_type');
        $this->db->join('category','category.cat_id=subcat_type.cat_id');
        $this->db->join('subcategory','subcategory.subcat_id=subcat_type.subcat_id');


        return $this->db->get()->result();
    }

    public function status($id)
    {
        $this->db->where('subcattype_id',$id);
        $data=$this->db->get('subcat_type')->row();
        if($data->subcattype_status=='block')
        {
                $up=array
                (
                    'subcattype_status'=>'unblock'
                );
        }

        else
        {
            $up=array
            (
                'subcattype_status'=>'block'
            );
        }
    
    $this->db->where('subcattype_id',$id);
    $this->db->update('subcat_type',$up);
    }

    public function insertone()
    {
       $cat=$this->input->post('catname');
       $subcat=$this->input->post('subcatname');
       $subcattype=$this->input->post('subcattypename');

       $ins=array
       (
             'cat_id'=>$cat,
             'subcat_id'=>$subcat,
             'subcattype_name'=>$subcattype
       );

       $this->db->insert('subcat_type',$ins);
    }

    public function edit($id)
    {
        $this->db->where('subcattype_id',$id);
        return $this->db->get('subcat_type')->row();   
    }

    public function updatesubcattype($cid)
    {
        $cat=$this->input->post('catname');
        $subcat=$this->input->post('subcat');
        $subcattype=$this->input->post('subcattype');


        $up=array
        (
            'cat_id'=>$cat,
            'subcat_id'=>$subcat,
            'subcattype_name'=>$subcattype

        );
        $this->db->where('subcattype_id',$cid);
        $this->db->update('subcat_type',$up);
    }
}
?>