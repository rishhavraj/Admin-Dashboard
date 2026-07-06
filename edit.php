<?php
include 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $update = $pdo->prepare(
        "UPDATE books
        SET title=?, author=?, price=?, category=?
        WHERE id=?"
    );

    $update->execute([
        $title,
        $author,
        $price,
        $category,
        $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Edit Book</h2>

<form method="POST">

<label>Title</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($book['title']) ?>"
required>

<label>Author</label>

<input
type="text"
name="author"
value="<?= htmlspecialchars($book['author']) ?>"
required>

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
value="<?= htmlspecialchars($book['price']) ?>"
required>

<label>Category</label>

<input
type="text"
name="category"
value="<?= htmlspecialchars($book['category']) ?>"
required>

<button>Update Book</button>

</form>

<a href="index.php">Back</a>

</body>
</html>