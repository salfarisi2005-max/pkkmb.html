<?php
// proses_mahasiswa.php — Handler form pendaftaran mahasiswa baru

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$nama  = htmlspecialchars(trim($_POST['nama'] ?? ''));
$nim   = htmlspecialchars(trim($_POST['nim'] ?? ''));
$prodi = htmlspecialchars(trim($_POST['prodi'] ?? ''));
$no_hp = htmlspecialchars(trim($_POST['no_hp'] ?? ''));

// Validasi sederhana
$errors = [];
if (empty($nama))  $errors[] = "Nama tidak boleh kosong.";
if (empty($nim))   $errors[] = "NIM tidak boleh kosong.";
if (empty($prodi)) $errors[] = "Program studi harus dipilih.";
if (empty($no_hp)) $errors[] = "Nomor WhatsApp tidak boleh kosong.";

if (!empty($errors)) {
    echo "<script>alert('".implode('\n', $errors)."'); history.back();</script>";
    exit;
}

/*
 * TODO: Simpan ke database
 * $pdo = new PDO('mysql:host=localhost;dbname=pkkmb_db', 'user', 'pass');
 * $stmt = $pdo->prepare("INSERT INTO mahasiswa_baru (nama, nim, prodi, no_hp) VALUES (?, ?, ?, ?)");
 * $stmt->execute([$nama, $nim, $prodi, $no_hp]);
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pendaftaran Berhasil — PKKMB-KT UNILAM 2026</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:#f4f8fd;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:2rem}
    .card{background:#fff;border-radius:24px;padding:2.5rem 2rem;max-width:440px;width:100%;text-align:center;box-shadow:0 8px 32px rgba(0,53,128,.12)}
    .icon{font-size:3rem;margin-bottom:1rem}
    h1{font-size:1.5rem;font-weight:800;color:#003580;margin-bottom:.5rem}
    p{color:#5a7a9e;font-size:.9rem;margin-bottom:1.5rem}
    .data{background:#e8f2fc;border-radius:12px;padding:1rem;text-align:left;font-size:.85rem;margin-bottom:1.5rem}
    .data strong{color:#003580}
    .btn{display:inline-block;padding:.85rem 2rem;background:linear-gradient(135deg,#003580,#0057b7);color:#fff;border-radius:12px;font-weight:700;text-decoration:none;font-size:.9rem}
  </style>
</head>
<body>
<div class="card">
  <div class="icon">🎉</div>
  <h1>Pendaftaran Berhasil!</h1>
  <p>Data kamu telah kami terima. Sampai jumpa di PKKMB-KT 2026!</p>
  <div class="data">
    <p><strong>Nama:</strong> <?= $nama ?></p>
    <p><strong>NIM:</strong> <?= $nim ?></p>
    <p><strong>Prodi:</strong> <?= $prodi ?></p>
    <p><strong>No. WA:</strong> <?= $no_hp ?></p>
  </div>
  <a href="index.html" class="btn">← Kembali ke Beranda</a>
</div>
</body>
</html>
