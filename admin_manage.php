<?php
require 'config.php';
if (!isset($_SESSION['admin_id'])) header('Location: index.php');

if (isset($_POST['action']) && $_POST['action']=='add') {
    $username=$mysqli->real_escape_string($_POST['username']);
    $password=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full=$mysqli->real_escape_string($_POST['full_name']);
    $email=$mysqli->real_escape_string($_POST['email']);
    $mysqli->query("INSERT INTO admins (username,password,full_name,email,created_at)
                    VALUES ('$username','$password','$full','$email',NOW())");
    header('Location: admin_manage.php'); exit;
}
if (isset($_GET['delete'])) {
    $id=intval($_GET['delete']);
    $mysqli->query("DELETE FROM admins WHERE id=$id");
    header('Location: admin_manage.php'); exit;
}
$q=$mysqli->query("SELECT * FROM admins ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manajemen Admin</title>
<script src="https://unpkg.com/feather-icons"></script>
<style>
body {
  margin: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f8fafc;
  color: #1e293b;
}

/* ===== NAVBAR ===== */
.nav {
  position: sticky;
  top: 0;
  background: #1e293b;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 20px;
  z-index: 1000;
  box-shadow: 0 2px 8px rgba(0,0,0,0.25);
}
.menu-toggle {
  font-size: 1.8em;
  background: none;
  border: none;
  color: #fff;
  cursor: pointer;
  transition: transform 0.2s;
}
.menu-toggle:hover { transform: scale(1.1); }
.brand { font-weight: 600; font-size: 1.1em; }

/* Tombol Logout Navbar */
.logout-nav {
  background: #dc2626;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 4px 10px;
  display: flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  font-size: 0.9em;
  transition: background 0.2s;
}
.logout-nav:hover { background: #b91c1c; }

/* ===== SIDEBAR ===== */
.side-menu {
  position: fixed;
  top: 0; left: -250px;
  width: 170px;
  height: 100vh;
  background: #0f172a;
  display: flex;
  flex-direction: column;
  padding-top: 70px;
  transition: left 0.3s ease;
  box-shadow: 2px 0 10px rgba(0,0,0,0.3);
  z-index: 999;
}
.side-menu.show { left: 0; }
.side-menu a {
  color: #cbd5e1;
  text-decoration: none;
  padding: 14px 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  transition: background 0.2s, color 0.2s;
}
.side-menu a:hover { background: #334155; color: #fff; }

/* ===== OVERLAY ===== */
body.menu-open::before {
  content: "";
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 900;
}

/* ===== MAIN ===== */
.main {
  padding: 25px;
  max-width: 1000px;
  margin: 25px auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.main h2 { margin-top: 0; color: #1e293b; text-align: left; }

/* ===== BUTTON ===== */
.btn-small {
  background: #2563eb;
  color: #fff;
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9em;
  text-decoration: none;
  display: inline-block;
  transition: background 0.2s;
}
.btn-small:hover { background: #1d4ed8; }

/* ===== TABLE ===== */
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  text-align: center;
}
.table th, .table td {
  border: 1px solid #e2e8f0;
  padding: 7px;
  font-size: 0.95em;
  color: #1e293b;
}
.table th {
  background: #f1f5f9;
  font-weight: 600;
}
.table tr:nth-child(even) { background: #f9fafb; }
.table a {
  color: #dc2626;
  border: 1px solid #dc2626;
  border-radius: 5px;
  padding: 4px 10px;
  margin-right:6px;
  text-decoration: none;
  font-size:0.9em;
  transition: 0.2s;
}
.table a:hover { background: #dc2626; color: #fff; }

/* ===== MODAL TAMBAH ADMIN ===== */
.modal {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2000;
}
.modal form {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  width: 350px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.15);
}
.modal label { font-weight: 500; }
.modal input {
  padding: 8px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  outline: none;
}
.modal input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 2px rgba(37,99,235,0.2);
}

/* ===== LOGOUT & DELETE MODAL ===== */
.logout-modal {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 2000;
  justify-content: center;
  align-items: center;
  animation: fadeIn 0.3s ease;
}
.logout-content {
  background: #fff;
  padding: 25px 30px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
  animation: popUp 0.3s ease;
  max-width: 320px;
}
.logout-content h3 { margin-top: 0; color: #1e293b; }
.logout-content p { color: #475569; margin: 10px 0 20px; font-size: 0.95em; }
.logout-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
}
.logout-actions button {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  font-size: 0.9em;
}
#cancelLogout, #cancelDelete { background: #e2e8f0; color: #1e293b; }
#confirmLogout, #confirmDelete { background: #dc2626; color: white; }
#confirmLogout:hover, #confirmDelete:hover { background: #b91c1c; }
#cancelLogout:hover, #cancelDelete:hover { background: #cbd5e1; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes popUp { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>
</head>
<body>
<div class="nav">
  <button class="menu-toggle" id="menuToggle"><i data-feather="menu"></i></button>
  <div class="brand">Sistem Pakar-IQ</div>
  <a href="#" class="logout-nav" id="logoutBtn"><i data-feather="log-out"></i></a>
</div>

<!-- Modal Logout -->
<div id="logoutModal" class="logout-modal">
  <div class="logout-content">
    <h3>Konfirmasi Logout</h3>
    <p>Apakah anda yakin ingin keluar dari sistem?</p>
    <div class="logout-actions">
      <button id="cancelLogout">Batal</button>
      <button id="confirmLogout">Keluar</button>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Hapus Admin -->
<div id="deleteModal" class="logout-modal">
  <div class="logout-content">
    <h3>Konfirmasi Hapus</h3>
    <p>Hapus admin ini?</p>
    <div class="logout-actions">
      <button id="cancelDelete">Batal</button>
      <button id="confirmDelete">Hapus</button>
    </div>
  </div>
</div>

<!-- Sidebar -->
<div class="side-menu" id="sideMenu">
  <a href="dashboard.php"><i data-feather="home"></i> Dashboard</a>
  <a href="students.php"><i data-feather="users"></i> Data Siswa</a>
  <a href="iq.php"><i data-feather="activity"></i> Data IQ</a>
  <a href="rules.php"><i data-feather="settings"></i> Aturan DS</a>
  <a href="results.php"><i data-feather="bar-chart-2"></i> Hasil Seleksi</a>
  <a href="reports.php"><i data-feather="file-text"></i> Laporan</a>
  <a href="admin_manage.php" class="active"><i data-feather="user-check"></i> Admin</a>
</div>

<!-- Main -->
<div class="main">
  <h2>Manajemen Admin</h2>
  <button onclick="document.getElementById('addform').style.display='flex'" class="btn-small">Tambah Admin</button>
  <table class="table">
    <tr><th>Username</th><th>Email</th><th>Aksi</th></tr>
    <?php while($r=$q->fetch_assoc()): ?>
    <tr>
      <td><?=$r['username']?></td>
      <td><?=$r['email']?></td>
      <td><a href="#" class="deleteBtn" data-id="<?=$r['id']?>">Hapus</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<!-- Modal Tambah Admin -->
<div id="addform" class="modal" style="display:none;">
  <form method="post" action="admin_manage.php">
    <input type="hidden" name="action" value="add">
    <label>Username</label>
    <input name="username" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <label>Email</label>
    <input name="email" type="email">
    <button type="submit" class="btn-small">Simpan</button>
    <button type="button" onclick="document.getElementById('addform').style.display='none'" class="btn-small" style="background:#64748b;">Batal</button>
  </form>
</div>

<script>
feather.replace();

// === Sidebar ===
const toggle = document.getElementById('menuToggle');
const sideMenu = document.getElementById('sideMenu');
toggle.addEventListener('click', () => {
  sideMenu.classList.toggle('show');
  document.body.classList.toggle('menu-open');
});
document.addEventListener('click', (e) => {
  if (sideMenu.classList.contains('show') && !sideMenu.contains(e.target) && !toggle.contains(e.target)) {
    sideMenu.classList.remove('show');
    document.body.classList.remove('menu-open');
  }
});

// === Logout Modal ===
const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');
const cancelLogout = document.getElementById('cancelLogout');
const confirmLogout = document.getElementById('confirmLogout');
logoutBtn.addEventListener('click', (e) => {
  e.preventDefault();
  logoutModal.style.display = 'flex';
});
cancelLogout.addEventListener('click', () => logoutModal.style.display = 'none');
confirmLogout.addEventListener('click', () => window.location.href = 'logout.php');
window.addEventListener('click', (e) => {
  if (e.target === logoutModal) logoutModal.style.display = 'none';
});

// === Delete Admin Modal ===
const deleteModal = document.getElementById('deleteModal');
const cancelDelete = document.getElementById('cancelDelete');
const confirmDelete = document.getElementById('confirmDelete');
let deleteId = null;

document.querySelectorAll('.deleteBtn').forEach(btn => {
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    deleteId = btn.getAttribute('data-id');
    deleteModal.style.display = 'flex';
  });
});
cancelDelete.addEventListener('click', () => deleteModal.style.display = 'none');
confirmDelete.addEventListener('click', () => {
  if (deleteId) {
    window.location.href = 'admin_manage.php?delete=' + deleteId;
  }
});
window.addEventListener('click', (e) => {
  if (e.target === deleteModal) deleteModal.style.display = 'none';
});
</script>
</body>
</html>