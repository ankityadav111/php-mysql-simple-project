<?php
$conn = mysqli_connect(
    "mysql",
    "root",
    "root",
    "todo_db"
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
