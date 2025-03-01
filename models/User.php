<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';

class User extends BaseModel {
    public $fullname;
    public $email;
    public $password;
    public $role;

    public function __construct($fullname = null, $email = null, $password = null, $role = null)
    {
        $this->fullname = (isset($fullname)) ? $fullname : 'note 1';
        $this->email = (isset($email)) ? $email : 'example@test.com';
        $this->password = (isset($password)) ? $password : '12345';
        $this->role = (isset($role)) ? $role : 'user';

        parent::__construct();
    }

}