<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users'; // ✅ table name EXACT as DB

    public function insert_user($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function check_email($email)
    {
        return $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row();
    }

    public function get_user_by_email($email)
    {
        return $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row_array(); // ✅ login ke liye array
    }


    public function get_profile_by_id($id)
{
    return $this->db
        ->select('
            id,
            full_name,
            email,
            mobile,
            gender,
            address,
            city,
            state,
            profile_image,
            father_name,
            father_occupation,
            father_mobile,
            mother_name,
            mother_occupation,
            mother_mobile,
            school_name,
            class,
            mode_of_study,
            membership
        ')
        ->where('id', $id)
        ->get($this->table)
        ->row_array();
}
}
