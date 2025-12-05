<?php
session_start();
include "koneksi.php"; // pastikan $koneksi (mysqli) tersedia

// tampilkan error saat development (hapus/ubah di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $_SESSION['error'] = "Email dan password wajib diisi.";
        header('Location: login.php');
        exit();
    }

    // ambil user berdasarkan email (prepared statement)
    $stmt = $koneksi->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ? LIMIT 1");
    if (!$stmt) {
        $_SESSION['error'] = "Terjadi kesalahan server (prepare).";
        header('Location: login.php');
        exit();
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $data = $result->fetch_assoc();
        $stored = $data['password']; // bisa hash atau plain

        // 1) Cek hash (ideal)
        if (password_verify($password, $stored)) {
            // apabila perlu rehash (algoritma/opsi berubah), update hash
            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $koneksi->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($upd) {
                    $upd->bind_param('si', $newHash, $data['id']);
                    $upd->execute();
                    $upd->close();
                }
            }

            // login sukses
            $_SESSION['id_siswa'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];
            if (isset($_SESSION['error'])) unset($_SESSION['error']);

            if ($data['role'] === 'siswa') {
                header('Location: siswa/dashboard.php');
                exit();
            } else {
                header('Location: admin/dashboard.php');
                exit();
            }
        }

        // 2) Jika tidak hash, cek plain-text (migrasi otomatis -> ubah jadi hash)
        elseif ($password === $stored) {
            // rehash dan update DB
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $koneksi->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($upd) {
                $upd->bind_param('si', $newHash, $data['id']);
                $upd->execute();
                $upd->close();
            }

            // set session dan redirect
            $_SESSION['id_siswa'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];
            if (isset($_SESSION['error'])) unset($_SESSION['error']);

            if ($data['role'] === 'siswa') {
                header('Location: siswa/dashboard.php');
                exit();
            } else {
                header('Location: admin/dashboard.php');
                exit();
            }
        }

        // 3) Gagal (password salah)
        else {
            $_SESSION['error'] = "Email atau password salah.";
            header('Location: login.php');
            exit();
        }
    } else {
        // user tidak ditemukan
        $_SESSION['error'] = "Email atau password salah.";
        header('Location: login.php');
        exit();
    }
} else {
    // direct access ke file -> redirect ke login
    header('Location: login.php');
    exit();
}
