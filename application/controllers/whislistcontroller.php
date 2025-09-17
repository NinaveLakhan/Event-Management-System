<?php

    class whislistcontroller extends CI_Controller
    {
     
        
         public function atw($id)
         {
            if($this->session->userdata('userlogin')=="")
            {
                redirect('logincontroller');
            }
            else
            {
                $this->db->where('p_id',$id);
                $prd_data=$this->db->get('product')->row();
     //           echo $prd_data->pprice;
    
                $qty=$this->input->post('quantity');
    //           echo  " ".$qty;
    
    
                $ins=array(
                        "user_id"=> $this->session->userdata('userid'),
                        "p_id"=>$id,
                        
                        
                );
    
                $this->db->insert('wishlist',$ins);
                redirect('homecontroller/wishlist/');
            }
         }
         
        }
?>