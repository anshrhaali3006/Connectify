<?php
include("conn.php");
session_start();
session_regenerate_id(true); // 💡 Prevent session fixation


$showSuccessToast = false;
$error = '';

if (isset($_POST['logbtn'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = "SELECT * FROM contable WHERE username = '$username' AND password = '$password'";
  $result = mysqli_query($conn, $query);
  $total = mysqli_num_rows($result);

  if ($total != 0) {
  $_SESSION['username'] = $username;
  header('Location: dashboard.php');
  exit;
}
 else {
    $error = "Username or password is incorrect";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connectify | Login</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="login.css">
</head>
<body>

  <?php if ($error): ?>
    <div class="alert-box">
      <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
    </div>
  <?php endif; ?>

  <div class="login-wrapper">
    <div class="left-panel">
      <h2>Welcome Back to Connectify 👋</h2>
      <p>Login to your account and start chatting instantly — smooth, secure & stylish.</p>
      <a href="signup.php">Create an Account</a>
    </div>

    <div class="right-panel">
      <h3>SIGN IN TO CONTINUE</h3>
      <form method="POST">
        <div class="input-wrapper">
          <i class="fa fa-user-circle"></i>
          <input type="text" class="form-control" name="username" placeholder="Username" required />
        </div>
        <div class="input-wrapper">
          <i class="fa fa-lock"></i>
          <input type="password" class="form-control" name="password" id="password" placeholder="Password" required />
          <span class="password-toggle" onclick="togglePassword(this)">
            <i class="fa-solid fa-eye"></i>
          </span>
        </div>
        <input type="submit" class="login-btn" value="LOGIN" name="logbtn">
      </form>

      <div class="mobile-signup-link">
        <p>New to Connectify? <a href="signup.php">Create an account</a></p>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(toggleIcon) {
      const input = toggleIcon.parentElement.querySelector('input');
      const icon = toggleIcon.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }
    
  </script>
  <?php if ($showSuccessToast): ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: 'Logged in successfully!',
      showConfirmButton: false,
      timer: 1500,
      timerProgressBar: true,
      background: '#1a1a2f',
      color: '#00ffee'
    });

    setTimeout(() => {
      window.location.href = 'dashboard.php';
    }, 1600);
  });
</script>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
