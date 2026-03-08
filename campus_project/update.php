<?php
include("config.php");

if(isset($_POST['update'])){
    $nic = $_POST['nic'];
    $course = $_POST['course'];

    mysqli_query($conn,"UPDATE students SET Course='$course' WHERE NIC='$nic'");
    echo "<p class='msg'>Updated Successfully!</p>";
}
?>

<html>
<head>
<title>Update Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="update-box">
<h2>Update Student Course</h2>

<form method="post">
<input name="nic" placeholder="Enter NIC" required>
<input name="course" placeholder="New Course" required>
<button name="update">Update Student</button>
</form>

</div>

</body>
</html>