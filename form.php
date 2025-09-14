<!DOCTYPE html>
<html>
<head>
  <title>Form Demo</title>
</head>
<body>
  <h2>Enter Your Name</h2>
  <form method="post" action="form.php">
    <input type="text" name="username" placeholder="Your name" required>
    <input type="submit" value="Submit">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $name = htmlspecialchars($_POST['username']);
      echo "<h3>Hello, $name! Welcome to my PHP app on Azure.</h3>";
  }
  ?>
  <p><a href="index.php">Back to Home</a></p>
</body>
</html>
