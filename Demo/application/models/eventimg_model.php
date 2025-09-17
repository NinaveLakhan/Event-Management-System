<?php 
class eventimg_model extends CI_Model
{
    public function getdata()
    {
        $this->db->from('eventimages');
        $this->db->join('events','events.event_id=eventimages.event_id');

        return $this->db->get()->result();
    } 

    public function update_status($id)
    {
        $this->db->where('eventimg_id',$id);
        $data=$this->db->get('eventimages')->row();
        if($data->event_status=='block')
        {
            $up=array
            (
                'event_status'=>'unblock'
            );
        }
        else
        {
            $up=array
            (
                'event_status'=>'block'
            );
        }

        $this->db->where('eventimg_id',$id);
        $this->db->update('eventimages',$up);
    }

    public function insertimg()
    {
        $image=$_FILES['image']['name'];

        $name=$this->input->post('event');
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
            $this->load->library('upload', $config);
            if($this->upload->do_upload('image'))
            {
                    $data = array('upload_data' => $this->upload->data());

        $ins=array
        (
            'event_id'=>$name,
            'event_img'=>$image
        );

                    $this->db->insert('eventimages',$ins);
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
        $this->db->where('eventimg_id',$id);
        return $this->db->get('eventimages')->row();   
    }
    
    public function updateeventimg($id)
    {
        $image=$_FILES['image']['name'];

        $name=$this->input->post('event');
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
            $this->load->library('upload', $config);
            if($this->upload->do_upload('image'))
            {
                    $data = array('upload_data' => $this->upload->data());

        $ins=array
        (
            'event_id'=>$name,
            'event_img'=>$image
        );

        $this->db->where('eventimg_id',$id);
        $this->db->update('eventimages',$ins);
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