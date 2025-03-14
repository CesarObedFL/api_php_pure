<?php


require_once $_SERVER['DOCUMENT_ROOT'].'/config/database.php';

class BaseModel {

    public $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // database functions 
    public function get_all($table)
    {
        $query = $this->db->query("SELECT * FROM $table ORDER BY id DESC");
        return $query;
    }

    /**
     * 
     */
    public static function retrieve($db_table, $object_id)
    {
        $db = Database::connect();
        $object = $db->query("SELECT * FROM {$db_table} WHERE id = {$object_id}");
        return $object->fetch_object();
    }

    /**
     * 
     */
    public static function delete($db_table, $object_id)
    {
        $db = Database::connect();
        $is_delete = $db->query("DELETE FROM products WHERE id = {$id}");
        return $is_delete;
    }
}