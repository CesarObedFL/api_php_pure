<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/helpers/Helpers.php';

class Publishing extends BaseModel {
    public $id;
    public $user_id;
    public $title;
    public $description;
    public $creation_date;
    

}