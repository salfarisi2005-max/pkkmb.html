<?php
// mahasiswa.php — Halaman Mahasiswa Baru
$page_title = "Mahasiswa Baru — PKKMB-KT UNILAM 2026";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($page_title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue-deep:#003580; --blue-mid:#0057b7; --blue-light:#1a7fd4;
      --blue-pale:#e8f2fc; --white:#ffffff; --gray-soft:#f4f8fd;
      --text-dark:#0d1b2a; --text-muted:#5a7a9e;
    }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--gray-soft); color:var(--text-dark); min-height:100vh; }
    .topbar { background:linear-gradient(90deg,var(--blue-deep),var(--blue-mid)); padding:.9rem 1.5rem; display:flex; align-items:center; gap:1rem; }
    .back-btn { color:rgba(255,255,255,.8); text-decoration:none; font-size:.85rem; font-weight:600; display:flex; align-items:center; gap:.4rem; }
    .back-btn:hover { color:#fff; }
    .topbar-title { color:#fff; font-size:1rem; font-weight:700; }
    .container { max-width:640px; margin:0 auto; padding:2rem 1.5rem; }
    .page-heading { font-family:'Playfair Display',serif; font-size:clamp(1.6rem,5vw,2.2rem); font-weight:900; color:var(--blue-deep); margin-bottom:.4rem; }
    .page-sub { color:var(--text-muted); font-size:.9rem; margin-bottom:2rem; }
    .form-card { background:var(--white); border-radius:20px; padding:2rem; box-shadow:0 8px 32px rgba(0,53,128,.12); border:1px solid rgba(0,53,128,.06); }
    .form-group { margin-bottom:1.4rem; }
    label { display:block; font-size:.82rem; font-weight:600; color:var(--blue-deep); margin-bottom:.4rem; letter-spacing:.02em; }
    input, select { width:100%; padding:.85rem 1rem; border:1.5px solid #dae6f5; border-radius:12px; font-family:inherit; font-size:.9rem; color:var(--text-dark); background:#fff; transition:border .2s,box-shadow .2s; outline:none; }
    input:focus, select:focus { border-color:var(--blue-mid); box-shadow:0 0 0 3px rgba(0,87,183,.12); }
    .btn-submit { width:100%; padding:1rem; background:linear-gradient(135deg,var(--blue-deep),var(--blue-mid)); color:#fff; border:none; border-radius:14px; font-family:inherit; font-size:1rem; font-weight:700; cursor:pointer; transition:transform .18s,box-shadow .18s; box-shadow:0 4px 18px rgba(0,53,128,.25); margin-top:.5rem; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 26px rgba(0,53,128,.3); }
    @media(min-width:768px){ .container{padding:3rem 2rem;} }
  </style>
</head>
<body>
<nav class="topbar">
  <a href="index.html" class="back-btn">← Kembali</a>
  <span class="topbar-title">PKKMB-KT UNILAM 2026</span>
</nav>
<div class="container">
  <h1 class="page-heading">Daftar Mahasiswa Baru</h1>
  <p class="page-sub">Isi data diri kamu untuk bergabung dalam PKKMB-KT 2026.</p>
  <div class="form-card">
    <form method="POST" action="proses_mahasiswa.php">
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required/>
      </div>
      <div class="form-group">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" placeholder="Nomor Induk Mahasiswa" required/>
      </div>
      <div class="form-group">
        <label for="prodi">Program Studi</label>
        <select id="prodi" name="prodi" required>
          <option value="" disabled selected>Pilih Program Studi</option>
          <option>Informatika</option>
          <option>Manajemen</option>
          <option>Akuntansi</option>
          <option>Hukum</option>
          <option>Pendidikan Agama Islam</option>
        </select>
      </div>
      <div class="form-group">
        <label for="no_hp">No. WhatsApp</label>
        <input type="tel" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" required/>
      </div>
      <button type="submit" class="btn-submit">✅ Daftar Sekarang</button>
    </form>
  </div>
</div>
</body>
</html>
