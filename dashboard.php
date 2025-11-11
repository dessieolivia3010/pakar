<?php
require 'config.php';
if (!isset($_SESSION['admin_id'])) {
  header('Location: index.php');
  exit;
}

// Ambil data total siswa dan siswa diterima
$total = $mysqli->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$accepted = $mysqli->query("SELECT COUNT(*) as c FROM results WHERE status='Diterima'")->fetch_assoc()['c'];
$rejected = $mysqli->query("SELECT COUNT(*) as c FROM results WHERE status='Ditolak'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<script src="https://unpkg.com/feather-icons"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  background: #f8fafc;
  color: #1e293b;
}
.nav {
  position: sticky;
  top: 0;
  background: #1e293b;
  color: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 20px;
  z-index: 1000;
}
.menu-toggle {
  font-size: 1.8em;
  background: none;
  border: none;
  color: #fff;
  cursor: pointer;
}
.brand { font-weight: 600; font-size: 1.1em; }
.logout-nav {
  background: #dc2626;
  color: #fff;
  border-radius: 6px;
  padding: 4px 10px;
  display: flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
  cursor: pointer;
}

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
}
.side-menu a:hover { background:#334155; color:#fff; }

/* ===== MAIN CONTENT ===== */
.main { padding: 25px; max-width: 960px; margin: 25px auto; }
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
.card-sm {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow:0 2px 8px rgba(0,0,0,0.08);
  display: flex;
  align-items: center;
  gap: 12px;
}
.card-sm i { font-size: 2em; color: #2563eb; }
.card-content h3 { margin: 0 0 6px 0; font-size: 1em; color: #666; }
.card-content p { margin: 0; font-size: 1.5em; font-weight: bold; }
.accepted { color: #16a34a; }
.rejected { color: #dc2626; }
.chart-container { display: flex; flex-wrap: wrap; gap: 20px; }
.chart-box { flex:1 1 400px; background:#fff; padding:10px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08); display:flex; justify-content:center; align-items:center; }
.chart-box img { max-width: 100%; height:auto; border-radius:8px; }

/* ===== LOGOUT BUBBLE ===== */
.logout-modal {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 2000;
  justify-content: center;
  align-items: center;
}
.logout-content {
  background: #fff;
  padding: 25px 30px;
  border-radius: 12px;
  text-align: center;
  box-shadow:0 8px 24px rgba(0,0,0,0.2);
  max-width: 320px;
}
.logout-content h3 { margin-top: 0; color: #1e293b; }
.logout-content p { color: #475569; margin: 10px 0 20px 0; font-size: 0.95em; }
.logout-actions { display:flex; justify-content:center; gap:15px; }
.logout-actions button {
  padding:8px 16px;
  border:none;
  border-radius:6px;
  cursor:pointer;
  font-weight:500;
  font-size:0.9em;
}
#cancelLogout { background:#e2e8f0; color:#1e293b; }
#confirmLogout { background:#dc2626; color:white; }
#confirmLogout:hover { background:#b91c1c; }
#cancelLogout:hover { background:#cbd5e1; }
</style>
</head>
<body>
<div class="nav">
  <button class="menu-toggle" id="menuToggle"><i data-feather="menu"></i></button>
  <div class="brand">Sistem Pakar-IQ</div>
  <a class="logout-nav" id="logoutBtn"><i data-feather="log-out"></i></a>
</div>

<div class="side-menu" id="sideMenu">
  <a href="dashboard.php"><i data-feather="home"></i> Dashboard</a>
  <a href="students.php"><i data-feather="users"></i> Data Siswa</a>
  <a href="iq.php"><i data-feather="activity"></i> Data IQ</a>
  <a href="rules.php"><i data-feather="settings"></i> Aturan DS</a>
  <a href="results.php"><i data-feather="bar-chart-2"></i> Hasil Seleksi</a>
  <a href="reports.php"><i data-feather="file-text"></i> Laporan</a>
  <a href="admin_manage.php"><i data-feather="user-check"></i> Admin</a>
</div>

<div class="main">
  <h1>Dashboard</h1>
  <div class="cards">
    <div class="card-sm">
      <i data-feather="user"></i>
      <div class="card-content">
        <h3>Jumlah Siswa Terdaftar</h3>
        <center><p><?= intval($total) ?></p></center>
      </div>
    </div>
    <div class="card-sm">
      <i data-feather="check-circle"></i>
      <div class="card-content">
        <h3>Jumlah Siswa Diterima</h3>
        <center><p class="accepted"><?= intval($accepted) ?></p></center>
      </div>
    </div>
    <div class="card-sm">
      <i data-feather="x-circle"></i>
      <div class="card-content">
        <h3>Jumlah Siswa Ditolak</h3>
        <center><p class="rejected"><?= intval($rejected) ?></p></center>
      </div>
    </div>
  </div>

  <h3>Statistik Hasil Penerimaan</h3>
  <div class="chart-container">
    <div class="chart-box">
      <canvas id="statusChart"></canvas>
    </div>
    <div class="chart-box">
      <img src="dessie.jpeg" alt="Foto Sekolah">
    </div>
  </div>
</div>

<!-- ===== BUBBLE LOGOUT ===== -->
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

<script>
feather.replace();

// Sidebar toggle
const toggle = document.getElementById('menuToggle');
const sideMenu = document.getElementById('sideMenu');
toggle.addEventListener('click', () => {
  sideMenu.classList.toggle('show');
  document.body.classList.toggle('menu-open');
});

// Chart Batang
const ctx1 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx1, {
  type:'bar',
  data:{
    labels:['Terdaftar','Diterima','Ditolak'],
    datasets:[{
      label:'Jumlah Siswa',
      data:[<?= intval($total) ?>,<?= intval($accepted) ?>,<?= intval($rejected) ?>],
      backgroundColor:['#2563eb','#16a34a','#dc2626'],
      borderRadius:6
    }]
  },
  options:{
    responsive:true,
    plugins:{legend:{display:false}},
    scales:{y:{beginAtZero:true}}
  }
});

// Bubble Logout
const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');
const cancelLogout = document.getElementById('cancelLogout');
const confirmLogout = document.getElementById('confirmLogout');

logoutBtn.addEventListener('click', e => {
  e.preventDefault();
  logoutModal.style.display = 'flex';
});
cancelLogout.addEventListener('click', () => logoutModal.style.display = 'none');
confirmLogout.addEventListener('click', () => window.location.href='logout.php');
window.addEventListener('click', e => { if(e.target===logoutModal) logoutModal.style.display='none'; });
</script>
</body>
</html>