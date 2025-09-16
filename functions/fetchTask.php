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
    echo "<div class='oneTask'>";
    echo "<p>" . $row['uploadedBy'] . "</p><hr>";
    echo "<p class='taskName'>" . $row['taskName'] . "</p>";
    // echo "<p>ID: " . $row['id'] . "</p>";
    echo "<p>By: " . $row['givenBy'] . "</p>";
    echo "<p>On: " . $row['givenOn'] . "</p>";
    echo "<p class='deadline'>Deadline: " . $row['deadline'] . "</p>";
    // echo "<p>Comment:</p>";
    echo "<p class='comment'>Comment: " . $row['comment'] . "</p>";
    echo "</div>";
  }
}
