 <?php 
// Author: Zion James 
// Assignment: 5.4 Performance Assessment
// Details: Showcases any stored cookie and session info
session_start(); 
//Gathering the cookie and session info
$personName = $_COOKIE["name"] ?? ""; 
$personbd = $_SESSION["birthdate"] ?? ""; 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Zion James Wk 5 Performance Assessment</title> 
</head> 
<body> 
<!--Showing  stored info --> 
<h2>The Name in the Cookie is: <?= htmlspecialchars($personName) ?></h2> 
<h2>The Birthdate in the Session is: <?= htmlspecialchars($personbd) ?></h2> 
<br> 
<!-- Returning to submitting info page-->
<a href="data_entry.php">Back to Data Entry Page</a> 
</body> 
</html> 