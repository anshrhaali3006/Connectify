<?php
include("conn.php");
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM contable WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
$updateSuccess = false;

if (isset($_POST['save_settings'])) {
  $new_name = $_POST['fullname'];
  $new_email = $_POST['email'];
  $new_password = $_POST['new_password'];
  $remove_pfp = isset($_POST['remove_pfp']);
  $profile_pic = $user['profile_pic'];

  if (!empty($_FILES['profile_pic']['name'])) {
    $filename = $_FILES['profile_pic']['name'];
    $tempname = $_FILES['profile_pic']['tmp_name'];
    $folder = "uploads/" . time() . "_" . basename($filename);
    move_uploaded_file($tempname, $folder);
    $profile_pic = $folder;
  } elseif ($remove_pfp) {
    $profile_pic = '';
  }

  if (!empty($new_password)) {
    $update_query = "UPDATE contable SET fullname='$new_name', email='$new_email', password='$new_password', profile_pic='$profile_pic' WHERE username='$username'";
  } else {
    $update_query = "UPDATE contable SET fullname='$new_name', email='$new_email', profile_pic='$profile_pic' WHERE username='$username'";
  }

  if (mysqli_query($conn, $update_query)) {
    $updateSuccess = true;
    $user['fullname'] = $new_name;
    $user['email'] = $new_email;
    $user['profile_pic'] = $profile_pic;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connectify | Settings</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #1b1b33;
      color: #fff;
      font-family: 'Poppins', sans-serif;
      padding: 50px;
    }

    .settings-container {
      max-width: 650px;
      margin: 0 auto;
      background: #252547;
      padding: 35px;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0, 255, 238, 0.15);
      border: 1px solid #3a3a6f;
    }

    h2 {
      font-family: 'Orbitron', sans-serif;
      text-align: center;
      color: #00ffee;
      margin-bottom: 30px;
    }

    .form-label {
      color: #ddd;
      font-weight: 500;
    }

    .form-control,
    .form-check-input {
      background: #0e0d22;
      color: white;
      border: 2px solid transparent;
      border-radius: 50px;
      background-image: linear-gradient(#0e0d22, #0e0d22),
                        linear-gradient(135deg, #00ffee, #a000ff);
      background-origin: border-box;
      background-clip: padding-box, border-box;
      box-shadow: 0 0 12px rgba(160, 0, 255, 0.25);
      position: relative;
      transition: 0.3s ease;
      padding-left: 40px;
      padding-right: 40px;
    }

    .form-control:focus {
      border-color: transparent;
      background-image: linear-gradient(#0e0d22, #0e0d22),
                        linear-gradient(135deg, #00ffee, #a000ff);
      box-shadow: 0 0 18px rgba(0, 255, 234, 0.4), 0 0 8px rgba(160, 0, 255, 0.3);
      color: white;
    }

    .form-control::placeholder {
      color: #aaa;
    }

    .input-wrapper {
      position: relative;
      margin-bottom: 28px;
    }

    .input-wrapper i.fa {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #00ffee;
      font-size: 14px;
      z-index: 2;
    }

    .password-toggle {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      cursor: pointer;
      z-index: 2;
      color: #00ffee;
      font-size: 14px;
      padding: 4px;
      transition: color 0.2s ease;
    }

    .password-toggle:hover {
      color: #ffffff;
    }

    .btn-save {
      width: 100%;
      margin-top: 25px;
      background: linear-gradient(to right, #218d86ff, #a000ff);
      color: white;
      font-weight: bold;
      border: none;
      padding: 14px;
      border-radius: 30px;
      box-shadow: 0 0 12px #a000ff88;
      transition: 0.3s ease;
    }

    .btn-save:hover {
      box-shadow: 0 0 20px #00ffea99;
      transform: scale(1.02);
    }

    .profile-pic {
      text-align: center;
      margin-bottom: 20px;
    }

    .profile-pic img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #00ffee;
      box-shadow: 0 0 10px #a000ff;
      background: #12122a;
    }

/* Clean reset to remove all default checkbox styles */
/* .form-check-input {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-color: #0e0d22;
  border: 2px solid #00ffee;
  width: 18px;
  height: 18px;
  border-radius: 4px;
  position: relative;
  cursor: pointer;
  margin-top: 3px;
  outline: none;
  transition: all 0.2s ease-in-out;
}

/* Remove any accidental duplication */


 input[type="file"] {
  background-color: #0e0d22;
  border: 2px solid #00ffee;
  color: white;
  padding: 10px;
  border-radius: 10px;
  cursor: pointer;
  font-size: 14px;
}

input[type="file"]::file-selector-button {
  background-color: #1f1f3d;
  color: #00ffee;
  border: 1px solid #555;
  padding: 6px 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
  background-color: #00ffee;
  color: #000;
}
@media (max-width: 768px) {
  .settings-container {
    width: 100%;
    padding: 20px;
    margin: 20px auto;
    border-radius: 16px;
  }

  .profile-pic img {
    width: 100px;
    height: 100px;
  }

  form .form-control,
  form .input-group,
  form .btn-save {
    font-size: 14px;
  }

  .btn-save {
    padding: 12px;
  }

  .form-label {
    font-size: 14px;
  }

  .form-check-label {
    font-size: 13px;
  }
}
@media (max-width: 768px) {
  input[type="file"].form-control {
    font-size: 14px;
    padding: 10px;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    
  }
}

  </style>
</head>
<body>

  <div class="settings-container">
    <h2>Account Settings</h2>
    <div class="profile-pic">
      <?php if (!empty($user['profile_pic'])) : ?>
        <img src="<?= htmlspecialchars($user['profile_pic']) ?>" alt="Profile Picture">
      <?php else: ?>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Default Profile">
      <?php endif; ?>
    </div>

    <form method="POST" enctype="multipart/form-data">
      <div class="input-wrapper">
        <i class="fa fa-user-circle"></i>
        <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
      </div>

      <div class="input-wrapper">
        <i class="fa fa-envelope"></i>
        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="input-wrapper">
        <i class="fa fa-user"></i>
        <input type="text" class="form-control" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
      </div>

      <div class="input-wrapper">
        <i class="fa fa-lock"></i>
        <input type="password" class="form-control" name="new_password" id="new_password" placeholder="Leave blank to keep current password" />
        <span class="password-toggle" onclick="togglePassword(this)">
          <i class="fa-solid fa-eye"></i>
        </span>
      </div>

      <div class="mb-3">
        <label class="form-label">Change Profile Picture</label>
        <div class="custom-file-input">
          <label class="file-label">
            <input type="file" name="profile_pic" accept="image/*">
          </label>
        </div>
      </div>

      <div class="form-check mb-3">
        <input type="checkbox"  name="remove_pfp" id="remove_pfp">
        <label for="remove_pfp" >Remove profile picture</label>
      </div>

      <input type="submit" name="save_settings" value="Save Changes" class="btn-save">
    </form>
  </div>

  <?php if ($updateSuccess): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Settings updated!',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        background: '#1b1b33',
        color: '#00ffee'
      });
    </script>
  <?php endif; ?>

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
</body>
</html>
