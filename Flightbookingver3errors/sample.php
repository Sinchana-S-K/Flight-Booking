<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
?>
<?php
if (isset($_POST['ajax'])) {

    $id = $_POST['membershipid'];

    if ($id == 999) {
        $boom = 10 / 0;  
    }

    $memberships = array(
        101 => array("name" => "Gold", "discount" => 15, "lounge" => "Granted"),
        102 => array("name" => "Silver", "discount" => 10, "lounge" => "Granted"),
        103 => array("name" => "Bronze", "discount" => 5,  "lounge" => "Granted"),
        104 => array("name" => "Regular","discount" => 0,  "lounge" => "Denied")
    );

    if (array_key_exists($id, $memberships)) {
        $m = $memberships[$id];

        echo "<h3>Membership Details</h3>";
        echo "Membership Type: <b>{$m['name']}</b><br>";
        echo "Discount: <b>{$m['discount']}%</b><br>";
        echo "Lounge Access: <b>{$m['lounge']}</b><br>";
    } else {
        echo "<p style='color:red;'>No membership found for ID $id</p>";
    }

    exit; 
}
?>

<html>
<head>
<title>SkyRoute Membership Checker</title>
<link rel="stylesheet" href="style.css">
<style>
    body { color: white;}
input[type="submit"] {
    color: white;
    font-size: 0.8em;
    cursor: pointer;
    height: 2em;
    text-align: center;
    width: 10em;
}
</style>

</head>
<body bgcolor="9acfec">

<h1 align="center">SkyRoute Membership Benefits</h1>
<hr>


<form id="benefitForm" align="center">
    Enter Membership ID: 
    <input type="number" name="membershipid" id="membershipid" required>
    <input type="submit" value="Check Benefits">
</form>

<div id="resultBox" style="text-align:center; margin-top:20px;"></div>
<div id="errorBox" style="color:red; text-align:center; font-weight:bold;"></div>

<hr>


<h3 align="center">Search Memberships by Minimum Discount </h3>

<form method="get" align="center">
    Enter minimum discount (%): 
    <input type="number" name="mindiscount" required>
    <input type="submit" value="Search">
</form>

<?php

$memberships = array(
    101 => array("name" => "Gold", "discount" => 15, "lounge" => "Granted"),
    102 => array("name" => "Silver", "discount" => 10, "lounge" => "Granted"),
    103 => array("name" => "Bronze", "discount" => 5,  "lounge" => "Granted"),
    104 => array("name" => "Regular","discount" => 0,  "lounge" => "Denied")
);

if (isset($_GET['mindiscount'])) {
    $min = $_GET['mindiscount'];
    echo "<center><h4>Memberships with Discount ≥ $min%</h4>";

    $found = false;
    foreach ($memberships as $id => $member) {
        if ($member['discount'] >= $min) {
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

<script>

document.getElementById("benefitForm").addEventListener("submit", function(e){
    e.preventDefault();

    let id = document.getElementById("membershipid").value;

    const result = document.getElementById("resultBox");
    const error = document.getElementById("errorBox");

    result.innerHTML = "";
    error.innerHTML = "";

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "", true); 
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {

            if (xhr.status === 500) {
                error.innerHTML = "⚠️ 500 Internal Server Error — Server crashed processing your request.";
                return;
            }

            if (xhr.status === 200) {
                result.innerHTML = xhr.responseText;
            }
        }
    };

    xhr.send("ajax=1&membershipid=" + id);
});
</script>

<br><br>
<center><a href="home.html"> Home Page </a></center>
<br><br>

</body>
</html>
