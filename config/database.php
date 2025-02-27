<?php

class Database {

    private static $server = 'kreativeco_database_container';
    private static $username = 'kreativeco_db_user'; // using root for user permissions
    private static $password = 'secret';
    private static $database = 'kreativeco_db';

    public static function connect()
    {
        $connection = new mysqli(self::$server, self::$username, self::$password, self::$database);

        $connection->query("SET NAMES 'utf8'");

        return $connection;
    }

}