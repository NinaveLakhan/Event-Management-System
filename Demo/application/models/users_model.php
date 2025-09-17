<?php
class users_model extends CI_Model
{
    public function getdata()
    {
       return $this->db->get('user')->result();
    }

    public function status($id)
    {
        $this->db->where('user_id',$id);
        $data=$this->db->get('user')->row();

        if($data->u_status=='block')
        {
            $up=array
            (
                'u_status'=>'unblock'
            );
        }
        else
        {
            $up=array
            (
                'u_status'=>'block'
            );
        }

        $this->db->where('user_id',$id);
        $this->db->update('user',$up);
    }

    public function insertone()
    {
        $uname=$this->input->post('u_name');
        $uemail=$this->input->post('u_email');
        $umob=$this->input->post('u_mobile');
        $upass=$this->input->post('u_password');
        $uadd=$this->input->post('u_address');
        $upin=$this->input->post('u_pincode');
    
        $ins=array
        (
            'u_name'=>$uname,
            'u_email'=>$uemail,
            'u_mobile'=>$umob,
            'u_password'=>$upass,
            'u_address'=>$uadd,
            'u_pincode'=>$upin
        );

        $this->db->insert('user',$ins);
    }

    public function edit($id)
    {
        $this->db->where('user_id',$id);
        return $this->db->get('user')->row();
    }

    public function update($id)
    {
        $uname=$this->input->post('u_name');
        $uemail=$this->input->post('u_email');
        $umob=$this->input->post('u_mobile');
        $upass=$this->input->post('u_password');
        $uadd=$this->input->post('u_address');
        $upin=$this->input->post('u_pincode');
    
        $ins=array
        (
            'u_name'=>$uname,
            'u_email'=>$uemail,
            'u_mobile'=>$umob,
            'u_password'=>$upass,
            'u_address'=>$uadd,
            'u_pincode'=>$upin
        );

        $this->db->where('user_id',$id);
        $this->db->update('user',$ins);
    }

}
?>