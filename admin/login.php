<?php
session_start();
include '../config/database.php';

$error = "";

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

  if (mysqli_num_rows($query) > 0) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Username atau password salah!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - FreshEgg</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  >

  <link rel="stylesheet" href="../style.css">
</head>
<body>

  <div class="login-page">
    <div class="login-box">
      <h2>Login Admin</h2>

      <?php if($error != "") : ?>
        <p style="color:red; margin-bottom:15px; text-align:center;">
          <?php echo $error; ?>
        </p>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary" style="width:100%;">
          Login
        </button>
      </form>
    </div>
  </div>

</body>
</html>