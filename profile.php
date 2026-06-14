<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location:login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Profile</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="navbar">

<a href="dashboard.php">Dashboard</a>

<a href="books.php">Books</a>

<a href="order.php">Orders</a>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<h1>👤 User Profile</h1>

<div class="card">

<h2>
<?php echo $_SESSION['name']; ?>
</h2>

<p>
Role :
<?php echo $_SESSION['role']; ?>
</p>

</div>

</div>

</body>

</html>