<?php
session_start();
$error = "";

$ADMIN_USER = "admin";
$ADMIN_PASS = "neuberg@2025"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $ADMIN_USER && $password === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: enquiry.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
    <link rel="stylesheet" type="text/css" href="static/css/main.css" />
      <link
      rel="shortcut icon"
      type="image/x-icon"
      href="static/images/favicon.png"
    />
 
</head>
<body id="admin">
<div class="login_container">
  <img src="static/images/logo.png" width="200px">
  <form method="POST" action="">
    <h2>Admin Login</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</div>
</body>
</html>
