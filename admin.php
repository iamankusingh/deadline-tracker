<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Admin - Deadline Tracker</title>

  <link rel="stylesheet" href="global.css" />
</head>

<body>
  <header>
    <h1>
      <?php echo $_COOKIE['username'] ?>
      - Deadline Tracker
    </h1>
  </header>

  <main>
    <section>
      <form method="POST" onsubmit="handleSubmit(e)">
        <div>
          <label for="t">Task</label>
          <input type="text" name="task" id="t" />
        </div>

        <div>
          <label for="gb">Given by</label>
          <input type="text" name="givenBy" id="gb" />
        </div>

        <div>
          <label for="go">Given on</label>
          <input type="date" name="givenOn" id="go" />
        </div>

        <div>
          <label for="dl">Deadline</label>
          <input type="date" name="deadline" id="dl" />
        </div>

        <div>
          <label for="cmt">Comments</label>
          <textarea name="comment" id="cmt"></textarea>
        </div>

        <div>
          <input type="reset" value="Clear" />
          <input type="submit" name="add-btn" value="Add" />
        </div>
      </form>
    </section>

    <hr>

    <section>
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
          $taskId = $row['id'];

          echo "<div>";
          echo "ID: " . $taskId . "<br>";
          echo "Uploded By: " . $row['uploadedBy'] . "<br>";
          echo "Task: " . $row['taskName'] . "<br>";
          echo "By: " . $row['givenBy'] . "<br>";
          echo "On: " . $row['givenOn'] . "<br>";
          echo "Deadline: " . $row['deadline'] . "<br>";
          echo "Comment: " . $row['comment'] . "<br>";
          // echo "<form method='POST'>
          //   <input type='text' name='taskId' value='$tasskId' />
          //   <input type='submit' name='deleteTask' value='Delete' />
          // </form>";
          echo "<button onclick='deleteTask(\"$taskId\")'>Delete</button>";
          echo "</div> <br>";
        }
      }

      // if (isset($_POST['deleteTask'])) {
      //   $taskId = $_POST['taskId'];

      //   $sql = "DELETE FROM task where id = '$taskId'";
      //   $conn->query($sql);

      //   $conn->close();
      // }
      ?>
    </section>
  </main>


  <?php
  $username = $_COOKIE['username'];

  if (isset($_POST['add-btn'])) {
    $task = $_POST['task'];
    $givenBy = $_POST['givenBy'];
    $givenOn = $_POST['givenOn'];
    $deadline = $_POST['deadline'];
    $comment = $_POST['comment'];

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

    $conn->close();
  }
  ?>

  <script>
    function deleteTask(taskId) {
      console.log(taskId);
      const xmlHttp = new XMLHttpRequest();
      xmlHttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          console.log(this.responseText);
        }
      }
      xmlHttp.open("GET", "deleteTask.php?q=" + taskId, true);
      xmlHttp.send();
    }
  </script>
</body>

</html>