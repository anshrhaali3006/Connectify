<!-- <?php
session_start();
include('conn.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Active chats count (created + joined)
$active_query = $conn->prepare("
    SELECT COUNT(DISTINCT cr.id) AS total
    FROM chatrooms cr
    LEFT JOIN chatroom_users cu ON cr.id = cu.chatroom_id
    WHERE cr.created_by = ? OR cu.username = ?
");
$active_query->bind_param('ss', $username, $username);
$active_query->execute();
$active_result = $active_query->get_result();
$active_chats = $active_result->fetch_assoc()['total'] ?? 0;

// Fetch created chatrooms
$created_stmt = $conn->prepare("SELECT id, room_name FROM chatrooms WHERE created_by = ?");
$created_stmt->bind_param('s', $username);
$created_stmt->execute();
$created_rooms = $created_stmt->get_result();

// Fetch joined chatrooms (excluding own created)
$joined_stmt = $conn->prepare("
    SELECT cr.id, cr.room_name
    FROM chatrooms cr
    JOIN chatroom_users cu ON cr.id = cu.chatroom_id
    WHERE cu.username = ? AND cr.created_by != ?
");
$joined_stmt->bind_param('ss', $username, $username);
$joined_stmt->execute();
$joined_rooms = $joined_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connectify | Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #1b1b33;
      color: white;
      font-family: 'Poppins', sans-serif;
      display: flex;
      min-height: 100vh;
    }
    .sidebar {
      width: 240px;
      background: #0e0d22;
      padding: 30px 20px;
      border-right: 1px solid #2c2c54;
    }
    .sidebar h2 {
      font-family: 'Orbitron', sans-serif;
      font-size: 20px;
      color: #00ffee;
      text-align: center;
      margin-bottom: 40px;
    }
    .sidebar .nav-link {
      color: #ccc;
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 15px;
      border-radius: 10px;
      transition: background 0.3s ease;
      text-decoration: none;
      margin-bottom: 10px;
    }
    .sidebar .nav-link:hover {
      background: #2c2c54;
      color: #00ffee;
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
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    .stat-card {
      background: #252547;
      border: 1px solid #3a3a6f;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 0 15px rgba(160, 0, 255, 0.3);
    }
    .stat-card h4 {
      font-size: 14px;
      color: #ccc;
      margin-bottom: 8px;
    }
    .stat-card .value {
      font-size: 24px;
      font-weight: bold;
      color: #00ffee;
    }
    .stat-card i {
      font-size: 20px;
      color: #a000ff;
      margin-bottom: 10px;
    }
    .chatroom-list {
      background: #252547;
      border: 1px solid #3a3a6f;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 30px;
    }
    .chatroom-list h4 {
      color: #00ffee;
      margin-bottom: 15px;
    }
    .chatroom-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #3a3a6f;
    }
    .chatroom-item:last-child {
      border-bottom: none;
    }
    .chatroom-item a {
      color: #00ffee;
      text-decoration: none;
      font-weight: bold;
    }
    .chatroom-item a:hover {
      text-decoration: underline;
    }
    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      .main {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h2>Connectify</h2>
  <a href="createchat.php" class="nav-link"><i class="fas fa-plus"></i> Create Chat</a>
  <a href="join-chat.php" class="nav-link"><i class="fas fa-link"></i> Join Chat</a>
  <a href="setting.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
  <a href="#" class="nav-link" onclick="confirmLogout(event)">
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>
</div>

<div class="main">
  <h1>Welcome, <?= htmlspecialchars($username) ?> 👋</h1>

  <div class="stats">
    <div class="stat-card">
      <i class="fas fa-user-friends"></i>
      <h4>Total Friends</h4>
      <div class="value">15</div>
    </div>
    <div class="stat-card">
      <i class="fas fa-comments"></i>
      <h4>Active Chats</h4>
      <div class="value"><?= $active_chats ?></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-envelope"></i>
      <h4>Unread Messages</h4>
      <div class="value">7</div>
    </div>
  </div>

  <div class="chatroom-list">
    <h4>Chats You Created</h4>
    <?php if ($created_rooms->num_rows > 0): ?>
      <?php while ($row = $created_rooms->fetch_assoc()): ?>
        <div class="chatroom-item">
          <span><?= htmlspecialchars($row['room_name']) ?></span>
          <a href="chat.html" onclick="startChat('<?= htmlspecialchars($row['room_name']) ?>')">Enter Chat</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>You haven’t created any chatrooms.</p>
    <?php endif; ?>
  </div>

  <div class="chatroom-list">
    <h4>Chats You've Joined</h4>
    <?php if ($joined_rooms->num_rows > 0): ?>
      <?php while ($row = $joined_rooms->fetch_assoc()): ?>
        <div class="chatroom-item">
          <span><?= htmlspecialchars($row['room_name']) ?></span>
          <a href="chat.html" onclick="startChat('<?= htmlspecialchars($row['room_name']) ?>')">Enter Chat</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>You haven’t joined any chatrooms.</p>
    <?php endif; ?>
  </div>
</div>

<script>
function startChat(roomName) {
  const username = "<?= $_SESSION['username'] ?>";
  sessionStorage.setItem('username', username);
  sessionStorage.setItem('room', roomName);
  window.location.href = 'chat.html';
}

function confirmLogout(e) {
  e.preventDefault();
  Swal.fire({
    title: 'Logout?',
    text: "Do you really want to log out?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00ffee',
    cancelButtonColor: '#a000ff',
    confirmButtonText: 'Yes, logout',
    background: '#1a1a2f',
    color: '#fff'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "logout.php";
    }
  });
}
</script>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html> -->
