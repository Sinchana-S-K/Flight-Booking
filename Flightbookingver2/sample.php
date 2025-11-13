<html>
<head>
<title>SkyRoute Membership Checker</title>
<link rel="stylesheet" href="style.css">

<style>
input[type="submit"] {
    color: white;              
    font-size: 1em;           
    cursor: pointer;          
    font-size: 0.8em;
height: 2em;
text-align: center;
width: 10em;
}
</style>

</head>
<body bgcolor="9acfec">

<h1 align="center">SkyRoute Membership Benefits</h1>
<hr>

<form method="post" align="center">
    Enter Membership ID: 
    <input type="number" name="membershipid" required>
    <input type="submit" value="Check Benefits">
</form>

<?php
$memberships = array(
    101 => array("name" => "Gold", "discount" => 15, "lounge" => "Granted"),
    102 => array("name" => "Silver", "discount" => 10, "lounge" => "Granted"),
    103 => array("name" => "Bronze", "discount" => 5,  "lounge" => "Granted"),
    104 => array("name" => "Regular","discount" => 0,  "lounge" => "Denied")
);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['membershipid'];

    if(array_key_exists($id, $memberships)){
        $member = $memberships[$id];
        echo "<center>";
        echo "<h3>Membership Details</h3>";
        echo "Membership Type: <b>{$member['name']}</b><br>";
        echo "Discount: <b>{$member['discount']}%</b><br>";
        echo "Lounge Access: <b>{$member['lounge']}</b><br>";
        echo "</center>";
    } else {
        echo "<center><p style='color:red;'>No membership found for ID $id</p></center>";
    }
}
?>

<hr>

<h3 align="center">Search Memberships by Minimum Discount </h3>
<form method="get" align="center">
    Enter minimum discount (%): 
    <input type="number" name="mindiscount" required>
    <input type="submit" value="Search">
</form>

<?php
if (isset($_GET['mindiscount']))
 {
    $min = $_GET['mindiscount'];
    echo "<center><h4>Memberships with Discount ≥ $min%</h4>";

    $found = false;
    foreach ($memberships as $id => $member)
 {
        if ($member['discount'] >= $min) 
{
            echo "ID: <b>$id</b> | Type: <b>{$member['name']}</b> | Discount: <b>{$member['discount']}%</b><br>";
            $found = true;
        }
    }

    if (!$found) {
        echo "<p style='color:red;'>No memberships found with discount ≥ $min%</p>";
    }
    echo "</center>";
}
?>

<br> <br>
<center>
<a href="home.html"> Home Page </a>
</center>
<br><br>

</body>
</html>
