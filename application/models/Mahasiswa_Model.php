<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('mahasiswa')->result();
    }
    public function insert($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

}
