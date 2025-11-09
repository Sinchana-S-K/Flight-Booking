<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "flights");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $firstname = $_POST['firstname'] ?? '';
    $lastname  = $_POST['lastname'] ?? '';
    $gender    = $_POST['gender'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $email     = $_POST['email'] ?? '';
    $continent = $_POST['continent'] ?? '';
    $comments  = $_POST['comments'] ?? '';

    $sql = "INSERT INTO registration (FirstName, LastName, Gender, PhoneNumber, Email, Continent, Comments)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $firstname, $lastname, $gender, $phone, $email, $continent, $comments);

    if ($stmt->execute()) {
        echo "<h2>Registration Successful!</h2>";
        echo "<p>Thank you for registering, " . htmlspecialchars($firstname) . "!</p>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid Request!";
}
?>
