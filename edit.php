<?php
session_start();
if(!isset($_SESSION['user'])) header("Location:login.php");
include 'db.php'; $id=$_GET['id'];
$stmt=$conn->prepare("SELECT * FROM books WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute();
$book=$stmt->get_result()->fetch_assoc(); $msg='';
if(isset($_POST['update'])){
    $title=$_POST['title']; $author=$_POST['author']; $publisher=$_POST['publisher'];
    $category=$_POST['category']; $price=$_POST['price']; $stock=$_POST['stock'];
    $stmt=$conn->prepare("UPDATE books SET title=?,author=?,publisher=?,category=?,price=?,stock=? WHERE id=?");
    $stmt->bind_param("ssssddi",$title,$author,$publisher,$category,$price,$stock,$id); $stmt->execute();
    header("Location:index.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Book</title><link rel="stylesheet" href="styles.css"></head>
<body>
<nav><a href="index.php">Home</a><a href="add.php">Add New</a><a href="logout.php">Logout</a></nav>
<div class="container">
<h2>Edit Book</h2>
<form method="POST">
<input type="text" name="title" value="<?php echo htmlspecialchars($book['title']);?>">
<input type="text" name="author" value="<?php echo htmlspecialchars($book['author']);?>">
<input type="text" name="publisher" value="<?php echo htmlspecialchars($book['publisher']);?>">
<input type="text" name="category" value="<?php echo htmlspecialchars($book['category']);?>">
<input type="number" step="0.01" name="price" value="<?php echo $book['price'];?>">
<input type="number" name="stock" value="<?php echo $book['stock'];?>">
<button name="update">Update</button>
</form>
</div>
</body>
</html>
