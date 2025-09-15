<?php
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

$sql = "SELECT * FROM task";
$result = $conn->query($sql);

// $row = $result->fetch_assoc();
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "ID: " . $row['id'] . "<br>";
    echo "Uploded By: " . $row['uploadedBy'] . "<br>";
    echo "Task: " . $row['taskName'] . "<br>";
    echo "By: " . $row['givenBy'] . "<br>";
    echo "On: " . $row['givenOn'] . "<br>";
    echo "Deadline: " . $row['deadline'] . "<br>";
    echo "Comment: " . $row['comment'] . "<br>";
    echo "</div> <br>";
  }
}
