<html>
<head>
<title> View registrations </title>
<style>
body { background-color: #c1e0f0; 
font-family:Arial, Helvetica, sans-serif; 
}
th {
background-color: #195372;
color: #c1e0f0;
}
</style>
</head>
<body>

<center>
<?php
$conn = new mysqli("localhost", "root", "", "flights");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM registration");

if ($result->num_rows > 0) {
    echo "<h2>Registered Users</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>
            <tr>
              <th>First Name</th>
              <th>Last Name</th>
              <th>Gender</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Continent</th>
              <th>Comments</th>
              <th> Password </th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['FirstName']}</td>
                <td>{$row['LastName']}</td>
                <td>{$row['Gender']}</td>
                <td>{$row['PhoneNumber']}</td>
                <td>{$row['Email']}</td>
                <td>{$row['Continent']}</td>
                <td>{$row['Comments']}</td>
                <td> {$row['Password']} </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No records found.</p>";
}

$conn->close();
?>
</center>
</body>
</html>
