<?php
class country_model extends CI_Model
{
    public function getdata()
    {
        return $this->db->get('country')->result();
    }

    public function status($id)
    {
        $this->db->where('country_id',$id);
        $data=$this->db->get('country')->row();
        if($data->country_status=="block")
        {
            $up=array
            (
                    "country_status"=>"unblock"
            );
        }
        else
        {
            $up=array
            (
                "country_status"=>"block"
            );
        }
        $this->db->where('country_id',$id);
        $this->db->update('country',$up);

    }

    public function insertone()
    {
        $country=$this->input->post('countryname');
    
        $ins=array
        (
            'country_name'=>$country
        );

        $this->db->insert('country',$ins);
    }

    public function edit($id)
    {
        $this->db->where('country_id',$id);
        return $this->db->get('country')->row();
    }

    public function update($id)
    
    {
        $country=$this->input->post('txtname');

        $con=array
        (
            'country_name'=>$country
        );

        $this->db->where('country_id',$id);
        $this->db->update('country',$con);
    }
}
?>