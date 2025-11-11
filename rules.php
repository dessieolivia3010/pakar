<?php 
require 'config.php';
if (!isset($_SESSION['admin_id'])) header('Location: index.php');

// Ambil semua aturan dari database
$q = $mysqli->query("SELECT * FROM ds_rules ORDER BY min_iq ASC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Aturan Dempster-Shafer</title>
<script src="https://unpkg.com/feather-icons"></script>

<style>
  body {
    margin: 0;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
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
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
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
  .brand { font-size: 1.1em; font-weight: 600; }

  /* 🔹 Tambahan: Tombol Logout di Navbar */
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
.logout-nav:hover {
  background: #b91c1c;
}

  /* ===== SIDEBAR ===== */
  .side-menu {
    position: fixed;
    top: 0;
    left: -260px;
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
    font-size: 0.95em;
  }
  .side-menu a:hover { background: #334155; color: #fff; }
  .side-menu a.logout {
    color: #f87171;
    margin-top: auto;
  }
  .side-menu a.logout:hover {
    background: #b91c1c;
    color: #fff;
  }

  /* ===== OVERLAY BLUR ===== */
  body.menu-open::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 900;
  }

  /* ===== MAIN ===== */
  .main {
    padding: 25px;
    max-width: 900px;
    margin: 25px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  }
  .main h2 {
    margin-top: 0;
    color: #1e293b;
  }

  /* ===== TABLE ===== */
  .table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
  }
  .table th, .table td {
    border: 1px solid #e2e8f0;
    padding: 10px;
    text-align: center;
    vertical-align: middle;
  }
  .table th {
    background: #f1f5f9;
    font-weight: 600;
    color: #1e293b;
  }
  .table tr:nth-child(even) { background: #f9fafb; }
  /* ===== MODAL LOGOUT ===== */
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
.logout-content h3 {
  margin-top: 0;
  color: #1e293b;
}
.logout-content p {
  color: #475569;
  margin: 10px 0 20px;
  font-size: 0.95em;
}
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
#cancelLogout {
  background: #e2e8f0;
  color: #1e293b;
}
#confirmLogout {
  background: #dc2626;
  color: white;
}
#confirmLogout:hover { background: #b91c1c; }
#cancelLogout:hover { background: #cbd5e1; }

@keyframes fadeIn {
  from { opacity: 0; } to { opacity: 1; }
}
@keyframes popUp {
  from { transform: scale(0.9); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>
</head>

<body>
  <!-- NAVBAR -->
  <div class="nav">
    <button class="menu-toggle" id="menuToggle"><i data-feather="menu"></i></button>
    <div class="brand">Sistem Pakar-IQ</div>
    <a href="#" class="logout-nav" id="logoutBtn">
  <i data-feather="log-out"></i>
</a>
  </div>

  <!-- ===== BUBBLE LOGOUT CONFIRM ===== -->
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

  <!-- SIDEBAR -->
  <div class="side-menu" id="sideMenu">
    <a href="dashboard.php"><i data-feather="home"></i> Dashboard</a>
    <a href="students.php"><i data-feather="users"></i> Data Siswa</a>
    <a href="iq.php"><i data-feather="activity"></i> Data IQ</a>
    <a href="rules.php"><i data-feather="settings"></i> Aturan DS</a>
    <a href="results.php"><i data-feather="bar-chart-2"></i> Hasil Seleksi</a>
    <a href="reports.php"><i data-feather="file-text"></i> Laporan</a>
    <a href="admin_manage.php"><i data-feather="user-check"></i> Admin</a>
  </div>

  <!-- MAIN -->
  <div class="main">
    <h2>Aturan Dempster-Shafer</h2>
    <p style="color:#64748b;">Daftar aturan keputusan berdasarkan IQ. Semua data diambil dari database dan tidak dapat diubah melalui aplikasi.</p>

    <table class="table">
      <tr>
        <th>No</th>
        <th>Kondisi IQ</th>
        <th>Belief (m)</th>
        <th>Kesimpulan</th>
      </tr>
      <?php 
      $no = 1; 
      while($r = $q->fetch_assoc()): 
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $r['min_iq'] ?> - <?= $r['max_iq'] ?></td>
        <td><?= $r['belief'] ?></td>
        <td><?= ucfirst($r['conclusion']) ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

<script>
feather.replace();

// === Sidebar + overlay ===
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

// Klik ikon logout → tampilkan modal bubble
logoutBtn.addEventListener('click', (e) => {
  e.preventDefault();
  logoutModal.style.display = 'flex';
});

// Klik batal → tutup modal
cancelLogout.addEventListener('click', () => {
  logoutModal.style.display = 'none';
});

// Klik konfirmasi → arahkan ke logout.php
confirmLogout.addEventListener('click', () => {
  window.location.href = 'logout.php';
});

// Klik di luar modal → tutup juga
window.addEventListener('click', (e) => {
  if (e.target === logoutModal) logoutModal.style.display = 'none';
});
</script>
</body>
</html>
