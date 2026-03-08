<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>

<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">
    <h2>Admin Dashboard</h2>

    <a href="register.php" class="btn">Register Student</a>
    <a href="search.php" class="btn">Search Student</a>
    <a href="update.php" class="btn">Update Student</a>
    <a href="delete.php" class="btn">Delete Student</a>
    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>