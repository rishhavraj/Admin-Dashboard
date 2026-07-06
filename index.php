<!-- register-email: rishhavraj@gmail.com-->
 <?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM books ORDER BY id ASC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<h1>Books Admin Dashboard</h1>

<a class="btn" href="add.php">Add New Book</a>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Price</th>
        <th>Category</th>
        <th>Action</th>
    </tr>

<?php foreach($books as $book): ?>

<tr>
<td><?= htmlspecialchars($book['id']) ?></td>
<td><?= htmlspecialchars($book['title']) ?></td>
<td><?= htmlspecialchars($book['author']) ?></td>
<td><?= htmlspecialchars($book['price']) ?></td>
<td><?= htmlspecialchars($book['category']) ?></td>

<td>
<a href="edit.php?id=<?= $book['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $book['id'] ?>"
onclick="return confirm('Delete this book?')">
Delete
</a>
</td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>