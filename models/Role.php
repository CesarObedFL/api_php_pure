<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';

class Role extends BaseModel {
    public $role;
    public $permits;
    public $user_id;

    public function __construct($role = null, $permits = null, $user_id = null)
    {

    }

}