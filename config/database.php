<?php
require 'vendor/autoload.php'; // Composer autoload

class Database {
    private static $client;
    private static $db;

    public static function connect() {
        if (!self::$client) {
            // Replace 'mongodb://127.0.0.1:27017' with your connection string if needed
            self::$client = new MongoDB\Client("mongodb://127.0.0.1:27017");
            self::$db = self::$client->selectDatabase('healthcare_db'); // MongoDB database name
        }
        return self::$db;
    }
}
?>