<?php
include("config.php");

if(isset($_POST['search'])){
    $nic = $_POST['nic'];
    $result = mysqli_query($conn,"SELECT * FROM students WHERE NIC='$nic'");
}
?>

<html>
<head>
<title>Search Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="search-box">

<h2>Search Student</h2>

<form method="post">
<input name="nic" placeholder="Enter NIC" required>
<button name="search">Search</button>
</form>

<?php
if(isset($result)){
    if(mysqli_num_rows($result)>0){
        $row = mysqli_fetch_assoc($result);
        echo "<p class='result'>Name: ".$row['Name']."</p>";
        echo "<p class='result'>Course: ".$row['Course']."</p>";
    } else {
        echo "<p class='error'>Student Not Found!</p>";
    }
}
?>

</div>

</body>
</html>