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

<title>Dashboard</title>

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

<h1>📚 Online Book Store Dashboard</h1>

<p>
Welcome to your bookstore management system.
</p>

<br>

<div class="card">

<h2>📖 Books</h2>

<p>
Add, Edit, Delete and Search Books
</p>

<br>

<a href="books.php" class="btn">
Open Books
</a>

</div>

<div class="card">

<h2>🛒 Orders</h2>

<p>
Place and View Orders
</p>

<br>

<a href="order.php" class="btn">
Open Orders
</a>

</div>

<div class="card">

<h2>👤 Profile</h2>

<p>
View User Information
</p>

<br>

<a href="profile.php" class="btn">
Open Profile
</a>

</div>

<?php

if(
isset($_SESSION['role']) &&
$_SESSION['role']=='admin'
)
{
?>

<div class="card">

<h2>⚙️ Admin</h2>

<p>
Manage Users and Orders
</p>

<br>

<a href="admin/dashboard.php" class="btn">
Open Admin
</a>

</div>

<?php
}
?>

</div>

</body>

</html>