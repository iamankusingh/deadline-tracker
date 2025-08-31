<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Login - Admin</title>

    <link rel="stylesheet" href="global.css" />
  </head>

  <body>
    <form method="POST">
      <div>
        <label for="uname">Username</label>
        <input type="text" name="username" id="uname" required />
      </div>

      <div>
        <label for="pass">Password</label>
        <input type="password" name="password" id="pass" required />
      </div>

      <div>
        <input type="submit" name="submit-btn" value="Login" />
      </div>
    </form>
  
<?php
if(isset($_POST['submit-btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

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

    $sql = "SELECT * FROM admin WHERE username='$username'";
    $result = $conn->query($sql);

    $row = $result->fetch_assoc();

    if($username === $row['username'] && $password === $row['password']) {
        setcookie('username', $row['username']);
        header('location: admin.php');
    } else {
        echo "Invalid Credentials ";
    }

    $conn->close();
}
?>

    </body>
</html>