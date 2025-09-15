<?php
// To debug: check what you got
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //     // Access all form inputs
    $task  = isset($_POST['task']) ? $_POST['task'] : null;
    $givenBy   = isset($_POST['givenBy']) ? $_POST['givenBy'] : null;
    $givenOn  = isset($_POST['givenOn']) ? $_POST['givenOn'] : null;
    $deadline  = isset($_POST['deadline']) ? $_POST['deadline'] : null;
    $comment  = isset($_POST['comment']) ? $_POST['comment'] : null;
    $username  = isset($_POST['username']) ? $_POST['username'] : null;
} else {
    echo "Invalid request";
}


$server = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'deadline tracker';

// databse connection
$conn = new mysqli($server, $dbUsername, $dbPassword, $dbName);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO task VALUES(UUID(), '$task', '$givenBy', '$givenOn', '$deadline', '$comment', '$username');";
$result = $conn->query($sql);

echo "Task added";

$conn->close();
