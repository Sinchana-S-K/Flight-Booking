<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
?>
<?php
if (isset($_GET['ajax'])) {

    $conn = new mysqli("localhost", "root", "", "flights");

    if ($conn->connect_error) {
        http_response_code(500);
        die("Database Connection Error");
    }

    $result = $conn->query("SELECT * FROM registration");

    if ($result->num_rows > 0) {
        $output = "<table border='1' cellpadding='5' cellspacing='0'>
                    <tr>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Gender</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Continent</th>
                      <th>Comments</th>
                      <th>Password</th>
                    </tr>";

        while ($row = $result->fetch_assoc()) {
            $output .= "<tr>
                          <td>{$row['FirstName']}</td>
                          <td>{$row['LastName']}</td>
                          <td>{$row['Gender']}</td>
                          <td>{$row['PhoneNumber']}</td>
                          <td>{$row['Email']}</td>
                          <td>{$row['Continent']}</td>
                          <td>{$row['Comments']}</td>
                          <td>{$row['Password']}</td>
                        </tr>";
        }

        $output .= "</table>";
        echo $output;
    } else {
        echo "<p>No records found.</p>";
    }

    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Registrations</title>

<style>
body { background-color: #c1e0f0; font-family:Arial, Helvetica, sans-serif; }
th { background-color: #195372; color: #c1e0f0; }
button {
    padding:10px 20px;
    background:#195372;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>
<body>

<center>

<h2>View Registered Users</h2>

<button id="viewBtn">View</button>

<div id="output" style="margin-top:20px; font-size:18px;"></div>

<script>
document.getElementById("viewBtn").onclick = function() {
    document.getElementById("output").innerHTML = "Loading...";

    fetch("view.php?ajax=1")
    .then(res => {
        if (!res.ok) throw new Error("HTTP " + res.status);
        return res.text();
    })
    .then(data => {
        document.getElementById("output").innerHTML = data;
    })
    .catch(err => {
        document.getElementById("output").innerHTML =
            "<p style='color:red;'>0: Network Error: " + err.message + "</p>";
    });
}
</script>

</center>

</body>
</html>
