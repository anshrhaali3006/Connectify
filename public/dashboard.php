<?php
session_start();
include('conn.php');

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];

// Count total active chats (created + joined)
$stmt = $conn->prepare("
  SELECT COUNT(DISTINCT cr.id)
  FROM chatrooms cr
  LEFT JOIN chatroom_users cu ON cu.chatroom_id = cr.id
  WHERE cr.created_by = ? OR cu.username = ?");
$stmt->bind_param('ss', $username, $username);
$stmt->execute();
$stmt->bind_result($activeChats);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Connectify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #1b1b33;
      color: #fff;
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
      font-size: 26px;
      margin-bottom: 30px;
      background: linear-gradient(to right, #00ffe7, #a000ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .stat-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }
    .stat-card {
      background: #252547;
      border: 1px solid #3a3a6f;
      border-radius: 15px;
      padding: 30px 20px;
      text-align: center;
      transition: 0.3s ease;
      box-shadow: 0 0 10px #00ffee33;
    }
    .stat-card:hover {
      box-shadow: 0 0 20px #00ffee88;
    }
    .stat-icon {
      font-size: 36px;
      color: #00ffee;
      margin-bottom: 10px;
    }
    .stat-label {
      font-size: 16px;
      color: #ccc;
      margin-bottom: 5px;
    }
    .stat-value {
      font-size: 28px;
      font-weight: bold;
      color: #ffffff;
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
  <h1 >Dashboard Overview</h1>

  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-icon"><i class="fas fa-comments"></i></div>
      <div class="stat-label">Active Chats</div>
      <div class="stat-value"><?= $activeChats ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="fas fa-user-friends"></i></div>
      <div class="stat-label">Total Friends</div>
      <div class="stat-value">12</div> <!-- dummy -->
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="fas fa-envelope-open-text"></i></div>
      <div class="stat-label">Unread Messages</div>
      <div class="stat-value">5</div> <!-- dummy -->
    </div>
  </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
