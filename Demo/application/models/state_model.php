<?php 
class state_model extends CI_Model
{
    public function getdata()
    {
        $this->db->from('state');
        $this->db->join('country','country.country_id=state.country_id');

        return $this->db->get()->result();
    }

    public function status($id)
    {
        $this->db->where('state_id',$id);
        $data=$this->db->get('state')->row();
        if($data->state_status=='block')
        {
            $up=array
            (
                "state_status"=>"unblock"
            );
        }
        else
        {
            $up=array
            (
                "state_status"=>"block"
            );
        }

        $this->db->where('state_id',$id);
        $this->db->update('state',$up);
    }

    public function insertone()
    {
        $country=$this->input->post('country');
        $state=$this->input->post('statename');

        $ins=array
        (
            'country_id'=>$country,
            'state_name'=>$state
        );

        $this->db->insert('state',$ins);
        
    }

    public function edit($id)
    {
        $this->db->where('state_id',$id);
        return $this->db->get('state')->row();
    }

    public function updatestate($id)
    {
        $country=$this->input->post('country');
        $state=$this->input->post('statename');

        $up=array
        (
            'country_id'=>$country,
            'state_name'=>$state
        );

        $this->db->where('state_id',$id);
        $this->db->update('state',$up);

    }
}
?>