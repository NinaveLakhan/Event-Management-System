<?php
class event_model extends CI_Model
{
    public function getdata()
    {
       $this->db->from('events');
       $this->db->join('category','category.cat_id=events.cat_id');
       $this->db->join('subcategory','subcategory.subcat_id=events.subcat_id');
       $this->db->join('subcat_type','subcat_type.subcattype_id=events.subcattype_id');
    
       return $this->db->get()->result();
    }

    public function insertevent()
    {
       $catname=$this->input->post('catname');
       $subcat=$this->input->post('subcatname');
       $subcategorytype=$this->input->post('txtsubcategorytype');
       $name=$this->input->post('name');
       $desc=$this->input->post('desc');
       $photo=$this->input->post('photo');
       $video=$this->input->post('video');

       $ins=array
       (
        'cat_id'=>$catname,
        'subcat_id'=>$subcat,
        'subcattype_id'=>$subcategorytype,
        'event_name'=>$name,
        'event_description'=>$desc,
        'event_photopackage'=>$photo,
        'event_video'=>$video
       );

       $this->db->insert('events',$ins);
    }

    public function edit($id)
    {
        $this->db->where('event_id',$id);
        return $this->db->get('events')->row();   
    }

    public function updateevent($id)
    {
        $cat=$this->input->post('catname');
        $subcat=$this->input->post('subcatname');
        $subcattype=$this->input->post('txtsubcategorytype');
        $ename=$this->input->post('name');
        $edescription=$this->input->post('desc');
        $ephoto=$this->input->post('photo');
        $evideo=$this->input->post('video');


        $up=array
        (
            'cat_id'=>$cat,
            'subcat_id'=>$subcat,
            'subcattype_id'=>$subcattype,
            'event_name'=>$ename,
            'event_description'=>$edescription,
            'event_photopackage'=>$ephoto,
            'event_video'=>$evideo

        );
        $this->db->where('event_id',$id);
        $this->db->update('events',$up);
    }
}
?>