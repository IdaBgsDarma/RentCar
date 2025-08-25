<?php
class Package_model extends CI_Model {
  public function all(){ return $this->db->get('packages')->result(); }
  public function find($id){ return $this->db->get_where('packages',['id'=>$id])->row(); }
  public function create($d){ $this->db->insert('packages',$d); }
  public function update($id,$d){ $this->db->update('packages',$d,['id'=>$id]); }
  public function delete($id){ $this->db->delete('packages',['id'=>$id]); }
}
