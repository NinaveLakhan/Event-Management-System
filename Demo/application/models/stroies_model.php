<?php
class stroies_model extends CI_Model
{
    public function getdata()
    {
       return $this->db->get('stories')->result();
    }

    public function status($id)
    {
        $this->db->where('stories_id',$id);
        $data=$this->db->get('stories')->row();

        if($data->stories_status=='block')
        {
            $up=array
            (
                'stories_status'=>'unblock'
            );
        }
        else
        {
                $up=array
                (
                    'stories_status'=>'block'
                );
        }

        $this->db->where('stories_id',$id);
        $this->db->update('stories',$up);
    }

    public function insertone()
    {
        $title=$this->input->post('Stories');
        $image=$_FILES['image']['name'];

        $config = array
        (
            'upload_path' => "./images/",
            'allowed_types' => "jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "2048000", // Can be set to particular file size , here it is 2 MB(2048 Kb)
            'max_height' => "1000000",
            'max_width' => "1000000",
            'encryption_key' => true
        );

        $this->load->library('upload',$config);
        if($this->upload->do_upload('image'))
        {
            $data=array
                (
                'upload_data'=>$this->upload->data()
                );
            $ins=array
            (
                'stories_title'=>$title,
                'stories_img'=>$image
            );

            $this->db->insert('stories',$ins);

        }

        else
        {
            $error = array('error' => $this->upload->display_errors());
            print_r( $error);
            die();
        }

    }

    public function edit($id)
    {
        $this->db->where('stories_id',$id);
        return $this->db->get('stories')->row();
    }

    public function update($id)
    {
        $title=$this->input->post('Stories');
        $image=$_FILES['image']['name'];

        $config = array
        (
            'upload_path' => "./images/",
            'allowed_types' => "jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "2048000", // Can be set to particular file size , here it is 2 MB(2048 Kb)
            'max_height' => "1000000",
            'max_width' => "1000000",
            'encryption_key' => true
        );

        $this->load->library('upload',$config);
        if($this->upload->do_upload('image'))
        {
            $data=array
                (
                'upload_data'=>$this->upload->data()
                );
            $ins=array
            (
                'stories_title'=>$title,
                'stories_img'=>$image
            );
            

            $this->db->where('stories_id',$id);
            $this->db->update('stories',$ins);

        }

        else
        {
            $error = array('error' => $this->upload->display_errors());
            print_r( $error);
            die();
        }
    }
}
?>