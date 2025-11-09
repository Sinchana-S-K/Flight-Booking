<?php

$servername = "localhost";
$username = "root";  
$password = "";     
$dbname = "flight"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT flighted, airline, source, destination, departuretime, arrivaltime, seatsavailable, price FROM flights";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Flights</title>
<style>
body { background-color: rgb(217, 244, 254);
}
table {
    border: 1px solid #000;
    border-radius: 2em;
    border-collapse: separate;
    border-spacing: 0;
    color: black;
}
th, td {
    border: 0.2vh solid #000;
     text-align: center; 
padding: 0.5em;
}
th {
    background-color: #195372;
    color: rgb(217, 244, 254);
}
h1 { color: #195372; }
</style>
</head>
<body>

<center><h1>Available Flights</h1>

<?php

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>Flight ID</th><th>Airline</th><th>Source</th><th>Destination</th><th>Departure</th><th>Arrival</th><th>Seats</th><th>Price (₹)</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["flighted"]."</td>
                <td>".$row["airline"]."</td>
                <td>".$row["source"]."</td>
                <td>".$row["destination"]."</td>
                <td>".$row["departuretime"]."</td>
                <td>".$row["arrivaltime"]."</td>
                <td>".$row["seatsavailable"]."</td>
                <td>".$row["price"]."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No flights available.</p>";
}

$conn->close();
?>
</center>

</body>
</html>
