<?php
require 'config.php';
$err=''; $ok='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = $mysqli->real_escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $full = $mysqli->real_escape_string($_POST['full_name'] ?? '');
    $email = $mysqli->real_escape_string($_POST['email'] ?? '');
    if (empty($username) || empty($password) || empty($confirm)) $err='Isi semua kolom yang diperlukan.';
    elseif ($password !== $confirm) $err='Password dan konfirmasi tidak sama.';
    else {
        $q = $mysqli->query("SELECT id FROM admins WHERE username='$username' LIMIT 1");
        if ($q && $q->num_rows) $err='Username sudah dipakai.';
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $mysqli->query("INSERT INTO admins (username,password,full_name,email,created_at) VALUES ('$username','$hash','$full','$email',NOW())");
            $ok='Registrasi berhasil. Silakan <a href="index.php">login</a>.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar Admin - SPK Penerimaan Siswa Baru</title>
<style>
    /* ====== GLOBAL STYLE ====== */
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        transition: all 0.2s ease;
    }
    body {
        margin: 0;
        height: 100vh;
        background: linear-gradient(135deg, #0b1d4a, #153b75);
        display: flex;
        justify-content: center;
        align-items: center;
        color: #0b1d4a;
    }
    .card-large {
        background: #fff;
        border-radius: 25px;
        padding: 40px 35px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }
    h1.welcome {
        text-align: center;
        color: #0b1d4a;
        font-weight: 700;
        margin-bottom: 25px;
        letter-spacing: 1px;
    }
    .lbl {
        display: block;
        margin-top: 15px;
        font-size: 0.95rem;
        color: #0b1d4a;
        font-weight: 500;
    }
    input {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-top: 5px;
        font-size: 0.95rem;
        outline: none;
    }
    input:focus {
        border-color: #153b75;
        box-shadow: 0 0 4px rgba(21,59,117,0.3);
    }
    .btn-pill {
        width: 100%;
        margin-top: 25px;
        padding: 12px;
        border: none;
        border-radius: 30px;
        background: linear-gradient(90deg,#153b75,#0b1d4a);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        font-size: 1rem;
    }
    .btn-pill:hover {
        background: linear-gradient(90deg,#0b1d4a,#153b75);
        transform: scale(1.03);
    }
    .muted {
        text-align: center;
        margin-top: 20px;
        color: #666;
        font-size: 0.9rem;
    }
    .muted a {
        color: #0b1d4a;
        text-decoration: none;
        font-weight: 600;
    }
    .muted a:hover {
        text-decoration: underline;
    }
    .alert {
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }
    .alert.error {
        background: #ffe6e6;
        color: #b10000;
        border: 1px solid #ffb3b3;
    }
    .alert.success {
        background: #e6ffea;
        color: #007a33;
        border: 1px solid #a8ffbf;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width:480px) {
        .card-large {
            padding: 30px 25px;
        }
        h1.welcome {
            font-size: 1.5rem;
        }
    }
</style>
</head>
<body>
  <div class="card-large">
    <h1 class="welcome">Daftar Admin</h1>
    <?php if($err): ?><div class="alert error"><?=$err?></div><?php endif; ?>
    <?php if($ok): ?><div class="alert success"><?=$ok?></div><?php endif; ?>

    <form method="post" action="">
        <label class="lbl">Username</label>
        <input name="username" placeholder="Masukkan username" required>

        <label class="lbl">Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <label class="lbl">Konfirmasi Password</label>
        <input type="password" name="confirm" placeholder="Ulangi password" required>

        <label class="lbl">Nama Lengkap</label>
        <input name="full_name" placeholder="Nama lengkap">

        <label class="lbl">Email</label>
        <input name="email" type="email" placeholder="Email aktif">

        <button class="btn-pill" type="submit">Daftar</button>
    </form>
    <p class="muted">Sudah punya akun? <a href="index.php">Login</a></p>
  </div>
</body>
</html>
