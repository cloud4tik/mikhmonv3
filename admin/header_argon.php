<?php
// Argon header template
// NOTE: Adjust the include paths below to match your project (sessions/auth)
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mikhmon Admin - Argon UI</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (optional) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Custom Argon-like CSS -->
  <link rel="stylesheet" href="/assets/css/argon-style.css">

  <!-- Favicon -->
  <link rel="icon" href="/assets/images/logo.svg" type="image/svg+xml">
</head>
<body>
  <div class="container-fluid app-root">
    <div class="argon-topbar">
      <div class="brand">
        <img src="/assets/images/logo.svg" alt="Logo">
        <div>
          <div style="font-weight:700">Mikhmon Admin</div>
          <div style="font-size:12px;color:var(--muted)">Argon-style UI • v3</div>
        </div>
      </div>

      <div style="display:flex;gap:10px;align-items:center;">
        <button id="argonToggleSidebar" class="btn btn-light"><i class="fa-solid fa-bars"></i></button>
        <button id="argonToggleTheme" class="btn btn-outline-secondary"><i class="fa-regular fa-moon"></i> Theme</button>
        <a href="/logout.php" class="btn btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>

    <div class="layout">
      <aside class="sidebar card-argon">
        <!-- Sidebar links: edit these to match your app routes -->
        <nav class="nav flex-column">
          <a class="nav-link" href="/admin/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
          <a class="nav-link" href="/admin/users.php"><i class="fa-solid fa-users"></i> Users</a>
          <a class="nav-link" href="/admin/logs.php"><i class="fa-solid fa-file-lines"></i> Logs</a>
          <a class="nav-link" href="/admin/settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
        </nav>
      </aside>

      <main class="content">
        <!-- Page content starts -->

admin/footer_argon.php: 
<?php
// Argon footer template - include this at the end of your page
?>
        <!-- Page content ends -->
      </main>
    </div> <!-- .layout -->
  </div> <!-- .app-root -->

  <!-- Bootstrap bundle (Popper included) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->
  <script src="/assets/js/argon-init.js"></script>
</body>
</html>