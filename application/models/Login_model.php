<?php

class Login_model extends CI_Model
{

    private $table = 'admins';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function login($where)
    {
        $query = $this->db->get_where($this->table, $where);
        return $query->row();
    }

    public function update($student_id, $data)
    {
        return $this->db->where('student_id', $student_id)->update($this->table, $data);
    }
}
