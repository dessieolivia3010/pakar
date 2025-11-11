<?php
require 'config.php';
if (!isset($_SESSION['admin_id'])) header('Location: index.php');

// Ambil semua aturan DS
$rules = $mysqli->query("SELECT * FROM ds_rules ORDER BY belief DESC");

// Ambil semua siswa & nilai IQ mereka (tanpa nilai rata-rata)
$students = $mysqli->query("
    SELECT s.nisn, s.name, i.iq_score
    FROM students s
    JOIN iq i ON i.nisn = s.nisn
");

// Kosongkan hasil lama (opsional, jika ingin hasil selalu terbaru)
$mysqli->query("DELETE FROM results");

// Proses seleksi setiap siswa
while ($s = $students->fetch_assoc()) {
    $kesimpulan = 'Ditolak';
    $belief = 0;

    // Cek aturan mana yang cocok berdasarkan IQ saja
    foreach ($rules as $r) {
        if ($s['iq_score'] >= $r['min_iq'] && $s['iq_score'] <= $r['max_iq']) {
            $kesimpulan = $r['conclusion'];
            $belief = $r['belief'];
            break; // ambil aturan pertama yang cocok
        }
    }

    // Simpan hasil ke tabel results
    $status = ($kesimpulan == 'Diterima') ? 'accepted' : 'rejected';
    $stmt = $mysqli->prepare("INSERT INTO results (nisn, belief, status, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sds", $s['nisn'], $belief, $status);
    $stmt->execute();
}

header('Location: results.php');
exit;
?>
