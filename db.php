<?php
$maxRetries = 5;
$attempt = 0;

while ($attempt < $maxRetries) {
    $conn = @mysqli_connect("mysql", "root", "root", "todo_db");
    if ($conn) break;
    $attempt++;
    sleep(2);
}

if (!$conn) {
    die("Connection Failed after $maxRetries attempts: " . mysqli_connect_error());
}
?>
