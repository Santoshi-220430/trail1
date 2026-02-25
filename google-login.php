<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'google-config.php';

$client->setPrompt('select_account'); 

$authUrl = $client->createAuthUrl();
header('Location: ' . $authUrl);
exit();
?>