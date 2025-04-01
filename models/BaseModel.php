<?php


require_once $_SERVER['DOCUMENT_ROOT'].'/config/database.php';

class BaseModel {

    public $id;
    public $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function get_id()
    {
        return $this->id;
    }

    // database functions 

    /**
     * @param String database table where reached the data
     * 
     * @return Array of objects extracted of the database
     */
    public static function get_all($db_table)
    {
        $db = Database::connect();
        $objects = $db->query("SELECT * FROM {$db_table} ORDER BY id DESC");
        $results = [];     
        while ($row = $objects->fetch_assoc()) {
            $results[] = $row;
        }
        return $results;
    }

    /**
     * @param String database table where reached the data
     * @param String|Integer id of the table row which we can get the data
     * 
     * @return Object with the data reached 
     */
    public static function retrieve($db_table, $object_id)
    {
        $db = Database::connect();
        $object = $db->query("SELECT * FROM {$db_table} WHERE id = {$object_id}");
        return $object->fetch_object();
    }

    /**
     * @param String database table where reached the data
     * @param String|Integer id of the table row which we wish delete the data
     * 
     * @return Boolean with the operation result: true or false
     */
    public static function delete($db_table, $object_id)
    {
        $db = Database::connect();
        $is_delete = $db->query("DELETE FROM {$db_table} WHERE id = {$id}");
        return $is_delete;
    }
}