<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/helpers/Helpers.php';

class Publishing extends BaseModel {
    public $id;
    public $user_id;
    public $title;
    public $description;
    public $creation_date;

    public function __construct($user_id = null, $title = null, $description = null)
    {
        parent::__construct();
        $this->id = Helpers::create_UUID();
        $this->user_id = (isset($user_id)) ? $this->db->real_escape_string($user_id) : null;
        $this->title = (isset($title)) ? $this->db->real_escape_string($title) : 'whitout title';
        $this->description = (isset($description)) ? $this->db->real_escape_string($description) : 'whitout description';
        $this->creation_date = date("d/m/Y");
    }

    // getters and setters
    public function set_title($title)
    {
        $this->title = $title;
    }

    public function get_title()
    {
        return $this->title;
    }

    public function set_description($description)
    {
        $this->description = $description;
    }

    public function get_description()
    {
        return $this->description;
    }

    public function get_creation_date()
    {
        return $this->creation_date;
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