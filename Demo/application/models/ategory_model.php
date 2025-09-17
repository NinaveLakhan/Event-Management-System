<?php 
class ategory_model extends CI_Model
{
    public function getdata()
    {
       return $this->db->get('category')->result();
    }

    public function status($id)
    {
        $this->db->where('cat_id',$id);
        $data=$this->db->get('category')->row(); 
        
        if($data->cat_status=='block')
        {
            $ab=array
            (
                'cat_status'=>'unblock'
            );
        }
        else
        { 
            $ab=array
            (
                'cat_status'=>'block'
            );
        }

        $this->db->where('cat_id',$id);
        $this->db->update('category',$ab);
    }
    public function insertstud()
    {
            $name=$this->input->post('txtname');

            $ins=array
                (
                    "cat_name"=>$name
                );

            $this->db->insert('category',$ins);
            echo "1 row inserted";
    }
    public function editcat($cid)
    {
        $this->db->where('cat_id',$cid);
        return $this->db->get('category')->row();
    } 
    public function updatecat($cid)
    {
        $name=$this->input->post('txtname');

        $up=array
        (
            "cat_name"=>$name
        );
        $this->db->where('cat_id',$cid);
        $this->db->update('category',$up);
    }
    
    public function delete($id)
    {
        $this->db->where('cat_id',$id);
        $this->db->delete('category');
    }
}
?>

