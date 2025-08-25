<?php
class Car_model extends CI_Model {
  public function all() {
    $this->db->select('cars.*, car_types.name as type_name');
    $this->db->join('car_types','car_types.id=cars.type_id');
    return $this->db->get('cars')->result();
  }
  public function latest($limit=6) {
    $this->db->order_by('id','DESC')->limit($limit);
    return $this->db->get('cars')->result();
  }
  public function find($id) {
    return $this->db->get_where('cars', ['id'=>$id])->row();
  }
  public function create($data) {
    $this->db->insert('cars',$data);
    return $this->db->insert_id();
  }
  public function update($id,$data) {
    return $this->db->update('cars',$data,['id'=>$id]);
  }
  public function delete($id) {
    return $this->db->delete('cars',['id'=>$id]);
  }
  public function types() {
    return $this->db->get('car_types')->result();
  }
}
