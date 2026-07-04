<?php
ob_start(); // Optional: helps prevent output before headers
include("conn.php");
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get the invite token from URL
if (!isset($_GET['token'])) {
    echo "No invite token provided.";
    exit;
}

$token = mysqli_real_escape_string($conn, $_GET['token']);
$username = $_SESSION['username'];

// Find the chatroom ID from invite_tokens
$tokenQuery = mysqli_query($conn, "SELECT chatroom_id FROM chat_invites WHERE token = '$token'");
if (mysqli_num_rows($tokenQuery) == 0) {
    echo "Invalid or expired invite token.";
    exit;
}

$row = mysqli_fetch_assoc($tokenQuery);
$chatroom_id = $row['chatroom_id'];

// Fetch chatroom info
$chatroomQuery = mysqli_query($conn, "SELECT * FROM chatrooms WHERE id = $chatroom_id");
$chatroom = mysqli_fetch_assoc($chatroomQuery);
$chatroom_name = $chatroom['room_name'];
$chatroom_password = $chatroom['password'];

// Check if user already joined
$checkJoin = mysqli_query($conn, "SELECT * FROM chatroom_users WHERE chatroom_id = $chatroom_id AND username = '$username'");
if (mysqli_num_rows($checkJoin) > 0) {
    header("Location: chatsarea.php");
    exit;
}

// Handle form submission
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredPassword = $_POST['password'] ?? '';

    if (!empty($chatroom_password)) {
        if ($enteredPassword !== $chatroom_password) {
            $error = "Incorrect password. Please try again.";
        }
    }

    if (empty($error)) {
        $joined_at = date("Y-m-d H:i:s");
        mysqli_query($conn, "INSERT INTO chatroom_users (chatroom_id, username, joined_at) VALUES ($chatroom_id, '$username', '$joined_at')");
        header("Location: chatsarea.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-dark text-light">
    <div class="container mt-5">
        <div class="card bg-secondary p-4">
            <h3 class="mb-3">Join Chatroom: <strong><?= htmlspecialchars($chatroom_name) ?></strong></h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <?php if (!empty($chatroom_password)): ?>
                    <div class="mb-3">
                        <label class="form-label">Chatroom Password</label>
                        <input type="password" class="form-control" name="password" required />
                    </div>
                <?php else: ?>
                    <p>This chatroom does not require a password.</p>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary">Join Chat</button>
            </form>
        </div>
    </div>
</body>
</html>
