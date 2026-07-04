<?php
session_start();
include('conn.php');

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];

// Fetch all chatrooms user is part of (created + joined)
$stmt = $conn->prepare("
  SELECT DISTINCT cr.room_name
  FROM chatrooms cr
  LEFT JOIN chatroom_users cu ON cu.chatroom_id = cr.id
  WHERE cr.created_by = ? OR cu.username = ?");
$stmt->bind_param('ss', $username, $username);
$stmt->execute();
$chatrooms = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Connectify | Messages</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="css/bootstrap.min.css"/>
  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #1b1b33;
      color: white;
      font-family: 'Poppins', sans-serif;
      display: flex;
      min-height: 100vh;
    }
    .main {
      flex: 1;
      padding: 40px;
    }
    .main h1 {
      font-family: 'Orbitron', sans-serif;
      font-size: 24px;
      background: linear-gradient(to right, #00ffe7, #a000ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 30px;
    }
    .chatroom-card {
      background: #252547;
      border: 1px solid #3a3a6f;
      border-radius: 12px;
      padding: 15px 20px;
      margin-bottom: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .chatroom-card a {
      color: #00ffee;
      font-weight: bold;
      text-decoration: none;
    }
    .chatroom-card a:hover {
      text-decoration: underline;
    }
    
    @media (max-width: 768px) {
      .main {
        padding: 20px;
      }
      h1{
        padding-left: 60px;
      }
    }
  </style>
</head>
<body>

<?php include('assets/sidebar.php'); ?>

<div class="main">
  <h1>All Chatrooms</h1>
  
  <?php if ($chatrooms->num_rows > 0): ?>
    <?php while ($room = $chatrooms->fetch_assoc()): ?>
      <div class="chatroom-card">
        <span>#<?= htmlspecialchars($room['room_name']) ?></span>
        <a href="#" onclick="startChat('<?= htmlspecialchars($room['room_name']) ?>')">Enter Chat</a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>You haven't joined or created any chatrooms yet.</p>
  <?php endif; ?>
</div>

<script>
function startChat(roomName) {
  const username = "<?= $_SESSION['username'] ?>";
  // Save in sessionStorage
  sessionStorage.setItem('username', username);
  sessionStorage.setItem('room', roomName);
  // Redirect to chat.html with proper query parameters
  const url = `http://localhost:3000/chat.html?username=${encodeURIComponent(username)}&room=${encodeURIComponent(roomName)}`;
  window.location.href = url;
}
</script>

<?php 

include('assets/future-bot.php');

?>
</body>
</html>
