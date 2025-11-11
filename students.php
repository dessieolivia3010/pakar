<?php
require 'config.php';
if (!isset($_SESSION['admin_id'])) header('Location: index.php');

// TAMBAH SISWA
if (isset($_POST['action']) && $_POST['action']=='add') {
  $nisn=$mysqli->real_escape_string($_POST['nisn']);
  $name=$mysqli->real_escape_string($_POST['name']);
  $gender=$mysqli->real_escape_string($_POST['gender']);
  $dob=$mysqli->real_escape_string($_POST['dob']);
  $address=$mysqli->real_escape_string($_POST['address']);
  $school=$mysqli->real_escape_string($_POST['school']);

  // Cek apakah NISN sudah ada di database
  $check = $mysqli->query("SELECT id FROM students WHERE nisn='$nisn'");
  if ($check && $check->num_rows > 0) {
    header('Location: students.php?msg=exists');
    exit;
  }

  // Jika belum ada, lanjut simpan
  $mysqli->query("INSERT INTO students (nisn,name,gender,dob,address,school,created_at)
                  VALUES ('$nisn','$name','$gender','$dob','$address','$school',NOW())");
  header('Location: students.php'); 
  exit;
}


// HAPUS SISWA 
if (isset($_GET['delete'])) {
  $id=intval($_GET['delete']);
  $mysqli->query("DELETE FROM students WHERE id=$id");
  header('Location: students.php?deleted=1'); exit;
}

// EDIT SISWA 
if (isset($_POST['action']) && $_POST['action']=='edit') {
  $id=intval($_POST['id']);
  $nisn=$mysqli->real_escape_string($_POST['nisn']);
  $name=$mysqli->real_escape_string($_POST['name']);
  $gender=$mysqli->real_escape_string($_POST['gender']);
  $dob=$mysqli->real_escape_string($_POST['dob']);
  $address=$mysqli->real_escape_string($_POST['address']);
  $school=$mysqli->real_escape_string($_POST['school']);
  $mysqli->query("UPDATE students SET nisn='$nisn',name='$name',gender='$gender',dob='$dob',
                   address='$address',school='$school' WHERE id=$id");
  header('Location: students.php'); exit;
}

$q=$mysqli->query("SELECT * FROM students ORDER BY id DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data Siswa</title>

<style>
body {
  margin:0;
  font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;
  background:#f8fafc;
  color:#333;
}
/* ===== NAVBAR ===== */
.nav {
  position:sticky;
  top:0;
  background: #1e293b;
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:12px 20px;
  z-index:1100;
  box-shadow:0 2px 8px rgba(0,0,0,0.2);
}
.menu-toggle {
  font-size:1.8em;
  background:none;
  border:none;
  color:#fff;
  cursor:pointer;
  transition:transform 0.2s;
}
.menu-toggle:hover{transform:scale(1.1);}
.brand{font-size:1.1em;font-weight:600;}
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
  position:fixed;
  top:0;
  left:-260px;
  width:170px;
  height:100vh;
  background: #0f172a;
  display:flex;
  flex-direction:column;
  padding-top:70px;
  transition:left 0.3s ease;
  box-shadow:2px 0 10px rgba(0,0,0,0.3);
  z-index:999;
}
.side-menu.show{left:0;}
.side-menu a {
  color: #cbd5e1;
  text-decoration:none;
  padding:14px 20px;
  display:flex;
  align-items:center;
  gap:10px;
  transition:background 0.2s,color 0.2s;
  font-size:0.95em;
}
.side-menu a:hover{background: #334155;color:#fff;}
.side-menu a.logout{
  margin-top:auto;background: #dc2626;color:#fff;
}
.side-menu a.logout:hover{background:#b91c1c;}
body.menu-open::before {
  content:"";
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.45);
  z-index:900;
}
.main {
  padding: 25px;
  max-width: 1000px;
  margin: 25px auto;
  background: #fff;
  border-radius:10px;
  box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
.main h2{margin:0;color: #1e293b;text-align:left;}
.btn-small {
  background: #2563eb;
  color: #fff;
  border:none;
  padding:8px 14px;
  border-radius:6px;
  cursor:pointer;
  font-size:0.9em;
  transition:background 0.2s;
  margin-top:10px;
}
.btn-small:hover{background: #1d4ed8;}
.table {
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
  text-align:center;
}
.table th,.table td {
  border:1px solid #e2e8f0;
  padding:10px;
  text-align:center;
  vertical-align:middle;
}
.table th{
  background: #f1f5f9;
  font-weight:600;
  color: #1e293b;
}
.table tr:nth-child(even){background: #f9fafb;}
.table a.delete-btn {
  color: #dc2626;
  border:1px solid #dc2626;
  border-radius:5px;
  padding:4px 10px;
  text-decoration:none;
  font-size:0.9em;
  transition:0.2s;
}
.table a.delete-btn:hover {
  background: #dc2626;
  color: #fff;
}
.table a.edit-btn {
  color: #ca8a04;
  border:1px solid #ca8a04;
  border-radius:5px;
  padding:4px 10px;
  text-decoration:none;
  font-size:0.9em;
  transition:0.2s;
  margin-right:6px;
}
.table a.edit-btn:hover {
  background: #ca8a04;
  color: #fff;
}
.table td.aksi {width:140px;}
.modal {
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.4);
  display:flex;
  justify-content:center;
  align-items:center;
  z-index:2000;
}
.modal form {
  background:#fff;
  padding:20px;
  border-radius:10px;
  width:90%;
  max-width:400px;
  box-shadow:0 4px 12px rgba(0,0,0,0.2);
  display:flex;
  flex-direction:column;
  gap:10px;
}
.modal label{font-weight:500;}
.modal input,.modal select,.modal textarea {
  padding:8px;
  border:1px solid #d1d5db;
  border-radius:6px;
  font-size:0.95em;
}
.modal textarea{resize:vertical;}
@media(max-width:768px){.main{margin:10px;padding:15px;}}

/* ===== MODAL BUBBLE ===== */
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
.logout-content h3 {margin-top:0;color: #1e293b;}
.logout-content p {color: #475569;margin:10px 0 20px;font-size:0.95em;}
.logout-actions {display:flex;justify-content:center;gap:15px;}
.logout-actions button {
  padding:8px 16px;border:none;border-radius:6px;cursor:pointer;
  font-weight:500;font-size:0.9em;
}
#cancelLogout,#cancelDelete{background: #e2e8f0;color:#1e293b;}
#confirmLogout,#confirmDelete{background: #dc2626;color:white;}
#confirmLogout:hover,#confirmDelete:hover{background: #b91c1c;}
#cancelLogout:hover,#cancelDelete:hover{background: #cbd5e1;}
@keyframes fadeIn {from{opacity:0;}to{opacity:1;}}
@keyframes popUp {from{transform:scale(0.9);opacity:0;}to{transform:scale(1);opacity:1;}}

/* ===== NOTIF BUBBLE NISN ===== */
#nisnNotif {
  display: none;
  opacity: 0;
  position:fixed;
  top:80px;
  left: 50%;
  transform: translateX(-50%);
  background:#dc2626;
  color:white;
  padding:14px 18px;
  border-radius:10px;
  box-shadow:0 4px 10px rgba(0,0,0,0.2);
  z-index:3000;
  font-size:0.9em;
}
@keyframes notifIn {
  from{opacity:0;transform:translateY(-8px);}
  to{opacity:1;transform:translateY(0);}
}
</style>
<script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
  <!-- ===== NOTIF NISN ===== -->
  <div id="nisnNotif">NISN sudah terdaftar! Silakan masukkan NISN lain.</div>

  <div class="nav">
    <button class="menu-toggle" id="menuToggle"><i data-feather="menu"></i></button>
    <div class="brand">Sistem Pakar-IQ</div>
    <a href="#" class="logout-nav" id="logoutBtn"><i data-feather="log-out"></i></a>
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

  <!-- ===== BUBBLE DELETE ===== -->
  <div id="deleteModal" class="logout-modal">
    <div class="logout-content">
      <h3>Hapus Siswa</h3>
      <p>Hapus data siswa ini?</p>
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
    <h2>Data Siswa</h2>
    <button onclick="document.getElementById('addform').style.display='flex'" class="btn-small">Tambah Siswa</button>

    <table class="table">
      <tr>
        <th>NISN</th><th>Nama</th><th>JK</th><th>Alamat</th><th>Asal Sekolah</th><th class="aksi">Aksi</th>
      </tr>
      <?php while($r=$q->fetch_assoc()): ?>
      <tr>
        <td><?=$r['nisn']?></td>
        <td><?=$r['name']?></td>
        <td><?=$r['gender']?></td>
        <td><?=$r['address']?></td>
        <td><?=$r['school']?></td>
        <td class="aksi">
          <a href="#" class="edit-btn" onclick='openEdit(<?=json_encode($r)?>)'>Edit</a>
          <a href="#" class="delete-btn" onclick="openDelete(<?=$r['id']?>)">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>

    <!-- ===== FORM TAMBAH ===== -->
    <div id="addform" class="modal" style="display:none;">
      <form method="post" action="students.php">
        <input type="hidden" name="action" value="add">
        <label>NISN</label><input name="nisn" required>
        <label>Nama Lengkap</label><input name="name" required>
        <label>Jenis Kelamin</label>
        <select name="gender"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
        <label>Tanggal Lahir</label><input type="date" name="dob" required>
        <label>Alamat</label><textarea name="address"></textarea>
        <label>Asal Sekolah</label><input name="school">
        <button type="submit" class="btn-small">Simpan</button>
        <button type="button" onclick="document.getElementById('addform').style.display='none'" class="btn-small" style="background:#9ca3af;">Batal</button>
      </form>
    </div>

    <!-- ===== FORM EDIT ===== -->
    <div id="editform" class="modal" style="display:none;">
      <form method="post" action="students.php">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="edit_id">
        <label>NISN</label><input name="nisn" id="edit_nisn" required>
        <label>Nama Lengkap</label><input name="name" id="edit_name" required>
        <label>Jenis Kelamin</label>
        <select name="gender" id="edit_gender"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
        <label>Tanggal Lahir</label><input type="date" name="dob" id="edit_dob" required>
        <label>Alamat</label><textarea name="address" id="edit_address"></textarea>
        <label>Asal Sekolah</label><input name="school" id="edit_school">
        <button type="submit" class="btn-small" style="background: #2563eb;">Update</button>
        <button type="button" onclick="document.getElementById('editform').style.display='none'" class="btn-small" style="background:#9ca3af;">Batal</button>
      </form>
    </div>
  </div>

<script>
feather.replace();
const toggle=document.getElementById('menuToggle');
const sideMenu=document.getElementById('sideMenu');
toggle.addEventListener('click',()=>{
  sideMenu.classList.toggle('show');
  document.body.classList.toggle('menu-open');
});
document.addEventListener('click',(e)=>{
  if(sideMenu.classList.contains('show')&&!sideMenu.contains(e.target)&&!toggle.contains(e.target)){
    sideMenu.classList.remove('show');
    document.body.classList.remove('menu-open');
  }
});
function openEdit(data){
  document.getElementById('editform').style.display='flex';
  document.getElementById('edit_id').value=data.id;
  document.getElementById('edit_nisn').value=data.nisn;
  document.getElementById('edit_name').value=data.name;
  document.getElementById('edit_gender').value=data.gender;
  document.getElementById('edit_dob').value=data.dob;
  document.getElementById('edit_address').value=data.address;
  document.getElementById('edit_school').value=data.school;
}

// === Logout Modal ===
const logoutBtn=document.getElementById('logoutBtn');
const logoutModal=document.getElementById('logoutModal');
const cancelLogout=document.getElementById('cancelLogout');
const confirmLogout=document.getElementById('confirmLogout');
logoutBtn.addEventListener('click',(e)=>{e.preventDefault();logoutModal.style.display='flex';});
cancelLogout.addEventListener('click',()=>{logoutModal.style.display='none';});
confirmLogout.addEventListener('click',()=>{window.location.href='logout.php';});
window.addEventListener('click',(e)=>{if(e.target===logoutModal)logoutModal.style.display='none';});

// === Delete Modal ===
let deleteId=null;
const deleteModal=document.getElementById('deleteModal');
const cancelDelete=document.getElementById('cancelDelete');
const confirmDelete=document.getElementById('confirmDelete');
function openDelete(id){
  deleteId=id;
  deleteModal.style.display='flex';
}
cancelDelete.addEventListener('click',()=>{deleteModal.style.display='none';deleteId=null;});
confirmDelete.addEventListener('click',()=>{if(deleteId) window.location.href='students.php?delete='+deleteId;});
window.addEventListener('click',(e)=>{if(e.target===deleteModal)deleteModal.style.display='none';});

// === Notif NISN ===
if (window.location.search.includes('msg=exists')) {
  const notif=document.getElementById('nisnNotif');
  notif.style.display='block';
  notif.style.opacity='1';
  notif.style.transition='opacity 0.5s ease';
  
  // Sembunyikan setelah 3 detik
  setTimeout(()=>{
    notif.style.opacity='0';
    setTimeout(()=>{
      notif.style.display='none';
      // Hapus parameter msg dari URL agar tidak muncul lagi
      const url=new URL(window.location);
      url.searchParams.delete('msg');
      window.history.replaceState({}, document.title, url);
    },500);
  },3000);
}
</script>
</body>
</html>
