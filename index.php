<?php
session_start();
if(!isset($_SESSION['user'])) header("Location:login.php");
include 'db.php';
$search=$_GET['search']??'';
if($search!=''){
    $stmt=$conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY created_at DESC");
    $like="%$search%"; $stmt->bind_param("ss",$like,$like);
}else $stmt=$conn->prepare("SELECT * FROM books ORDER BY created_at DESC");
$stmt->execute(); $result=$stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head><title>Books</title><link rel="stylesheet" href="styles.css"></head>
<body>
<nav>
<a href="index.php">Home</a>
<a href="add.php">Add New</a>
<a href="logout.php">Logout</a>
</nav>
<div class="container">
<h2>Book List</h2>
<form method="GET"><input type="search" name="search" placeholder="Search title or author" value="<?php echo htmlspecialchars($search); ?>"><button>Search</button></form>
<table>
<tr><th>ID</th><th>Title</th><th>Author</th><th>Publisher</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo htmlspecialchars($row['title']);?></td>
<td><?php echo htmlspecialchars($row['author']);?></td>
<td><?php echo htmlspecialchars($row['publisher']);?></td>
<td><?php echo htmlspecialchars($row['category']);?></td>
<td><?php echo $row['price'];?></td>
<td><?php echo $row['stock'];?></td>
<td><a href="edit.php?id=<?php echo $row['id'];?>">Edit</a> | <a href="delete.php?id=<?php echo $row['id'];?>" onclick="return confirm('Delete this book?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
