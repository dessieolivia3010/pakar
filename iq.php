<?php 
require 'config.php';
if (!isset($_SESSION['admin_id'])) header('Location: index.php');

// ==== TAMBAH DATA IQ ====
if (isset($_POST['action']) && $_POST['action']=='add') {
    $nisn = $mysqli->real_escape_string($_POST['nisn']);
    $score = intval($_POST['score']);
    if ($score < 70 || $score > 140) {
        echo "<script>alert('Nilai IQ harus antara 70 dan 140!');window.location='iq.php';</script>";
        exit;
    }
    $date = $mysqli->real_escape_string($_POST['date']);
    $mysqli->query("INSERT INTO iq_data (nisn,score,test_date,created_at) VALUES ('$nisn',$score,'$date',NOW())");
    header('Location: iq.php');
    exit;
}

// ==== EDIT DATA IQ ====
if (isset($_POST['action']) && $_POST['action']=='edit') {
    $id = intval($_POST['id']);
    $score = intval($_POST['score']);
    $date = $mysqli->real_escape_string($_POST['date']);
    if ($score < 70 || $score > 140) {
        echo "<script>alert('Nilai IQ harus antara 70 dan 140!');window.location='iq.php';</script>";
        exit;
    }
    $mysqli->query("UPDATE iq_data SET score=$score, test_date='$date' WHERE id=$id");
    header('Location: iq.php');
    exit;
}

// ==== HAPUS DATA ====
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM iq_data WHERE id=$id");
    header('Location: iq.php');
    exit;
}

// ==== AUTOCOMPLETE PENCARIAN SISWA ====
if (isset($_GET['search'])) {
    $q = $mysqli->real_escape_string($_GET['search']);
    $res = $mysqli->query("SELECT nisn, name FROM students WHERE name LIKE '%$q%' LIMIT 10");
    $data = [];
    while ($r = $res->fetch_assoc()) $data[] = $r;
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$q = $mysqli->query("SELECT i.*, s.name FROM iq_data i LEFT JOIN students s ON s.nisn=i.nisn ORDER BY i.id DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data IQ</title>
<script src="https://unpkg.com/feather-icons"></script>
<style>
  body {margin: 0; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: #f8fafc; color: #333;}
  .nav {position: sticky; top: 0; background: #1e293b; color: #fff; display: flex; align-items: center; justify-content: space-between; padding: 12px 20px; z-index: 1000; box-shadow: 0 2px 8px rgba(0,0,0,0.2);}
  .menu-toggle {font-size: 1.8em; background: none; border: none; color: #fff; cursor: pointer; transition: transform 0.2s;}
  .menu-toggle:hover {transform: scale(1.1);}
  .brand {font-size: 1.1em; font-weight: 600;}
  .logout-nav {background: #dc2626; color: #fff; border: none; border-radius: 6px; padding: 4px 10px; display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.9em; transition: background 0.2s;}
  .logout-nav:hover {background: #b91c1c;}
  .side-menu {position: fixed; top: 0; left: -260px; width: 170px; height: 100vh; background: #0f172a; display: flex; flex-direction: column; padding-top: 70px; transition: left 0.3s ease; box-shadow: 2px 0 10px rgba(0,0,0,0.3); z-index: 999;}
  .side-menu.show {left: 0;}
  .side-menu a {color: #cbd5e1; text-decoration: none; padding: 14px 20px; display: flex; align-items: center; gap: 10px; transition: background 0.2s, color 0.2s; font-size: 0.95em;}
  .side-menu a:hover {background: #334155; color: #fff;}
  body.menu-open::before {content: ""; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 900;}
  .main {padding: 25px; max-width: 1000px; margin: 25px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);}
  .main-header {display: flex; flex-direction: column; align-items: flex-start; gap: 8px; margin-bottom: 15px;}
  .main-header h2 {margin: 0; color: #1e293b;}
  .btn-small {background: #2563eb; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 0.9em; transition: background 0.2s;}
  .btn-small:hover {background: #1d4ed8;}

  /* === TABEL STYLE SAMA SEPERTI STUDENTS === */
  .table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    text-align: center;
    table-layout: fixed;
  }
  .table th, .table td {
    border: 1px solid #e2e8f0;
    padding: 10px;
    text-align: center;
    vertical-align: middle;
    word-wrap: break-word;
  }
  .table th {
    background: #f1f5f9;
    font-weight: 600;
    color: #1e293b;
  }
  .table tr:nth-child(even) {background: #f9fafb;}
  .table th:nth-child(1), .table td:nth-child(1) {width: 150px;} /* NISN */
  .table th:nth-child(2), .table td:nth-child(2) {width: 230px;} /* Nama */
  .table th:nth-child(3), .table td:nth-child(3) {width: 120px;} /* Skor */
  .table th:nth-child(4), .table td:nth-child(4) {width: 170px;} /* Tanggal Tes */
  .table th:nth-child(5), .table td:nth-child(5) {width: 160px;} /* Aksi */

  .btn-edit {
    color: #ca8a04;
    border:1px solid #ca8a04;
    border-radius:5px;
    padding:4px 10px;
    text-decoration:none;
    font-size:0.9em;
    transition:0.2s;
    margin-right:6px;
  }
  .btn-edit:hover {background: #ca8a04; color: #fff;}
  .btn-delete {
    color: #dc2626;
    border:1px solid #dc2626;
    border-radius:5px;
    padding:6px 10px;
    text-decoration:none;
    font-size:0.9em;
    transition:0.2s;
    background-color: #fff;
  }
  .btn-delete:hover {background: #dc2626; color: #fff;}
  .table td.aksi {width:160px;}

  .modal {
    position:fixed;top:0;left:0;width:100%;height:100%;
    background:rgba(0,0,0,0.4);display:flex;justify-content:center;align-items:center;
    z-index:2000;
  }
  .modal form {
    background:#fff;padding:20px;border-radius:10px;width:90%;max-width:400px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);display:flex;flex-direction:column;gap:10px;
  }
  .modal label{font-weight:500;}
  .modal input,.modal select,.modal textarea {
    padding:8px;border:1px solid #d1d5db;border-radius:6px;font-size:0.95em;
  }
  .modal textarea{resize:vertical;}
  @media(max-width:768px){.main{margin:10px;padding:15px;}}

  .autocomplete-suggestions {position: absolute; background: #fff; border: 1px solid #d1d5db; width: 400px; max-height: 35px; overflow-y: auto; border-radius: 6px; z-index: 3000;}
  .autocomplete-suggestion {padding: 8px 10px; cursor: pointer;}
  .autocomplete-suggestion:hover {background: #e5e7eb;}

  .logout-modal {display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 2000; justify-content: center; align-items: center; animation: fadeIn 0.3s ease;}
  .logout-content {background: #fff; padding: 25px 30px; border-radius: 12px; text-align: center; box-shadow: 0 8px 24px rgba(0,0,0,0.2); animation: popUp 0.3s ease; max-width: 320px;}
  .logout-content h3 {margin-top: 0; color: #1e293b;}
  .logout-content p {color: #475569; margin: 10px 0 20px; font-size: 0.95em;}
  .logout-actions {display: flex; justify-content: center; gap: 15px;}
  .logout-actions button {padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 0.9em;}
  #cancelLogout,#cancelDelete{background: #e2e8f0;color:#1e293b;}
  #confirmLogout,#confirmDelete{background: #dc2626;color:white;}
  #confirmLogout:hover,#confirmDelete:hover{background: #b91c1c;}
  #cancelLogout:hover,#cancelDelete:hover{background: #cbd5e1;}
  @keyframes fadeIn {from {opacity: 0;} to {opacity: 1;}}
  @keyframes popUp {from {transform: scale(0.9); opacity: 0;} to {transform: scale(1); opacity: 1;}}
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

<!-- Modal Konfirmasi Hapus -->
<div id="deleteModal" class="logout-modal">
  <div class="logout-content">
    <h3>Konfirmasi Hapus</h3>
    <p>Hapus data ini?</p>
    <div class="logout-actions">
      <button id="cancelDelete">Batal</button>
      <button id="confirmDelete">Hapus</button>
    </div>
  </div>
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
  <div class="main-header">
    <h2>Data IQ</h2>
    <button onclick="openAddForm()" class="btn-small">Tambah Data IQ</button>
  </div>
  <table class="table">
    <tr><th>NISN</th><th>Nama</th><th>Skor IQ</th><th>Tanggal Tes</th><th>Aksi</th></tr>
    <?php while($r=$q->fetch_assoc()): ?>
    <tr>
      <td><?=$r['nisn']?></td>
      <td><?=$r['name']?></td>
      <td><?=$r['score']?></td>
      <td><?=$r['test_date']?></td>
      <td class="aksi">
        <a href="#" class="btn-edit" onclick="openEditForm('<?=$r['id']?>','<?=$r['score']?>','<?=$r['test_date']?>')">Edit</a>
        <button class="btn-delete" onclick="showDeleteConfirm(<?=$r['id']?>)">Hapus</button>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<!-- Modal Tambah -->
<div id="addform" class="modal" style="display:none;">
  <form method="post" action="iq.php" autocomplete="off">
    <input type="hidden" name="action" value="add">
    <label>Nama Siswa</label>
    <input type="text" id="searchStudent" placeholder="Ketik nama siswa..." required>
    <div id="studentList" class="autocomplete-suggestions"></div>
    <input type="hidden" name="nisn" id="nisn">
    <label>Skor IQ (70–140)</label>
    <input type="number" name="score" required min="70" max="140">
    <label>Tanggal Tes</label>
    <input type="date" name="date" required>
    <button type="submit" class="btn-small">Simpan</button>
    <button type="button" onclick="closeAddForm()" class="btn-small" style="background:#9ca3af;">Batal</button>
  </form>
</div>

<!-- Modal Edit -->
<div id="editform" class="modal" style="display:none;">
  <form method="post" action="iq.php">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" id="edit_id">
    <label>Skor IQ (70–140)</label>
    <input type="number" name="score" id="edit_score" required min="70" max="140">
    <label>Tanggal Tes</label>
    <input type="date" name="date" id="edit_date" required>
    <button type="submit" class="btn-small">Update</button>
    <button type="button" onclick="closeEditForm()" class="btn-small" style="background:#9ca3af;">Batal</button>
  </form>
</div>

<script>
feather.replace();

const toggle=document.getElementById('menuToggle');
const sideMenu=document.getElementById('sideMenu');
toggle.addEventListener('click',()=>{sideMenu.classList.toggle('show');document.body.classList.toggle('menu-open');});
document.addEventListener('click',e=>{if(sideMenu.classList.contains('show')&&!sideMenu.contains(e.target)&&!toggle.contains(e.target)){sideMenu.classList.remove('show');document.body.classList.remove('menu-open');}});

function openAddForm(){document.getElementById('addform').style.display='flex';}
function closeAddForm(){document.getElementById('addform').style.display='none';}
function openEditForm(id,score,date){document.getElementById('edit_id').value=id;document.getElementById('edit_score').value=score;document.getElementById('edit_date').value=date;document.getElementById('editform').style.display='flex';}
function closeEditForm(){document.getElementById('editform').style.display='none';}

// === Modal Logout ===
const logoutBtn=document.getElementById('logoutBtn');
const logoutModal=document.getElementById('logoutModal');
const cancelLogout=document.getElementById('cancelLogout');
const confirmLogout=document.getElementById('confirmLogout');
logoutBtn.addEventListener('click',e=>{e.preventDefault();logoutModal.style.display='flex';});
cancelLogout.addEventListener('click',()=>{logoutModal.style.display='none';});
confirmLogout.addEventListener('click',()=>{window.location.href='logout.php';});
window.addEventListener('click',e=>{if(e.target===logoutModal)logoutModal.style.display='none';});

// === Modal Hapus ===
let deleteId=null;
const deleteModal=document.getElementById('deleteModal');
const cancelDelete=document.getElementById('cancelDelete');
const confirmDelete=document.getElementById('confirmDelete');
function showDeleteConfirm(id){deleteId=id;deleteModal.style.display='flex';}
cancelDelete.addEventListener('click',()=>{deleteModal.style.display='none';});
confirmDelete.addEventListener('click',()=>{window.location.href='iq.php?delete='+deleteId;});

// === Autocomplete ===
document.getElementById('searchStudent').addEventListener('keyup',function(){
 let val=this.value.trim();
 let list=document.getElementById('studentList');
 if(val.length<2){list.innerHTML='';return;}
 fetch('iq.php?search='+encodeURIComponent(val))
 .then(res=>res.json())
 .then(data=>{
   list.innerHTML='';
   data.forEach(s=>{
     let div=document.createElement('div');
     div.className='autocomplete-suggestion';
     div.textContent=s.name+' - '+s.nisn;
     div.onclick=()=>{
       document.getElementById('searchStudent').value=s.name;
       document.getElementById('nisn').value=s.nisn;
       list.innerHTML='';
     };
     list.appendChild(div);
   });
 });
});
</script>
</body>
</html>
