<?php
mysqli_report(MYSQLI_REPORT_OFF);

session_start();
include('conn.php');
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit;
}

$error = '';
$success = false;
$invite_list = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $room = trim($_POST['room_name']);
  $pass = trim($_POST['room_password']);
  $emails = array_filter(array_map('trim', explode(',', $_POST['invite_emails'])));
  if (!$room) {
    $error = 'Room name is required.';
  } else {
    try {
      // Insert chatroom
      $stmt = $conn->prepare("INSERT INTO chatrooms (room_name, password, created_by) VALUES (?, ?, ?)");
      $stmt->bind_param('sss', $room, $pass, $_SESSION['username']);

      if ($stmt->execute()) {
        $room_id = $stmt->insert_id;
        $stmt->close();

        $hasFailures = false;

        foreach ($emails as $email) {
          $token = bin2hex(random_bytes(16));

          $stmt2 = $conn->prepare("INSERT INTO chat_invites (chatroom_id, invited_email, token, invited_by) VALUES (?, ?, ?, ?)");
          $stmt2->bind_param('isss', $room_id, $email, $token, $_SESSION['username']);

          if ($stmt2->execute()) {
            $mail = new PHPMailer(true);
            try {
              $mail->isSMTP();
              $mail->Host = 'smtp.gmail.com';
              $mail->SMTPAuth = true;
              $mail->Username = 'anshrhaa@gmail.com';
              $mail->Password = 'qctjjqbahqwxbkyz';
              $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
              $mail->Port = 587;

              $mail->setFrom('anshrhaali@gmail.com', 'Connectify');
              $mail->addAddress($email);
              $mail->isHTML(true);
              $link = "http://localhost/connectify/public/join-chat.php?token=$token";
              $mail->Subject = "You're invited to a Connectify chat!";
              $mail->Body = "Hi,<br><br>You’ve been invited to join chat room <strong>$room</strong>.<br><a href='$link'>Click here to join</a><br><br>Thanks,<br>Connectify Team";

              $mail->send();
              $invite_list[] = $email;
            } catch (Exception $e) {
              $hasFailures = true;
              error_log("SMTP Error for $email: " . $mail->ErrorInfo);
            }
          } else {
            $hasFailures = true;
            error_log("Invite DB Error for $email: " . $stmt2->error);
          }

          $stmt2->close();
        }

        $success = true;

        if ($hasFailures) {
          $error = "Room created, but some invites could not be sent.";
        }

      } else {
        throw new Exception($stmt->error);
      }

    } catch (Exception $e) {
      if (str_contains($e->getMessage(), 'Duplicate entry')) {
        $error = 'Room name already exists. Please choose a different name.';
      } else {
        $error = 'Failed to create room.';
        error_log("Room creation error: " . $e->getMessage());
      }
    }
  }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Create Chat | Connectify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      background: #121223;
      color: white;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding: 20px;
    }

    .form-container {
      background: #1e1e3f;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.15);
      width: 100%;
      max-width: 500px;
      border: 1px solid #2c2c54;
    }

    h2 {
      text-align: center;
      font-family: 'Orbitron', sans-serif;
      margin-bottom: 25px;
      color: #00ffee;
    }

    input[type="text"] {
      width: 100%;
      padding: 12px 15px;
      border-radius: 10px;
      border: 1px solid #444;
      background: #2c2c54;
      color: white;
      margin-bottom: 20px;
      outline: none;
    }

    input::placeholder {
      color: #ccc;
    }

    .btn-submit {
      background: linear-gradient(to right, #00ffe7, #a000ff);
      border: none;
      color: white;
      padding: 12px 25px;
      border-radius: 30px;
      font-weight: bold;
      width: 100%;
      cursor: pointer;
      box-shadow: 0 0 15px #a000ff60;
      transition: 0.3s ease;
    }

    .btn-submit:hover {
      box-shadow: 0 0 25px #00ffeeaa;
    }

    .message {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .success {
      color: #00ffaa;
    }

    .error {
      color: #ff4e4e;
    }

    @media (max-width: 600px) {
      .form-container {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="form-container">
    <h2>Create New Chat Room</h2>

    <?php if ($error): ?>
      <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success && count($invite_list) > 0): ?>
      <div class="message success">
        Room created! Invites sent to:<br><?= implode(', ', $invite_list) ?>
      </div>
      <script>
        const username = <?= json_encode($_SESSION['username']) ?>;
        const room = <?= json_encode($room ?? $room_name ?? '') ?>;

        // DEBUG: log to verify
        console.log("Saving to sessionStorage →", username, room);

        sessionStorage.setItem('username', username);
        sessionStorage.setItem('room', room);

        
        setTimeout(() => {
          window.location.href = `http://localhost:3000/chat.html?username=${encodeURIComponent(username)}&room=${encodeURIComponent(room)}`;
        }, 500); 
      </script>

    <?php elseif ($success): ?>
      <div class="message error">Room created, but invites could not be sent.</div>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="room_name" placeholder="Room Name" required />
      <input type="text" name="room_password" placeholder="Password (optional)" />
      <input type="text" name="invite_emails" placeholder="Invite Emails (comma-separated)" />
      <button type="submit" class="btn-submit">Create & Send Invites</button>
    </form>
  </div>
</body>

</html>