<?php 
//Author: Zion James 
//Assignment: 5.4 Performance Assessment 
//Details: This php file stores someone's name in a cookie and 
//theirbirthdate in a session 
session_start(); 
// Save submitted information 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    setcookie("name", $_POST["name"], time() + 86400); 
    $_SESSION["birthdate"] = $_POST["birthdate"]; 
    header("Location: data_entry.php"); 
    exit; 
} 
//Collecting stored info 
$personName = $_COOKIE["name"] ?? ""; 
$personbd = $_SESSION["birthdate"] ?? ""; 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Zion James Wk 5 Performance Assessment</title> 
</head> 
<body> 
<h2>Store your name in a cookie and birthdate in the Session</h2> 
<!--Name and birthdate form --> 
<form method="post"> 
    <p> 
        <b>Name:</b> 
        <input type="text" name="name" 
            value="<?= htmlspecialchars($personName) ?>"> 
    </p> 
    <p> 
        <b>Date of Birth:</b> 
        <input type="text" name="birthdate" 
            value="<?= htmlspecialchars($personbd) ?>"> 
    </p> 
    <input type="submit" value="Submit"> 
</form> 
<br><br> 
<!-- Navigating to their page with data-->
<a href="data_display.php">Show Data Display Page</a> 
</body> 
</html> 