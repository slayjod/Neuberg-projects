<?php

  $servername = "neuberg.c5e4iio4gu3g.ap-south-1.rds.amazonaws.com";
  $username   = "admin";
  $password   = "Neuberg2025";
  $dbname     = "neubergdiagae_minarva_new";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$name   = $conn->real_escape_string($_POST['name']);
$mobile = $conn->real_escape_string($_POST['mobile']);


$date = date("Y-m-d");


$sql = "INSERT INTO users (name, mobile, date) VALUES ('$name', '$mobile', '$date')";

if ($conn->query($sql) === TRUE) {
   
    header("Location: thankyou.html");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
