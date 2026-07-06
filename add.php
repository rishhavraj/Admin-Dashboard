<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $stmt = $pdo->prepare(
        "INSERT INTO books(title,author,price,category)
        VALUES(?,?,?,?)"
    );

    $stmt->execute([
        $title,
        $author,
        $price,
        $category
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Add Book</h2>

<form method="POST">

<label>Title</label>
<input type="text" name="title" required>

<label>Author</label>
<input type="text" name="author" required>

<label>Price</label>
<input type="number" step="0.01" name="price" required>

<label>Category</label>
<input type="text" name="category" required>

<button>Add Book</button>

</form>

<a href="index.php">Back</a>

</body>
</html>