<a href="view.php">View student</a>

<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "mydb";

// Establish connection
$phpconn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$phpconn) {
    die("Connection failed: " . mysqli_connect_error());
}
// $sql="SELECT id,name,age,city FROM student";




echo "Database connected successfully";
?>
