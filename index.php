<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Deadline Tracker</title>

  <link rel="stylesheet" href="global.css" />
</head>

<body>
  <header class="header">
    <h1>Deadline Tracker</h1>

    <a href="./pages/login.php" class="button">Login</a>
  </header>

  <main class="main">
    <?php require('./functions/fetchTask.php'); ?>
  </main>
</body>

</html>