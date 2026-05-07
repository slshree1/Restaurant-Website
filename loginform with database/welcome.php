<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{
             font: 14px sans-serif; text-align: center; 
             background: url(background2.jpg);
             background-position: center;
             background-repeat: no-repeat;
             background-size: cover;
             background-size: 100% 100%;
             height: 647px;
             color: white;
        }
    </style>
</head>
<body>
    <h1 class="my-5">Hi, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Welcome to our restaurant.</h1>
    <p>
        <a href="/php programs/Seminar Project/page after login/index.html" class="btn btn-danger ml-3">Go to Home</a>
    </p>
</body>
</html>