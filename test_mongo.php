<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php';

use MongoDB\Client;

try {
    $client = new Client("mongodb://localhost:27017");

    $db = $client->healthcare;
    $collection = $db->users;

    echo "✅ Connected to MongoDB successfully!";

} catch (Exception $e) {
    echo "❌ Connection failed: " . $e->getMessage();
}

?>
