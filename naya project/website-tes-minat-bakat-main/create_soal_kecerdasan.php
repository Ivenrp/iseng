<?php
include 'koneksi.php';

// Membuat tabel soal_kecerdasan
$sql_create_table = "
CREATE TABLE IF NOT EXISTS soal_kecerdasan (
    id_soal INT AUTO_INCREMENT PRIMARY KEY,
    bagian CHAR(1) NOT NULL,
    nomor INT NOT NULL,
    pernyataan TEXT NOT NULL,
    tipe_soal ENUM('multiple_choice', 'true_false', 'essay', 'likert') DEFAULT 'likert',
    opsi_jawaban JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_bagian_nomor (bagian, nomor)
)";

if (mysqli_query($koneksi, $sql_create_table)) {
    echo "Tabel soal_kecerdasan berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel: " . mysqli_error($koneksi) . "<br>";
}

// Membuat tabel sesi_tes jika belum ada
$sql_create_sesi = "
CREATE TABLE IF NOT EXISTS sesi_tes (
    id_sesi INT AUTO_INCREMENT PRIMARY KEY,
    id_tes INT NOT NULL,
    id_siswa INT NOT NULL,
    status ENUM('started', 'finished', 'abandoned') DEFAULT 'started',
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    finished_at TIMESTAMP NULL,
    INDEX idx_id_siswa (id_siswa),
    INDEX idx_status (status)
)";

if (mysqli_query($koneksi, $sql_create_sesi)) {
    echo "Tabel sesi_tes berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel sesi_tes: " . mysqli_error($koneksi) . "<br>";
}

// Membuat tabel jawaban_kecerdasan jika belum ada
$sql_create_jawaban = "
CREATE TABLE IF NOT EXISTS jawaban_kecerdasan (
    id_jawaban INT AUTO_INCREMENT PRIMARY KEY,
    id_sesi INT NOT NULL,
    id_soal INT NOT NULL,
    skor_jawaban INT NOT NULL,
    jawaban_text TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_sesi) REFERENCES sesi_tes(id_sesi) ON DELETE CASCADE,
    FOREIGN KEY (id_soal) REFERENCES soal_kecerdasan(id_soal) ON DELETE CASCADE,
    INDEX idx_id_sesi (id_sesi),
    INDEX idx_id_soal (id_soal)
)";

if (mysqli_query($koneksi, $sql_create_jawaban)) {
    echo "Tabel jawaban_kecerdasan berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel jawaban_kecerdasan: " . mysqli_error($koneksi) . "<br>";
}

// Membuat tabel hasil_kecerdasan jika belum ada
$sql_create_hasil = "
CREATE TABLE IF NOT EXISTS hasil_kecerdasan (
    id_hasil INT AUTO_INCREMENT PRIMARY KEY,
    id_sesi INT NOT NULL,
    id_siswa INT NOT NULL,
    tanggal_tes TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    skor_A INT DEFAULT 0,
    skor_B INT DEFAULT 0,
    skor_C INT DEFAULT 0,
    skor_D INT DEFAULT 0,
    skor_E INT DEFAULT 0,
    skor_F INT DEFAULT 0,
    skor_G INT DEFAULT 0,
    skor_H INT DEFAULT 0,
    FOREIGN KEY (id_sesi) REFERENCES sesi_tes(id_sesi) ON DELETE CASCADE,
    INDEX idx_id_siswa (id_siswa),
    INDEX idx_tanggal_tes (tanggal_tes)
)";

if (mysqli_query($koneksi, $sql_create_hasil)) {
    echo "Tabel hasil_kecerdasan berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel hasil_kecerdasan: " . mysqli_error($koneksi) . "<br>";
}

// Insert contoh soal dengan berbagai tipe
$soal_data = [
    // Bagian A - Multiple Choice
    ['A', 1, 'Apa warna langit pada siang hari?', 'multiple_choice', '["Biru", "Merah", "Hijau", "Kuning"]'],
    ['A', 2, 'Berapa hasil 2 + 2?', 'multiple_choice', '["3", "4", "5", "6"]'],

    // Bagian B - True/False
    ['B', 1, 'Matahari terbit dari timur.', 'true_false', '["Benar", "Salah"]'],
    ['B', 2, 'Air mendidih pada suhu 100 derajat Celsius.', 'true_false', '["Benar", "Salah"]'],

    // Bagian C - Essay
    ['C', 1, 'Jelaskan mengapa pendidikan penting bagi masa depan.', 'essay', null],
    ['C', 2, 'Ceritakan pengalaman belajar paling berkesan Anda.', 'essay', null],

    // Bagian D - Likert Scale (seperti yang sudah ada)
    ['D', 1, 'Saya suka belajar matematika.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['D', 2, 'Saya merasa percaya diri saat presentasi.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['D', 3, 'Saya sensitif terhadap ritme dan melodi musik.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['D', 4, 'Saya suka bernyanyi atau bermain alat musik.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['D', 5, 'Saya dapat mengingat lagu dengan mudah.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],

    // Bagian A - Tambahan kompleks (Saintek oriented)
    ['A', 3, 'Saya menikmati memecahkan masalah matematika yang kompleks.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['A', 4, 'Saya merasa mudah memahami konsep logika dan alur berpikir.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['A', 5, 'Saya tertarik dengan teknologi dan inovasi.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],

    // Bagian B - Tambahan kompleks (Soshum oriented)
    ['B', 3, 'Saya suka membaca buku sastra dan menganalisis cerita.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['B', 4, 'Saya menikmati menulis esai dan artikel.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],

    // Bagian C - Tambahan kompleks (Saintek/Soshum mixed)
    ['C', 3, 'Saya mudah membayangkan objek dalam tiga dimensi.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
    ['C', 4, 'Saya suka menggambar dan mendesain.', 'likert', '["Sangat Setuju", "Setuju", "Netral", "Tidak Setuju", "Sangat Tidak Setuju"]'],
];

foreach ($soal_data as $soal) {
    $bagian = $soal[0];
    $nomor = $soal[1];
    $pernyataan = $soal[2];
    $tipe = $soal[3];
    $opsi = $soal[4] ? "'$soal[4]'" : "NULL";

    $sql_insert = "INSERT IGNORE INTO soal_kecerdasan (bagian, nomor, pernyataan, tipe_soal, opsi_jawaban)
                   VALUES ('$bagian', $nomor, '$pernyataan', '$tipe', $opsi)";

    if (mysqli_query($koneksi, $sql_insert)) {
        echo "Soal $bagian$nomor berhasil ditambahkan.<br>";
    } else {
        echo "Error menambah soal $bagian$nomor: " . mysqli_error($koneksi) . "<br>";
    }
}

echo "<br>Proses selesai! Silakan akses tes_kemampuan.php untuk melihat hasilnya.";
?>
