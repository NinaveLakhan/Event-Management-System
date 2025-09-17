<?php
class product_model extends CI_Model
{
    public function getdata()
    {
       $this->db->from('product');
       $this->db->join('shop_category','shop_category.scat_id=product.scat_id');
       $this->db->join('shop_subcategory','shop_subcategory.ssubcat_id=product.ssubcat_id'); 
        
       return $this->db->get()->result();
    }

    public function insertone()
    {
        $shopsub=$this->input->post('shopsub');
        $shopsubcat=$this->input->post('shopsubcat');
        $pname=$this->input->post('pname');
        $pprice=$this->input->post('pprice');
        $pdesc=$this->input->post('pdesc');
       
        $image1=$_FILES['pimg1']['name'];
        $image2=$_FILES['pimg2']['name'];
        $image3=$_FILES['pimg3']['name'];
       
        $color=$this->input->post('color');
        $size=$this->input->post('size');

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
        if($this->upload->do_upload('pimg1') && $this->upload->do_upload('pimg2') && $this->upload->do_upload('pimg3'))
        {            
                $data = array('upload_data' => $this->upload->data());
                $ins=array
                (
                        'scat_id'=>$shopsub,
                        'ssubcat_id'=>$shopsubcat,
                        'pname'=>$pname,
                        'pprice'=>$pprice,
                        'pdescription'=>$pdesc,
                        'pimg1'=>$image1,
                        'pimg2'=>$image2,
                        'pimg3'=>$image3,
                        'color'=>$color,
                        'size'=>$size
                );

                $this->db->insert('product',$ins);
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
        $this->db->where('p_id',$id);
        return $this->db->get('product')->row();
    }

    public function update($id)
    {
        $shopsub=$this->input->post('shopsub');
        $shopsubcat=$this->input->post('shopsubcat');
        $pname=$this->input->post('pname');
        $pprice=$this->input->post('pprice');
        $pdesc=$this->input->post('pdesc');
       
        $image1=$_FILES['pimg1']['name'];
        $image2=$_FILES['pimg2']['name'];
        $image3=$_FILES['pimg3']['name'];

        $color=$this->input->post('color');
        $size=$this->input->post('size');
        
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
        if($this->upload->do_upload('pimg1') && $this->upload->do_upload('pimg2') && $this->upload->do_upload('pimg3'))
        {            
                $data = array('upload_data' => $this->upload->data());
                $up=array
                (
                    'scat_id'=>$shopsub,
                    'ssubcat_id'=>$shopsubcat,
                    'pname'=>$pname,
                    'pprice'=>$pprice,
                    'pdescription'=>$pdesc,
                    'pimg1'=>$image1,
                    'pimg2'=>$image2,
                    'pimg3'=>$image3,
                    'color'=>$color,
                    'size'=>$size
                );

                $this->db->where('p_id',$id);
                $this->db->update('product',$up);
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