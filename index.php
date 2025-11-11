<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$err = '';

if (isset($_SESSION['admin_id'])) header('Location: dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='login') {
    $username = $mysqli->real_escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        $err = 'Username dan password tidak boleh kosong.';
    } else {
        $q = $mysqli->query("SELECT * FROM admins WHERE username='$username' LIMIT 1");
        if ($q && $q->num_rows) {
            $admin = $q->fetch_assoc();
            if ((isset($admin['password']) && password_verify($password, $admin['password'])) || md5($password) === $admin['password']) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                header('Location: dashboard.php');
                exit;
            } else $err = 'Username atau password salah.';
        } else $err = 'Username atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - SPK Penerimaan Siswa Baru</title>
<style>
    /* ===== GLOBAL STYLE ===== */
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        transition: all 0.18s ease;
    }
    html, body {
        height: 100%;
        margin: 0;
    }
    body {
        background: linear-gradient(135deg, #0b1d4a, #153b75);
        color: #0b1d4a;
    }

    /* Center wrapper to ensure perfect centering on all devices */
    .center-wrap {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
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
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    /* input with icon */
    .input-icon {
        position: relative;
        margin-bottom: 14px;
    }
    .input-icon .icon {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        font-size: 1.1rem;
        color: #0b1d4a;
        opacity: 0.95;
        pointer-events: none;
    }
    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 11px 12px 11px 44px; /* left padding leaves space for icon */
        border-radius: 10px;
        border: 1px solid #d2d6dc;
        margin-top: 5px;
        font-size: 0.95rem;
        outline: none;
        background: #fff;
    }
    input::placeholder {
        color: #9aa3b2;
    }
    input:focus {
        border-color: #153b75;
        box-shadow: 0 0 6px rgba(21,59,117,0.18);
    }

    .btn-pill {
        width: 100%;
        margin-top: 20px;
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
        transform: scale(1.02);
    }

    .muted {
        text-align: center;
        margin-top: 18px;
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
        margin-bottom: 12px;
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

    /* Responsiveness */
    @media (max-width:480px) {
        .card-large {
            padding: 28px 20px;
            border-radius: 18px;
        }
        .input-icon .icon {
            left: 10px;
            font-size: 1rem;
        }
        input[type="text"], input[type="password"] {
            padding-left: 40px;
            font-size: 0.95rem;
        }
        h1.welcome {
            font-size: 1.4rem;
        }
    }
</style>
</head>
<body>
  <div class="center-wrap">
    <div class="card-large">
      <h1 class="welcome">Login Admin</h1>
      <?php if($err): ?><div class="alert error"><?=$err?></div><?php endif; ?>
      <form method="post" action="">
        <input type="hidden" name="action" value="login">
        <div class="input-icon">
          <span class="icon">👤</span>
          <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-icon">
          <span class="icon">🔒</span>
          <input type="password" name="password" placeholder="Password" required>
        </div>
        <button class="btn-pill" type="submit">Login</button>
      </form>
      <p class="muted">Belum punya akun? <a href="register.php">Daftar</a></p>
    </div>
  </div>
</body>
</html>
