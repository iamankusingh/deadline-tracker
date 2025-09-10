<?php

$taskId = $_REQUEST["q"];

$server = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'deadline tracker';

// databse connection
$conn = new mysqli($server, $dbUsername, $dbPassword, $dbName);

$sql = "DELETE FROM task where id = '$taskId'";
$conn->query($sql);

$conn->close();

echo "Task deleted";
