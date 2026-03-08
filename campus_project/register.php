<?php
include("config.php");

if(isset($_POST['submit'])){
    $nic = $_POST['nic'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students VALUES('$nic','$name','$gender','$address','$contact','$email','$course')";
    
    if(mysqli_query($conn,$sql)){
        echo "<p class='msg'>Student Registered Successfully!</p>";
    } else {
        echo "<p class='error'>Error: Duplicate NIC!</p>";
    }
}
?>

<html>
<head>
<title>Register Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="register-box">

<h2>Register Student</h2>

<form method="post">

<input name="nic" placeholder="NIC" required>
<input name="name" placeholder="Name" required>

<select name="gender">
<option>Male</option>
<option>Female</option>
</select>

<input name="address" placeholder="Address">
<input name="contact" placeholder="Contact">
<input name="email" placeholder="Email">
<input name="course" placeholder="Course">

<button name="submit">Register Student</button>

</form>

</div>

</body>
</html>