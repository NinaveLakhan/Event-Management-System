<?php
class review_moodel extends CI_Model
{
    public function getdata()
    {
       $this->db->from('event_reviewes');
       $this->db->join('events','events.event_id=event_reviewes.event_id'); 

       return $this->db->get()->result();
    }

    public function insertewview()
    {
        $custname=$this->input->post('txtcust');
        $custrating=$this->input->post('txtrating');
        $custdesc=$this->input->post('txtdesc');

        $ins=array
        (
            'cust_name'=>$custname,
            'cust_rating'=>$custrating,
            'cust_description'=> $custdesc
        );

        $this->db->insert('event_reviewes',$ins);
    }

    public function edit($id)
    {
        $this->db->where('er_id',$id);
        return $this->db->get('event_reviewes')->row();
    }

    public function updatereviews($id)
    {
        $event=$this->input->post('event');
        $custname=$this->input->post('txtcust');
        $custrating=$this->input->post('txtrating');
        $custdesc=$this->input->post('txtdesc');

        $ins=array
        (
            'event_id'=>$event,
            'cust_name'=>$custname,
            'cust_rating'=>$custrating,
            'cust_description'=> $custdesc
        );

        $this->db->where('er_id',$id);
        $this->db->update('event_reviewes',$ins);
    }
}
?>