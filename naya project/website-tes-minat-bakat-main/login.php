<?php
session_start();
include "koneksi.php"; // pastikan $koneksi (mysqli) tersedia

if (isset($_SESSION['nama']) && isset($_SESSION['role'])) {
    // bisa disesuaikan: kalau mau beda dashboard per role
    if ($_SESSION['role'] == 'siswa') {
        header("Location: siswa/dashboard.php");
        exit();
    } else {
        header("Location: admin/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Siswa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #0C2B4E 0%, #1A3D64 50%, #1D546C 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .box {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.3);
      width: 350px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, #1e3a8a, #F4F4F4);
    }
    h2 {
      color: #1e3a8a;
      margin-bottom: 30px;
      font-size: 28px;
      font-weight: bold;
    }
    input {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 2px solid #e5e7eb;
      font-size: 16px;
      transition: border-color 0.3s;
    }
    input:focus {
      outline: none;
      border-color: #1D546C;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    button {
      background: linear-gradient(135deg, #1e3a8a, #1D546C);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      font-weight: bold;
      margin-top: 20px;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(30, 58, 138, 0.4);
    }
    p {
      margin-top: 20px;
      color: #6b7280;
    }
    a {
      color: #1D546C;
      text-decoration: none;
      font-weight: bold;
    }
    a:hover {
      text-decoration: underline;
    }
    .error {
      background: #fee2e2;
      color: #dc2626;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 20px;
      border: 1px solid #fecaca;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Login Siswa</h2>
    <?php if (isset($_SESSION['error'])): ?>
      <div class="error">
        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>
   <form action="proses_login.php" method="POST">
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit" name="login">Masuk</button>
</form>

<p style="margin-top:10px;">
  Belum punya akun? <a href="register.php">Daftar di sini</a>
</p>

  </div>
</body>
</html>
