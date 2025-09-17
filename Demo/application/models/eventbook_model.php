<?php
class eventbook_model extends CI_Model
{
    public function getdata()
    {
        $this->db->from('eventbooknow');
        $this->db->join('events','events.event_id=eventbooknow.event_id');

        return $this->db->get()->result();
    }
    public function edit($id)
    {
        $this->db->where('ebn_id',$id);
        return $this->db->get('eventbooknow')->row();
    }

        public function updatebook($id)
        {
            $eid=$this->input->post('ename');
            $cname=$this->input->post('name');
            $cemail=$this->input->post('email');
            $cmob=$this->input->post('mob');
            $cadd=$this->input->post('add');
            $czip=$this->input->post('zip');
    
    
            $up=array
            (
                'event_id'=>$eid,
                'cust_name'=>$cname,
                'cust_email'=>$cemail,
                'cust_mobile'=>$cmob,
                'cust_address'=>$cadd,
                'cust_zipcode'=>$czip
    
            );
            $this->db->where('ebn_id',$id);
            $this->db->update('eventbooknow',$up);
        }
    
}
?>