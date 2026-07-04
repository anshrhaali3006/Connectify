<button class="sidebar-toggle-btn d-md-none" onclick="toggleSidebar()">
  ☰ 
</button>

<!-- 🟣 Sidebar -->
<div class="sidebar">
  <h2>Connectify</h2>

  <a href="dashboard.php" class="nav-link"><i class="fas fa-chart-bar"></i> Dashboard</a>

  <p class="text-muted mt-3 mb-1" style="padding-left: 12px; font-size: 13px;">Chats</p>
  <a href="chatsarea.php" class="nav-link"><i class="fas fa-comments"></i> Your Chats</a>

  <a href="createchat.php" class="nav-link"><i class="fas fa-plus"></i> Create Chat</a>
  <a href="join-chat.php" class="nav-link"><i class="fas fa-link"></i> Join Chat</a>
  <a href="setting.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>

  <a href="#" class="nav-link" onclick="confirmLogout(event)">
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>
</div>

<!-- 🔵 Sidebar Styles -->
<style>
  .sidebar-toggle {
  position: absolute;
  top: 15px;
  left: 15px;
  font-size: 26px;
  cursor: pointer;
  z-index: 1001;
  background-color: transparent;
  border: none;
  color: white;
}

/* Push heading down on mobile to avoid overlap */
@media (max-width: 768px) {
  .page-heading {
    padding-top: 50px;
  }
}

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

  /* Toggle Button */
  .sidebar-toggle-btn {
    display: none;
  }

  @media (max-width: 768px) {
    .sidebar {
      position: fixed;
      top: 0;
      left: -260px;
      height: 100%;
      z-index: 1000;
      transition: left 0.3s ease;
    }

    .sidebar.expanded {
      left: 0;
    }

    .sidebar-toggle-btn {
      display: block;
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1100;
      background: #00ffee;
      border: none;
      color: black;
      padding: 10px 15px;
      border-radius: 10px;
      font-weight: bold;
      cursor: pointer;
    }

    .main {
      padding: 20px;
      margin-left: 0;
    }
  }
</style>

<!-- 🧠 JS for Sidebar Toggle -->
<script>
  function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('expanded');
  }
</script>

<!-- ⚠️ SweetAlert2 Logout Confirmation -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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
