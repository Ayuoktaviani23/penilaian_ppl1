<?php
// Jangan ada spasi/enter sebelum baris ini!
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['id_user']);
$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Navbar Ayu OOP</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  * {margin:0;padding:0;box-sizing:border-box;}
  body {font-family:"Poppins","Segoe UI",sans-serif;background:#f8fafc;color:#334155;}
  .navbar {
    width:100%;background:linear-gradient(135deg,#2563eb,#1e40af);
    display:flex;justify-content:space-between;align-items:center;
    padding:12px 40px;box-shadow:0 4px 20px rgba(30,64,175,0.2);
    position:sticky;top:0;z-index:1000;
  }
  .logo-container {display:flex;align-items:center;gap:12px;}
  .logo-img {
    width:40px;height:40px;border-radius:10px;object-fit:cover;
    border:2px solid rgba(255,255,255,0.3);transition:transform 0.3s;
  }
  .logo-img:hover{transform:scale(1.05);}
  .logo-text {font-size:22px;font-weight:700;color:#fff;letter-spacing:0.5px;}
  .nav-menu {list-style:none;display:flex;align-items:center;gap:25px;}
  .nav-item {position:relative;}
  .nav-link {
    color:#e2e8f0;text-decoration:none;font-weight:500;font-size:16px;
    padding:10px 16px;border-radius:8px;transition:all 0.3s ease;
    display:flex;align-items:center;gap:8px;
  }
  .nav-link:hover {background:rgba(255,255,255,0.15);color:#fff;transform:translateY(-2px);}
  .nav-link.active {background:rgba(255,255,255,0.2);color:#ffd700;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
  .nav-link.active::after {
    content:'';position:absolute;bottom:-5px;left:50%;transform:translateX(-50%);
    width:60%;height:3px;background:#ffd700;border-radius:2px;
  }

  /* User dropdown */
  .user-dropdown {position:relative;cursor:pointer;}
  .user-btn {
    display:flex;align-items:center;gap:8px;
    color:#fff;font-weight:500;
    background:rgba(255,255,255,0.15);
    padding:6px 12px;border-radius:8px;
    transition:all 0.3s;
  }
  .user-btn:hover {background:rgba(255,255,255,0.25);}
  .user-avatar {
    width:32px;height:32px;border-radius:50%;object-fit:cover;
    border:2px solid rgba(255,255,255,0.3);
  }
  .dropdown-menu {
    position:absolute;top:120%;right:0;
    background:#fff;min-width:160px;
    border-radius:8px;box-shadow:0 6px 15px rgba(0,0,0,0.15);
    overflow:hidden;display:none;flex-direction:column;
  }
  .dropdown-menu a {
    padding:12px 16px;color:#334155;text-decoration:none;
    transition:background 0.2s;
  }
  .dropdown-menu a:hover {background:#f1f5f9;}
  .user-dropdown.active .dropdown-menu {display:flex;}

  @media(max-width:768px){
    .navbar{flex-direction:column;gap:15px;padding:12px 20px;}
    .nav-menu{flex-direction:column;width:100%;gap:10px;}
    .nav-link{width:100%;justify-content:center;}
    .nav-link.active::after{width:30%;left:35%;}
  }

.user-info {
    position: relative;
    display: inline-block;
    cursor: pointer;
}
.user-dropdown {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    min-width: 150px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    overflow: hidden;
    z-index: 1000;
}
.user-dropdown a {
    display: block;
    padding: 10px;
    color: #334155;
    text-decoration: none;
}
.user-dropdown a:hover {
    background: #f1f5f9;
}
</style>
</head>
<body>

<nav class="navbar">
  <div class="logo-container">
    <img src="../assets/logo.png" alt="Logo" class="logo-img">
    <div class="logo-text">Ayu OOP</div>
  </div>

  <ul class="nav-menu">
    <li class="nav-item">
      <a href="../home/index.php" class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">
        <i class="fas fa-home"></i> Home
      </a>
    </li>
    <li class="nav-item">
      <a href="../barang/barang.php" class="nav-link <?= $currentPage == 'barang.php' ? 'active' : '' ?>">
        <i class="fas fa-box"></i> Barang
      </a>
    </li>
    <li class="nav-item">
      <a href="../pembeli/pembeli.php" class="nav-link <?= $currentPage == 'pembeli.php' ? 'active' : '' ?>">
        <i class="fas fa-users"></i> Pembeli
      </a>
    </li>
    <li class="nav-item">
      <?php if ($isLoggedIn): ?>
        <div class="user-info" onclick="toggleDropdown()">
          <img src="../assets/user-avatar.jpg" alt="Avatar" class="user-avatar">
          <span>Halo, <?= htmlspecialchars($username) ?></span>
          <div class="user-dropdown" id="userDropdown">
            <a href="../login/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="../login/index.php" class="auth-btn">
          <i class="fas fa-sign-in-alt"></i> Login
        </a>
      <?php endif; ?>
    </li>
  </ul>
</nav>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById("userDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
}
window.onclick = function(event) {
    if (!event.target.closest('.user-info')) {
        document.getElementById("userDropdown").style.display = "none";
    }
}
</script>

</body>
</html>
