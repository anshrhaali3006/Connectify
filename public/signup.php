<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connectify | Sign Up</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="signup.css">

  <style>
   
  </style>
</head>
<body>

  <div class="signup-wrapper">
    <div class="left-panel">
      <h2>Welcome to Connectify 💬</h2>
      <p>Create your account and connect instantly — calm, private & beautifully yours.</p>
      <a href="login.php">Already a member? Sign in</a>
    </div>

    <div class="right-panel">
      <h3>CREATE YOUR ACCOUNT</h3>
      <form method="POST">
        <div class="input-wrapper">
          <i class="fa fa-user"></i>
          <input type="text" class="form-control" name="fname" placeholder="Full Name" required />
        </div>
        <div class="input-wrapper">
          <i class="fa fa-envelope"></i>
          <input type="email" class="form-control" name="email" placeholder="Email Address" required />
        </div>
        <div class="input-wrapper">
          <i class="fa fa-user-circle"></i>
          <input type="text" class="form-control" name="username" placeholder="Username" required />
        </div>
        <div class="input-wrapper">
          <i class="fa fa-lock"></i>
          <input type="password" class="form-control password-input" name="password" id="password" placeholder="Password" required />
          <span class="password-toggle" onclick="togglePassword(this)">
            <i class="fa-solid fa-eye"></i>
          </span>
        </div>
       
        <input type="submit" class="signup-btn" value="SIGN UP" name="signupbtn">
      </form>

      <div class="mobile-login-link">
        <p>Already a member? <a href="login.html">Sign in</a></p>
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
  <script src="js/bootstrap.bundle.min.js"></script>
  <?php 
include("conn.php");

if(isset($_POST['signupbtn'])){
  $fname = $_POST['fname'];
  $email = $_POST['email'];
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = "INSERT INTO contable (fullname, email, username, password) 
            VALUES ('$fname', '$email', '$username', '$password')";

  $result = mysqli_query($conn, $query);

  if($result){
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: 'Registered successfully!',
          showConfirmButton: false,
          timer: 1500,
          timerProgressBar: true,
          background: '#1a1a2f',
          color: '#00ffee'
        });

        setTimeout(() => {
          window.location.href = 'login.php';
        }, 1600);
      });
    </script>";
  } else {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'error',
          title: 'Registration failed!',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          background: '#1a1a2f',
          color: '#ff4b5c'
        });
      });
    </script>";
  }
}
?>


</body>
</html>
