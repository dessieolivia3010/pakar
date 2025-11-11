<?php
require 'config.php';
if (!isset($_SESSION['admin_id'])) {
  header('Location: index.php');
  exit;
}

$q = $mysqli->query("
  SELECT r.*, s.name 
  FROM results r 
  LEFT JOIN students s ON s.nisn = r.nisn 
  ORDER BY r.id DESC
");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Hasil Seleksi</title>
<script src="https://unpkg.com/feather-icons"></script>
<style>
body {
  margin: 0;
  font-family: "Segoe UI", Tahoma, sans-serif;
  background: #f8fafc;
  color: #1e293b;
  transition: all 0.3s;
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
}
.logout-nav:hover { background: #b91c1c; }

/* ===== SIDEBAR ===== */
.side-menu {
  position: fixed;
  top: 0; left: -220px;
  width: 200px;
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
#overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  opacity: 0;
  visibility: hidden;
  z-index: 900;
  transition: opacity 0.3s ease, visibility 0.3s ease;
}
#overlay.show {
  opacity: 1;
  visibility: visible;
}

/* ===== MAIN ===== */
.main {
  padding: 25px;
  max-width: 1000px;
  margin: 25px auto;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* ===== KOP ===== */
.kop {
  display: flex;
  align-items: center;
  border-bottom: 3px solid #1e293b;
  padding-bottom: 10px;
  margin-bottom: 20px;
}
.kop img {
  width: 95px;
  height: 95px;
  object-fit: contain;
  margin-right: 15px;
}
.kop-text {
  text-align: center;
  flex: 1;
}
.kop-text h1 {
  font-size: 1.3em;
  margin: 0;
  font-weight: 700;
}
.kop-text h2 {
  font-size: 1.1em;
  margin: 3px 0 0;
  font-weight: 600;
}
.kop-text p {
  margin: 3px 0;
  font-size: 0.9em;
  color: #475569;
}

/* ===== TOMBOL ===== */
.btn-small {
  background: #16a34a;
  color: #fff;
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9em;
  margin-bottom: 10px;
}
.btn-small:hover { background: #15803d; }

/* ===== TABEL ===== */
.table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}
.table th, .table td {
  border: 1px solid #e2e8f0;
  padding: 12px;
  font-size: 0.95em;
  color: #1e293b;
}
.table th {
  background: #f1f5f9;
  font-weight: 600;
}
.table tr:nth-child(even) { background: #f9fafb; }
.status.accepted { color: #16a34a; font-weight: 600; }
.status.rejected { color: #dc2626; font-weight: 600; }
.status.pending { color: #64748b; font-weight: 600; }

/* ===== TANDA TANGAN ===== */
.ttd {
  margin-top: 40px;
  text-align: right;
  font-size: 0.95em;
  line-height: 1.6;
}

/* ===== LOGOUT MODAL ===== */
.logout-modal {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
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
.logout-actions { display: flex; justify-content: center; gap: 15px; }
.logout-actions button {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  font-size: 0.9em;
}
#cancelLogout { background: #e2e8f0; color: #1e293b; }
#confirmLogout { background: #dc2626; color: white; }
#confirmLogout:hover { background: #b91c1c; }
#cancelLogout:hover { background: #cbd5e1; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes popUp { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>
</head>
<body>
<!-- NAVBAR -->
<div class="nav">
  <button class="menu-toggle" id="menuToggle"><i data-feather="menu"></i></button>
  <div class="brand">Sistem Pakar-IQ</div>
  <a href="#" class="logout-nav" id="logoutBtn"><i data-feather="log-out"></i></a>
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

<div id="overlay"></div>

<!-- LOGOUT MODAL -->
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

<!-- MAIN -->
<div class="main" id="laporan">
  <div class="kop">
    <img src="logo_school.png" alt="Logo Sekolah">
    <div class="kop-text">
      <h1>SISTEM PAKAR PENERIMAAN SISWA BARU BERDASARKAN IQ</h1>
      <h2>SMP NEGERI 1 XXXX</h2>
      <p>Jl.xxx Pang No.2 Langir Kab.Kepulauan Anambas 29997.B1</p>
      <p>TLP : 0822xx, Email: @smpn1xxx.sch.id</p>
    </div>
  </div>

  <button onclick="cetakPDF()" class="btn-small">Cetak PDF</button>

  <table class="table">
    <tr><th>NISN</th><th>Nama</th><th>Belief</th><th>Status</th></tr>
    <?php while($r = $q->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($r['nisn']) ?></td>
      <td><?= htmlspecialchars($r['name']) ?></td>
      <td><?= round($r['belief'], 4) ?></td>
      <td>
        <?php
          $status = strtolower(trim($r['status']));
          if ($status == 'diterima' || $status == 'accepted') {
            echo '<span class="status accepted">Diterima</span>';
          } elseif ($status == 'ditolak' || $status == 'rejected') {
            echo '<span class="status rejected">Ditolak</span>';
          } else {
            echo '<span class="status pending">Belum Diproses</span>';
          }
        ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <div class="ttd">
    Jakarta, 30 Oktober 2025<br><br><br><br>
    Kepala Sekolah
  </div>
</div>

<!-- SCRIPT -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  feather.replace();

  // === Toggle Sidebar ===
  const toggle = document.getElementById('menuToggle');
  const sideMenu = document.getElementById('sideMenu');
  const overlay = document.getElementById('overlay');

  toggle.onclick = () => {
    sideMenu.classList.toggle('show');
    overlay.classList.toggle('show');
  };
  overlay.onclick = () => {
    sideMenu.classList.remove('show');
    overlay.classList.remove('show');
  };

  // === Logout Modal ===
  const logoutBtn = document.getElementById('logoutBtn');
  const logoutModal = document.getElementById('logoutModal');
  const cancelLogout = document.getElementById('cancelLogout');
  const confirmLogout = document.getElementById('confirmLogout');

  logoutBtn.onclick = (e) => {
    e.preventDefault();
    logoutModal.style.display = 'flex';
  };
  cancelLogout.onclick = () => logoutModal.style.display = 'none';
  confirmLogout.onclick = () => window.location.href = 'logout.php';
  window.onclick = (e) => { if (e.target === logoutModal) logoutModal.style.display = 'none'; };

  // === Cetak PDF ===
  window.cetakPDF = function(){
    const ele = document.getElementById('laporan');
    const opt = {
      margin: 0.5,
      filename: 'laporan_hasil_seleksi.pdf',
      image: {type: 'jpeg', quality: 0.98},
      html2canvas: {scale: 2},
      jsPDF: {unit: 'in', format: 'a4', orientation: 'portrait'}
    };
    html2pdf().set(opt).from(ele).save();
  };
});
</script>
</body>
</html>