<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notice_model extends CI_Model {
 public function get_active_notices()
    {
        return $this->db
            ->where('status', 'ACTIVE')
            ->order_by('notice_date', 'DESC')
            ->get('notices')
            ->result();
    }

    
    public function get_notes($class, $subject_id = null, $lecture_id = null)
    {
        $this->db->where('class', $class);
        $this->db->where('status', 'ACTIVE');

        if (!empty($subject_id)) {
            $this->db->where('subject_id', $subject_id);
        }

        if (!empty($lecture_id)) {
            $this->db->where('lecture_id', $lecture_id);
        }

        return $this->db
            ->order_by('created_at', 'DESC')
            ->get('notes')
            ->result();
    }
}