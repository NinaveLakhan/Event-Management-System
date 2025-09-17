<?php
class city_model extends CI_Model
{
    public function getdata()
    {
       $this->db->from('city');
       $this->db->join('country','country.country_id=city.country_id');
       $this->db->join('state','state.state_id=city.state_id'); 

       return $this->db->get()->result(); 
    }

    public function update_status($id)
    {
        $this->db->where('city_id',$id);
        $data=$this->db->get('city')->row();
        
        if($data->city_status=='block')
        {
            $up=array
            (
                'city_status'=>'unblock'
            );
        }
        else
            {
                $up=array
                (
                    'city_status'=>'block'
                );
            }

        $this->db->where('city_id',$id);
        $this->db->update('city',$up);
    }

    public function insertone()
    {
        $country=$this->input->post('country');
        $state=$this->input->post('state');
        $city=$this->input->post('city');

        $ins=array
        (
            'country_id'=>$country,
            'state_id'=>$state,
            'city_name'=>$city
        );

        $this->db->insert('city',$ins);
    }

    public function edit($id)
    {
        $this->db->where('city_id',$id);
        return $this->db->get('city')->row();
    }

    public function updatecity($id)
    {
        $country=$this->input->post('country');
        $state=$this->input->post('state');
        $city=$this->input->post('city');

        $up=array
        (
            'country_id'=>$country,
            'state_id'=>$state,
            'city_name'=>$city
        );

        $this->db->where('city_id',$id);
        $this->db->update('city',$up);

    }
}
?>