<?php

session_start();

include '../config/db.php';

$userCount = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM users")
)[0];

$bookCount = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM books")
)[0];

$orderCount = mysqli_fetch_row(
mysqli_query($conn,"SELECT COUNT(*) FROM orders")
)[0];

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="navbar">

<a href="dashboard.php">
Admin Dashboard
</a>

<a href="users.php">
Manage Users
</a>

<a href="orders.php">
View Orders
</a>

<a href="../dashboard.php">
User Dashboard
</a>

<a href="../logout.php">
Logout
</a>

</div>

<div class="container">

<h1 class="dashboard-title">
⚙️ Admin Dashboard
</h1>

<div class="card">

<h2>
<?php echo $userCount; ?>
</h2>

<p>
Total Users
</p>

</div>

<div class="card">

<h2>
<?php echo $bookCount; ?>
</h2>

<p>
Total Books
</p>

</div>

<div class="card">

<h2>
<?php echo $orderCount; ?>
</h2>

<p>
Total Orders
</p>

</div>

<br><br>

<div class="section-box">

<h2>Quick Actions</h2>

<br>

<a
href="users.php"
class="btn">

Manage Users

</a>

&nbsp;

<a
href="orders.php"
class="btn">

View Orders

</a>

&nbsp;

<a
href="../books.php"
class="btn">

Manage Books

</a>

</div>

</div>

</body>

</html>