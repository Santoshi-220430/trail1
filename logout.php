<?php
session_start();
session_destroy();
header("Location: signin.html");
exit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Logout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>You have been logged out.</h2>
        <a href="signin.html">Click here to sign in again</a>
    </div>
</body>
</html> 
