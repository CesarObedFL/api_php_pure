<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/helpers/Helpers.php';

class Role extends BaseModel {
    public $id;
    public $role;
    public $permits;
    public $user_id;

    public function __construct($role = null, $permits = null, $user_id = null)
    {
        parent::__construct();
        $this->id = Helpers::create_UUID();
        $this->role = (isset($role)) ? $this->db->real_escape_string($role) : 'user';
        $this->permits = (isset($permits)) ? $this->db->real_escape_string($permits) : 'basics';
        $this->user_id = (isset($user_id)) ? $this->db->real_escape_string($user_id) : null;
        
    }

    // getters and setters
    public function set_role($role)
    {
        $this->role = $role;
    }

    public function get_role()
    {
        return $this->role;
    }

    public function set_permits($permits)
    {
        $this->permits = $permits;
    }

    public function get_permits()
    {
        return $this->permits;
    }

    public function set_user_id($user_id)
    {
        $this->user_id = $user_id;
    }

    public function get_user_id()
    {
        return $this->user_id;
    }
    

}