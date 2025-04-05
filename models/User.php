<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/models/BaseModel.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/helpers/Helpers.php';

class User extends BaseModel {
    public $id;
    public $fullname;
    public $email;
    public $password;
    public $role_id;

    /**
     * @param String $fullname; the entire name of the user
     * @param String $email; the valid email of the user
     * @param String $password; the plain password of the user
     * @param Integer $role_id; the integer of the role from the roles table
     */
    public function __construct($fullname = null, $email = null, $password = null, $role_id = null)
    {
        parent::__construct();
        $this->id = Helpers::create_UUID();
        $this->fullname = (isset($fullname)) ? $this->db->real_escape_string($fullname) : 'note 1';
        $this->email = (isset($email)) ? $this->db->real_escape_string($email) : 'example@test.com';
        $this->password = (isset($password)) ? password_hash($this->db->real_escape_string($password), PASSWORD_DEFAULT) : '12345';
        $this->role_id = (isset($role_id)) ? $this->db->real_escape_string($role_id) : 1;
    }

    // getters and setters
    public function set_fullname($fullname)
    {
        $this->fullname = $fullname;
    }

    public function get_fullname()
    {
        return $this->fullname;
    }

    public function set_email($email)
    {
        $this->email = $email;
    }

    public function get_email()
    {
        return $this->email;
    }

    public function get_role_id()
    {
        return $this->role_id;
    }

    public function set_password($password)
    {
        $this->password = password_hash($this->db->real_escape_string($password), PASSWORD_DEFAULT);
    }

    public function get_password()
    {
        return $this->password;
    }

    /**
     * function to get and specific user from the database
     * 
     * @param Integer with the id of the user
     * 
     * @return Object with the user
     */
    public static function get_user_by_id($user_id)
    {
        $sql = "SELECT * FROM users WHERE id = {$user_id}";

        $user = $this->db->query($sql);

        return $user;
    }

    /**
     * function to check if an user is admin using his id
     * 
     * @param Integer with the id of the user
     * 
     * @return Boolean true or false
     */
    public static function is_admin($user_id)
    {
        $sql = "SELECT u.role_id, r.role AS role FROM users AS u 
                INNER JOIN roles AS r ON u.role_id = r.id 
                WHERE u.id = {$user_id}";

        $result = $this->db->query($sql);

        return $result['role'] === 'admin' ? true : false;
    }

    /**
     * function to save the values of the user into the database
     */
    public function save()
    {
        $sql = "INSERT INTO users(fullname, email, password, role) VALUES('{$this->fullname}', '{$this->email}', '{$this->password}', {$this->role});";

        $save = $this->db->query($sql);

        return $save;
    }

    /**
     * function to update the values of the user into the database, you need to set the new values before use this 
     * 
     * @param Array with the update data
     * 
     * @return Boolean with the result of the operation
     */
    public function update($new_data = [])
    {
        $this->set_fullname($new_data['fullname']);
        $this->set_email($new_data['email']);
        $this->set_password($new_data['password']);

        $is_updated = $this->db->query("UPDATE users SET fullname = '{$this->get_fullname()}', email = '{$this->get_email()}', password = {$this->get_password()}' WHERE id = {$this->get_id()}");
        if ( $is_updated ) {
            return true;
        }
        return false;
    }

}