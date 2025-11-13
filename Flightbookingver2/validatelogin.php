<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "flights"; // your DB name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$pass = $_POST['pass'];

$sql = "SELECT * FROM registration WHERE FirstName='$name' AND Password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "success";
} else {
    echo "error";
}

$conn->close();
?>
