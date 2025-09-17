<?php
class services_model extends CI_Model
{
    public function getdata()
    {
       return $this->db->get('services')->result();
    }
    
    public function status($id)
    {
        $this->db->where('service_id',$id);
        $data=$this->db->get('services')->row();

        if($data->service_status=='block')
        {
            $up=array
            (
                'service_status'=>'unblock'
            );
        }
        else
        {
            $up=array
            (
                'service_status'=>'block'
            );
        }

        $this->db->where('service_id',$id);
        $this->db->update('services',$up);
    }

    public function edit($id)
    {
        $this->db->where('service_id',$id);
        return $this->db->get('services')->row();
    }

    public function insertone()
    {
        $title=$this->input->post('service');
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
                'service_title'=>$title,
                'service_img'=>$image
            );

            $this->db->insert('services',$ins);

        }

        else
        {
            $error = array('error' => $this->upload->display_errors());
            print_r( $error);
            die();
        }
    }


    public function update($id)
    {
        $title=$this->input->post('service');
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
                'service_title'=>$title,
                'service_img'=>$image
            );
            

            $this->db->where('service_id',$id);
            $this->db->update('services',$ins);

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