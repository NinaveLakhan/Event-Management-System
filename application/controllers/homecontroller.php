<?php
class homecontroller extends CI_Controller
{
    public function index()
    {

        // $this->load->view('Login');
        $this->load->view('template/header');
        $this->load->view('template/content');
        $this->load->view('template/footer');
    }



    public function shoplist($id)
    {
       
        $this->db->where('ssubcat_id',$id);
        $file['prd']=$this->db->get('product')->result();

        $this->load->view('template/header');
        $this->load->view('shop/shoplist',$file);
        $this->load->view('template/footer');

    }


    public function shopdetail($id)
    {

        $this->db->where('p_id',$id);
        $file['detail']=$this->db->get('product')->row();

        $subcatid=$file['detail']->ssubcat_id;

        $this->db->where('ssubcat_id',$subcatid);
        $this->db->where('p_id !=',$id);
        $file['related']=$this->db->get('product')->result();

        $this->load->view('template/header');
        $this->load->view('shop/shopdetails',$file);
        $this->load->view('template/footer');
    }

    public function eventlist($id)
    {
        $this->db->where('subcattype_id',$id);
        $file['event']=$this->db->get('events')->result();

        $this->load->view('template/header');
        $this->load->view('event/eventlist',$file);
        $this->load->view('template/footer');

    }


    public function searchlist()
    {
        $search=$this->input->post('s');
        $this->db->like('subcat_name',$search);
        $subcat=$this->db->get('subcategory')->row();
        
        $this->db->where('subcat_id',$subcat->subcat_id);
        $file['event']=$this->db->get('events')->result();

        $this->load->view('template/header');
        $this->load->view('event/eventlist',$file);
        $this->load->view('template/footer');
    
    
    }

    
    public function eventlistEinvites($name)
    {
        $this->db->like('stories_title',urldecode($name));
        $file['einvite']=$this->db->get('stories')->result();
        
        $this->load->view('template/header');
        $this->load->view('Einvites/einvite',$file);
        $this->load->view('template/footer');
    }

    public function atc($id)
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
                    "qty"=>$qty,
                    "totalamt"=>$prd_data->pprice*$qty
            );

            $this->db->insert('addtocart',$ins);
            redirect('homecontroller/cart');
        }
     
    }

    public function cart()
    {
        $this->db->where('user_id',$this->session->userdata('userid'));
        $file['cart']=$this->db->get('addtocart')->result();

        $this->load->view('template/header');
        $this->load->view('cart/cart',$file);
        $this->load->view('template/footer');
    }

     public function wishlist()
     {
         $this->db->where('user_id',$this->session->userdata('userid'));
         $file['wishlist']=$this->db->get('wishlist')->result();

         $this->load->view('template/header');
         $this->load->view('whislist/whislist',$file);
         $this->load->view('template/footer');
     }

    public function delete($id)
    {
        $this->db->where('atc_id',$id);
        $this->db->delete('addtocart');
        redirect('homecontroller/cart');
    }
    public function deletew($id)
    {
        $this->db->where('wi_id',$id);
        $this->db->delete('wishlist');
        redirect('homecontroller/wishlist');
    }
    
    public function checkout()
    {
        $this->db->where('user_id',$this->session->userdata('userid'));
        $file['cart']=$this->db->get('addtocart')->result();
        
        $this->load->view('template/header');
        $this->load->view('cart/checkout',$file);
        $this->load->view('template/footer');
    }

    

    public function eventlistblog($name)
    {
        $this->db->like('service_title',urldecode($name));
        $file['blog']=$this->db->get('services')->result();
        $this->load->view('template/header');
        $this->load->view('Blog/bloglist',$file);
        $this->load->view('template/footer');
    }


    public function reg()
    {
        $this->load->view('template/header');
        $this->load->view('register');
        $this->load->view('template/footer');
    }

    public function addreview()
    {
        
        $name=$this->input->post('author');
        $rating=$this->input->post('rating');
        $description=$this->input->post('comment');

        $review=array
        (
            
            "name"=>$name,
            "rating"=>$rating,
            "description"=>$description

        );

        $this->db->insert('product_review',$review);
        // redirect('homecontroller/shopdetail');

    }


    public function cartupdate($qty,$tmt,$aid)
    {

        $this->db->where('user_id',$this->session->userdata('userid'));
        $cart=$this->db->get('addtocart')->result();
        
        $total=0;
        foreach($cart as $row)
        {
            $total=$total+$row->totalamt;
        }
        echo $total;



        $up=array(
                "qty"=>$qty,
                "totalamt"=>$tmt
        );
        $this->db->where('atc_id',$aid);
        $this->db->update('addtocart',$up);
        



    }
    
}
?>