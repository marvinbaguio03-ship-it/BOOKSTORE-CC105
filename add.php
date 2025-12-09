<?php
session_start();
if(!isset($_SESSION['user'])) header("Location:login.php");
include 'db.php'; $msg='';
if(isset($_POST['save'])){
    $title=$_POST['title']; $author=$_POST['author']; $publisher=$_POST['publisher'];
    $category=$_POST['category']; $price=$_POST['price']; $stock=$_POST['stock'];
    if($title==''||$author==''||$price==''||$stock=='') $msg="Required fields missing";
    else{
        $stmt=$conn->prepare("INSERT INTO books(title,author,publisher,category,price,stock) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("ssssdi",$title,$author,$publisher,$category,$price,$stock);
        $stmt->execute(); header("Location:index.php"); exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Book</title><link rel="stylesheet" href="styles.css"></head>
<body>
<nav><a href="index.php">Home</a><a href="add.php">Add New</a><a href="logout.php">Logout</a></nav>
<div class="container">
<h2>Add Book</h2>
<p style="color:red;"><?php echo $msg;?></p>
<form method="POST">
<input type="text" name="title" placeholder="Title">
<input type="text" name="author" placeholder="Author">
<input type="text" name="publisher" placeholder="Publisher">
<input type="text" name="category" placeholder="Category">
<input type="number" step="0.01" name="price" placeholder="Price">
<input type="number" name="stock" placeholder="Stock">
<button name="save">Save</button>
</form>
</div>
</body>
</html>
