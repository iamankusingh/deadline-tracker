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
        <form method="POST">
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
            <input type="submit" name="add-btn" value="Add" />
          </div>
        </form>
      </section>
    </main>

    <?php
if(isset($_POST['add-btn'])) {
  $task = $_POST['task'];
  $givenBy = $_POST['givenBy'];
  $givenOn = $_POST['givenOn'];
  $deadline = $_POST['deadline'];
  $comment = $_POST['comment'];

  // echo $task;
  // echo $givenBy;
  // echo $givenOn;
  // echo $deadline;
  // echo $comment;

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
    
  $sql = "INSERT INTO task VALUES('3', '$task', '$givenBy', '$givenOn', '$deadline', '$comment');";
  $result = $conn->query($sql);
}
?>
  </body>
</html>
