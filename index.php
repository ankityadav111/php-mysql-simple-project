<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM tasks");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
</head>
<body>
<h2>Todo List</h2>

<form action="add.php" method="POST">
    <input type="text" name="task" required>
    <button type="submit">Add Task</button>
</form>

<hr>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Task</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['task_name'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="complete.php?id=<?= $row['id'] ?>">Complete</a> |
        <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>
