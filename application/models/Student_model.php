<?php

class Student_model extends CI_Model
{

    private $table = 'students';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_student_id()
    {
        $this->db->select('student_id');
        $this->db->from($this->table);
        $this->db->where('student_id LIKE', 'Icp-0000-%');
        $this->db->order_by('student_id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->student_id;
        }
        return null;
    }

    public function generate_student_id()
    {
        $last_id = $this->get_last_student_id();

        if ($last_id) {
            $parts = explode('-', $last_id);
            $last_number = intval($parts[2]);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }

        return 'Icp-0000-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
    }

    public function rows()
    {
        $where = array(
            'is_deleted' => 0
        );
        $query = $this->db->get_where($this->table, $where);
        return $query->result();
    }

    public function row($student_id)
    {
        $where = array(
            'is_deleted' => 0,
            'student_id' => $student_id
        );
        $query = $this->db->get_where($this->table, $where);
        return $query->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($student_id, $data)
    {
        return $this->db->where('student_id', $student_id)->update($this->table, $data);
    }
}
