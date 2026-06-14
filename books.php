<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location:login.php");
    exit();
}

include 'config/db.php';

if(isset($_POST['add']))
{
    $title=$_POST['title'];
    $author=$_POST['author'];
    $price=$_POST['price'];

    mysqli_query(
    $conn,
    "INSERT INTO books(title,author,price)
    VALUES('$title','$author','$price')"
    );
}

if(isset($_GET['delete']))
{
    $id=$_GET['delete'];

    mysqli_query(
    $conn,
    "DELETE FROM books WHERE id=$id"
    );

    header("Location:books.php");
    exit();
}

$limit=5;

$page=
isset($_GET['page'])
?
$_GET['page']
:
1;

$start=($page-1)*$limit;

if(
isset($_GET['search'])
&&
$_GET['search']!=''
)
{
    $search=$_GET['search'];

    $query=
    "SELECT * FROM books
    WHERE title LIKE '%$search%'
    LIMIT $start,$limit";

    $countQuery=
    "SELECT COUNT(*) total
    FROM books
    WHERE title LIKE '%$search%'";
}
else
{
    $query=
    "SELECT * FROM books
    LIMIT $start,$limit";

    $countQuery=
    "SELECT COUNT(*) total
    FROM books";
}

$result=mysqli_query($conn,$query);

$countResult=mysqli_query(
$conn,
$countQuery
);

$countRow=mysqli_fetch_assoc(
$countResult
);

$totalBooks=$countRow['total'];

$totalPages=ceil(
$totalBooks/$limit
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Books Management</title>

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="navbar">

<a href="dashboard.php">
Dashboard
</a>

<a href="books.php">
Books
</a>

<a href="order.php">
Orders
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="container">

<h1>📚 Books Management</h1>

<div class="card">

<h2>Add New Book</h2>

<form method="post">

<input
type="text"
name="title"
placeholder="Book Title"
required>

<input
type="text"
name="author"
placeholder="Author Name"
required>

<input
type="number"
step="0.01"
name="price"
placeholder="Book Price"
required>

<button name="add">
Add Book
</button>

</form>

</div>

<br>

<div class="card">

<h2>Search Books</h2>

<form method="get">

<input
type="text"
name="search"
placeholder="Search Book">

<button>
Search
</button>

</form>

</div>

<br>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Price</th>
<th>Actions</th>

</tr>

<?php

while(
$row=mysqli_fetch_assoc($result)
)
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['author']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>

<a
href="edit_book.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a
href="books.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Book?')">
Delete
</a>

</td>

</tr>

<?php
}
?>

</table>

<br>

<h3>Pages</h3>

<?php

for(
$i=1;
$i<=$totalPages;
$i++
)
{
?>

<a
href="books.php?page=<?php echo $i; ?>"
class="btn">

<?php echo $i; ?>

</a>

<?php
}
?>

<br><br>

<a
href="dashboard.php"
class="btn">

Back To Dashboard

</a>

</div>

</body>
</html>