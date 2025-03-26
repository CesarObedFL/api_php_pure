<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';

class Role extends BaseModel {
    public $role;
    public $permits;
    public $user_id;

    public function __construct($role = null, $permits = null, $user_id = null)
    {
        parent::__construct();

        $this->role = (isset($role)) ? $this->db->real_escape_string($role) : 'user';
        $this->permits = (isset($permits)) ? $this->db->real_escape_string($permits) : 'basics';
        $this->user_id = (isset($user_id)) ? $this->db->real_escape_string($user_id) : null;
        
    }

}