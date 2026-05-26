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
    <input type="text" name="task" required placeholder="Enter a task...">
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
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['task_name']) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
    <td>
        <?php if ($row['status'] === 'Pending'): ?>
            <a href="complete.php?id=<?= (int)$row['id'] ?>">Complete</a> |
        <?php endif; ?>
        <a href="delete.php?id=<?= (int)$row['id'] ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>
