<?php
include 'db.php';

if (!empty($_POST['task'])) {
    $task = trim($_POST['task']);
    $stmt = mysqli_prepare($conn, "INSERT INTO tasks(task_name) VALUES(?)");
    mysqli_stmt_bind_param($stmt, "s", $task);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: index.php");
exit;
?>
