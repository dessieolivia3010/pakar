<?php  
require 'config.php';  
if (session_status() === PHP_SESSION_NONE) session_start();  
if (!isset($_SESSION['admin_id'])) {  
    header('Location: index.php');  
    exit;  
}  
  
function get_latest_iq($mysqli, $nisn) {  
    $nisn_esc = $mysqli->real_escape_string($nisn);  
    $q = $mysqli->query("SELECT score FROM iq_data WHERE nisn='$nisn_esc' ORDER BY id DESC LIMIT 1");  
    if ($q && $r = $q->fetch_assoc()) return (float)$r['score'];  
    return null;  
}  
  
if (isset($_POST['proses'])) {  
    $students = $mysqli->query("SELECT nisn, name FROM students");  
    $check_stmt = $mysqli->prepare("SELECT id FROM results WHERE nisn=? LIMIT 1");
    $update_stmt = $mysqli->prepare("UPDATE results SET belief=?, accepted=?, raw=?, status=?, created_at=NOW() WHERE nisn=?");
    $insert_stmt = $mysqli->prepare("INSERT INTO results (nisn, belief, accepted, raw, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
  
    while ($s = $students->fetch_assoc()) {  
        $nisn = $s['nisn'];  
        $iq = get_latest_iq($mysqli, $nisn);  
        if ($iq === null) continue; // hanya siswa yang punya data IQ terbaru
  
        $rules_q = $mysqli->query("SELECT * FROM ds_rules WHERE $iq BETWEEN min_iq AND max_iq");  
        $matched_rules = [];  
        $highest_belief = 0.0;  
        $status_final = 'Ditolak';  
  
        while ($r = $rules_q->fetch_assoc()) {  
            $belief = floatval($r['belief']);  
            $conclusion = strtolower(trim($r['conclusion']));  
            $matched_rules[] = ['conclusion' => $conclusion, 'belief' => $belief];  
            if ($belief > $highest_belief) {  
                $highest_belief = $belief;  
                $status_final = ($conclusion == 'diterima' || $conclusion == 'terima') ? 'Diterima' : 'Ditolak';  
            }  
        }  
  
        if (empty($matched_rules)) {  
            $status_final = 'Ditolak';  
            $highest_belief = 0.0;  
        }  
  
        $accepted_flag = ($status_final === 'Diterima') ? 1 : 0;  
        $raw = json_encode(['iq' => $iq, 'matched_rules' => $matched_rules]);  

        // cek apakah data siswa sudah ada
        $check_stmt->bind_param("s", $nisn);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $update_stmt->bind_param("disss", $highest_belief, $accepted_flag, $raw, $status_final, $nisn);
            $update_stmt->execute();
        } else {
            $insert_stmt->bind_param("sdiss", $nisn, $highest_belief, $accepted_flag, $raw, $status_final);
            $insert_stmt->execute();
        }
    }  
    header('Location: results.php?proses=ok');  
    exit;  
}  
  
if (isset($_POST['hapus_semua_confirm'])) {  
    $mysqli->query("TRUNCATE TABLE results");  
    header('Location: results.php?hapus=ok');  
    exit;  
}  
  
$filter = "";  
if (isset($_POST['cari']) || isset($_GET['q'])) {  
    $keyword = trim($_POST['keyword'] ?? $_GET['q'] ?? '');  
    if ($keyword !== '') {  
        $keyword_esc = $mysqli->real_escape_string($keyword);  
        $filter = "WHERE r.nisn LIKE '%$keyword_esc%' OR s.name LIKE '%$keyword_esc%'";  
    }  
}  
  
$q = $mysqli->query("  
    SELECT r.*, s.name,  
           (SELECT i.score FROM iq_data i WHERE i.nisn = r.nisn ORDER BY i.id DESC LIMIT 1) AS iq_latest  
    FROM results r  
    LEFT JOIN students s ON s.nisn = r.nisn  
    $filter  
    ORDER BY iq_latest DESC  
");  
?>  
<!doctype html>  
<html lang="id">  
<head>  
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">  
<title>Hasil Seleksi - Dempster Shafer</title>  
<script src="https://unpkg.com/feather-icons"></script>  
<style>  
body {margin:0;font-family:"Segoe UI",Tahoma,sans-serif;background:#f8fafc;color:#1e293b;}  
.nav {position:sticky;top:0;background:#1e293b;color:#fff;display:flex;align-items:center;justify-content:space-between;padding:12px 20px;z-index:1100;box-shadow:0 2px 8px rgba(0,0,0,.2);}  
.menu-toggle{font-size:1.8em;background:none;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:4px;transition:transform .2s;}  
.menu-toggle:hover{transform:scale(1.1);}  
.brand{font-weight:600;font-size:1.1em;}  
.logout-nav{background:#dc2626;color:#fff;border:none;border-radius:6px;padding:4px 10px;display:flex;align-items:center;gap:6px;cursor:pointer;font-size:.9rem;transition:background .15s;position:relative;z-index:1205;}  
.logout-nav:hover{background:#b91c1c;}  
.side-menu{position:fixed;top:0;left:-260px;width:190px;height:100vh;background:#0f172a;display:flex;flex-direction:column;padding-top:70px;transition:left .28s ease;box-shadow:2px 0 10px rgba(0,0,0,.28);z-index:1002;}  
.side-menu.show{left:0;}  
.side-menu a{color:#cbd5e1;text-decoration:none;padding:12px 18px;display:flex;align-items:center;gap:10px;}  
.side-menu a:hover{background:#334155;color:#fff;}  
.close-menu{position:absolute;top:12px;right:12px;background:none;border:none;color:#fff;font-size:1.6rem;cursor:pointer;padding:6px;z-index:1003;}  
.overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.38);z-index:1000;}  
.overlay.show{display:block;}  
.main{padding:25px;max-width:1000px;margin:25px auto;background:#fff;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.05);}  
.btn-small{background: #2563eb;color: #fff;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.9rem;display:inline-flex;align-items:center;gap:8px;}  
.btn-small:hover{background: #1d4ed8;}  
.btn-danger{background:#dc2626;color:#fff;}  
.btn-danger:hover{background:#b91c1c;}  
.table{width:100%;border-collapse:collapse;margin-top:12px;}  
.table th,.table td{border:1px solid #e2e8f0;padding:10px;text-align:center;}  
.table th{background:#f1f5f9;font-weight:600;}  
.status-accepted{color:#16a34a;font-weight:600;}  
.status-rejected{color:#dc2626;font-weight:600;}  
.search-group{display:flex;justify-content:center;align-items:center;gap:10px;flex-wrap:wrap;margin-top:10px;}  
.search-group input{padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;min-width:300px;}  
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:2000;justify-content:center;align-items:center;}  
.modal-content{background:#fff;padding:22px 26px;border-radius:10px;max-width:360px;text-align:center;box-shadow:0 8px 24px rgba(0,0,0,0.15);}  
.modal-actions{display:flex;justify-content:center;gap:12px;margin-top:14px;}  
.modal-actions button{padding:8px 14px;border-radius:8px;border:none;cursor:pointer;}  
.modal-cancel{background:#e2e8f0;color:#1e293b;}  
.modal-confirm{background:#dc2626;color:#fff;}  
.modal-confirm:hover{background:#b91c1c;}  
@media(max-width:600px){.side-menu{width:220px;}.menu-toggle{font-size:1.6rem;}}  
</style>  
</head>  
<body>  
<div class="nav">  
  <button class="menu-toggle" id="menuToggle"><i data-feather="menu"></i></button>  
  <div class="brand">Sistem Pakar-IQ</div>  
  <a href="#" class="logout-nav" id="logoutBtn"><i data-feather="log-out"></i></a>  
</div>  

<!-- Modal Logout -->
<div id="logoutModal" class="modal">  
  <div class="modal-content">  
    <h3>Konfirmasi Logout</h3>  
    <p>Apakah anda yakin ingin keluar dari sistem?</p>  
    <div class="modal-actions">  
      <button class="modal-cancel" id="cancelLogout">Batal</button>  
      <button class="modal-confirm" id="confirmLogout">Keluar</button>  
    </div>  
  </div>  
</div>

<!-- Modal Hapus Semua -->
<div id="hapusModal" class="modal">  
  <div class="modal-content">  
    <h3>Konfirmasi Hapus Data</h3>  
    <p>Yakin ingin menghapus semua hasil seleksi?</p>  
    <div class="modal-actions">  
      <button class="modal-cancel" id="cancelHapus">Batal</button>  
      <form method="post" style="display:inline;">
        <button type="submit" name="hapus_semua_confirm" class="modal-confirm">Hapus</button>
      </form>
    </div>  
  </div>  
</div>  

<div class="side-menu" id="sideMenu">  
  <button class="close-menu" id="closeMenu"><i data-feather="x"></i></button>  
  <a href="dashboard.php"><i data-feather="home"></i> Dashboard</a>  
  <a href="students.php"><i data-feather="users"></i> Data Siswa</a>  
  <a href="iq.php"><i data-feather="activity"></i> Data IQ</a>  
  <a href="rules.php"><i data-feather="settings"></i> Aturan DS</a>  
  <a href="results.php"><i data-feather="bar-chart-2"></i> Hasil Seleksi</a>  
  <a href="reports.php"><i data-feather="file-text"></i> Laporan</a>  
  <a href="admin_manage.php"><i data-feather="user-check"></i> Admin</a>  
</div>  
<div class="overlay" id="overlay"></div>  

<div class="main">  
  <h2>Hasil Seleksi</h2>  
  <form method="post" style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;align-items:left;justify-content:left;">  
    <button type="submit" name="proses" class="btn-small"><i data-feather="cpu"></i> Proses Seleksi</button>  
    <button type="button" id="hapusSemuaBtn" class="btn-small btn-danger"><i data-feather="trash-2"></i> Hapus Semua</button>  
    <div class="search-group">  
      <input type="text" name="keyword" id="keyword" placeholder="Cari Berdasarkan NISN atau Nama..." value="<?=htmlspecialchars($_POST['keyword']??$_GET['q']??'')?>">  
      <button type="submit" name="cari" class="btn-small"><i data-feather="search"></i></button>  
    </div>  
  </form>  
  
  <table class="table">  
    <tr>  
      <th>NISN</th>  
      <th>Nama</th>  
      <th>IQ Terbaru</th>  
      <th>Status</th>  
      <th>Belief</th>  
      <th>Waktu</th>  
    </tr>  
    <?php while($row=$q->fetch_assoc()): ?>  
    <tr>  
      <td><?=htmlspecialchars($row['nisn'])?></td>  
      <td><?=htmlspecialchars($row['name']??'-')?></td>  
      <td><?=htmlspecialchars($row['iq_latest']??'0')?></td>  
      <td class="<?=($row['status']=='Diterima'?'status-accepted':'status-rejected')?>"><?=htmlspecialchars($row['status'])?></td>  
      <td><?=number_format((float)$row['belief'],2)?></td>  
      <td><?=htmlspecialchars($row['created_at'])?></td>  
    </tr>  
    <?php endwhile; ?>  
  </table>  
</div>  
  
<script>  
document.addEventListener('DOMContentLoaded',()=>{  
  feather.replace();  
  const toggle=document.getElementById('menuToggle');  
  const closeMenu=document.getElementById('closeMenu');  
  const sideMenu=document.getElementById('sideMenu');  
  const overlay=document.getElementById('overlay');  
  
  toggle.onclick=()=>{sideMenu.classList.toggle('show');overlay.classList.toggle('show');feather.replace();};  
  closeMenu.onclick=()=>{sideMenu.classList.remove('show');overlay.classList.remove('show');};  
  overlay.onclick=()=>{sideMenu.classList.remove('show');overlay.classList.remove('show');};  
  
  const logoutBtn=document.getElementById('logoutBtn');  
  const logoutModal=document.getElementById('logoutModal');  
  const cancelLogout=document.getElementById('cancelLogout');  
  const confirmLogout=document.getElementById('confirmLogout');  
  logoutBtn.onclick=(e)=>{e.preventDefault();logoutModal.style.display='flex';};  
  cancelLogout.onclick=()=>{logoutModal.style.display='none';};  
  confirmLogout.onclick=()=>{window.location='logout.php';};  
  
  const hapusBtn=document.getElementById('hapusSemuaBtn');
  const hapusModal=document.getElementById('hapusModal');
  const cancelHapus=document.getElementById('cancelHapus');
  hapusBtn.onclick=()=>{hapusModal.style.display='flex';};
  cancelHapus.onclick=()=>{hapusModal.style.display='none';};
  
  window.onclick=(e)=>{if(e.target===logoutModal)logoutModal.style.display='none';if(e.target===hapusModal)hapusModal.style.display='none';};

  // 🔍 Pencarian hanya refresh otomatis ketika Backspace dan kolom kosong
  const keywordInput=document.getElementById('keyword');
  keywordInput.addEventListener('keydown',(e)=>{
    if(e.key==='Backspace'){
      const currentValue = keywordInput.value;
      // tunggu sedikit agar nilai sudah terhapus dulu
      setTimeout(()=>{
        if(currentValue.length === 1 || keywordInput.value.trim() === ''){
          window.location.href='results.php';
        }
      },50);
    }
  });
});
</script>  
</body>  
</html>