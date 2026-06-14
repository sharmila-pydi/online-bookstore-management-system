<?php

include 'config/db.php';

$id=$_GET['id'];

$result=mysqli_query(
$conn,
"SELECT * FROM books WHERE id=$id"
);

$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
$title=$_POST['title'];
$author=$_POST['author'];
$price=$_POST['price'];

mysqli_query(
$conn,
"UPDATE books
SET
title='$title',
author='$author',
price='$price'
WHERE id=$id"
);

header("Location:books.php");
}

?>

<form method="post">

<h2>Edit Book</h2>

<input
type="text"
name="title"
value="<?php echo $row['title']; ?>">

<br><br>

<input
type="text"
name="author"
value="<?php echo $row['author']; ?>">

<br><br>

<input
type="text"
name="price"
value="<?php echo $row['price']; ?>">

<br><br>

<button name="update">
Update Book
</button>

</form>