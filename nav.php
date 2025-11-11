<!-- ===== NAVIGATION BAR ===== -->
<div class="nav">
  <div class="nav-header">
    <button class="menu-toggle" id="menuToggle">
      <i data-feather="menu"></i>
    </button>
    <div class="brand">SMP Negeri 1 Palmatak</div>
  </div>

  <div class="side-menu" id="sideMenu">
    <a href="dashboard.php"><i data-feather="home"></i> Dashboard</a>
    <a href="students.php"><i data-feather="users"></i> Data Siswa</a>
    <a href="iq.php"><i data-feather="activity"></i> Data IQ</a>
    <a href="rules.php"><i data-feather="settings"></i> Aturan DS</a>
    <a href="results.php"><i data-feather="bar-chart-2"></i> Hasil Seleksi</a>
    <a href="reports.php"><i data-feather="file-text"></i> Laporan</a>
    <a href="admin_manage.php"><i data-feather="user-check"></i> Manajemen Admin</a>
  </div>
</div>

<!-- ===== CSS ===== -->
<style>
  .nav {
    background: #1e293b;
    color: #fff;
    padding: 10px 20px;
    position: sticky;
    top: 0;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    box-shadow: 0 2px 8px rgba(0,0,0,0.25);
  }

  .nav-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .brand {
    font-size: 1.2em;
    font-weight: 600;
    color: #fff;
    letter-spacing: 0.5px;
  }

  /* Tombol garis tiga */
  .menu-toggle {
    font-size: 1.6em;
    background: none;
    border: none;
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    transition: transform 0.2s;
  }

  .menu-toggle:hover {
    transform: scale(1.1);
  }

  /* Sidebar */
  .side-menu {
    position: fixed;
    top: 0;
    left: -260px;
    width: 230px;
    height: 100vh;
    background: #0f172a;
    display: flex;
    flex-direction: column;
    padding-top: 70px;
    transition: left 0.3s ease;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
    z-index: 999;
  }

  .side-menu.show {
    left: 0;
  }

  .side-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #cbd5e1;
    text-decoration: none;
    padding: 14px 20px;
    font-size: 1em;
    transition: background 0.2s, color 0.2s;
  }

  .side-menu a:hover {
    background: #334155;
    color: #fff;
  }

  /* Tombol logout di bawah */
  .side-menu a.logout {
    margin-top: auto;
    background: #dc2626;
    color: #fff;
    border-top: 1px solid #991b1b;
  }

  .side-menu a.logout:hover {
    background: #b91c1c;
  }

  /* Overlay layar saat menu terbuka */
  body.menu-open::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 900;
  }

  @media (max-width: 768px) {
    .side-menu {
      width: 200px;
    }
    .brand {
      font-size: 1em;
    }
  }
</style>

<!-- ===== JAVASCRIPT ===== -->
<script src="https://unpkg.com/feather-icons"></script>
<script>
  feather.replace(); // aktifkan ikon Feather

  const toggle = document.getElementById('menuToggle');
  const sideMenu = document.getElementById('sideMenu');

  toggle.addEventListener('click', () => {
    sideMenu.classList.toggle('show');
    document.body.classList.toggle('menu-open');
  });

  // Tutup jika klik di luar sidebar
  document.addEventListener('click', (e) => {
    if (
      sideMenu.classList.contains('show') &&
      !sideMenu.contains(e.target) &&
      !toggle.contains(e.target)
    ) {
      sideMenu.classList.remove('show');
      document.body.classList.remove('menu-open');
    }
  });
</script>
