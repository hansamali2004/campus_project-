<?php
include("config.php");

if(isset($_POST['delete'])){
    $nic = $_POST['nic'];
    mysqli_query($conn,"DELETE FROM students WHERE NIC='$nic'");
    echo "<p class='msg'>Deleted Successfully!</p>";
}
?>

<html>
<head>
<title>Delete Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="delete-box">
<h2>Delete Student</h2>

<form method="post">
<input name="nic" placeholder="Enter NIC" required>
<button name="delete">Delete Student</button>
</form>

</div>

</body>
</html>