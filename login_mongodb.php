<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php';
require 'config/database.php'; // your MongoDB connection file

$db = Database::connect();
$users = $db->users;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        die("<script>alert('All fields are required'); window.history.back();</script>");
    }

    // MongoDB login
    $user = $users->findOne(["name" => $username]); // or ["email"=>$username] if you want email login

    if (!$user) {
        die("<script>alert('User not found'); window.history.back();</script>");
    }

    if (!password_verify($password, $user['password'])) {
        die("<script>alert('Wrong password'); window.history.back();</script>");
    }

    // Login success
    $_SESSION['user'] = $user['name'];
    header("Location: signinpage.php"); // redirect after successful login
    exit();
}
?>