<?php
include 'koneksi.php';

// Membuat tabel soal_gaya_belajar
$sql_create_table = "
CREATE TABLE IF NOT EXISTS soal_gaya_belajar (
    id_soal INT AUTO_INCREMENT PRIMARY KEY,
    nomor INT NOT NULL,
    pernyataan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_nomor (nomor)
)";

if (mysqli_query($koneksi, $sql_create_table)) {
    echo "Tabel soal_gaya_belajar berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel: " . mysqli_error($koneksi) . "<br>";
}

// Membuat tabel soal_opsi_gaya_belajar
$sql_create_opsi = "
CREATE TABLE IF NOT EXISTS soal_opsi_gaya_belajar (
    id_opsi INT AUTO_INCREMENT PRIMARY KEY,
    id_soal INT NOT NULL,
    kode_opsi CHAR(1) NOT NULL,
    teks_opsi TEXT NOT NULL,
    FOREIGN KEY (id_soal) REFERENCES soal_gaya_belajar(id_soal) ON DELETE CASCADE,
    UNIQUE KEY unique_soal_opsi (id_soal, kode_opsi)
)";

if (mysqli_query($koneksi, $sql_create_opsi)) {
    echo "Tabel soal_opsi_gaya_belajar berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel soal_opsi_gaya_belajar: " . mysqli_error($koneksi) . "<br>";
}

// Membuat tabel jawaban_gayabelajar
$sql_create_jawaban = "
CREATE TABLE IF NOT EXISTS jawaban_gayabelajar (
    id_jawaban INT AUTO_INCREMENT PRIMARY KEY,
    id_sesi INT NOT NULL,
    id_soal INT NOT NULL,
    jawaban CHAR(1) NOT NULL,
    FOREIGN KEY (id_sesi) REFERENCES sesi_tes(id_sesi) ON DELETE CASCADE,
    FOREIGN KEY (id_soal) REFERENCES soal_gaya_belajar(id_soal) ON DELETE CASCADE,
    INDEX idx_id_sesi (id_sesi),
    INDEX idx_id_soal (id_soal)
)";

if (mysqli_query($koneksi, $sql_create_jawaban)) {
    echo "Tabel jawaban_gayabelajar berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel jawaban_gayabelajar: " . mysqli_error($koneksi) . "<br>";
}

// Membuat tabel hasil_gayabelajar
$sql_create_hasil = "
CREATE TABLE IF NOT EXISTS hasil_gayabelajar (
    id_hasil INT AUTO_INCREMENT PRIMARY KEY,
    id_sesi INT NOT NULL,
    id_siswa INT NOT NULL,
    tanggal_tes TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    skor_visual INT DEFAULT 0,
    skor_auditori INT DEFAULT 0,
    skor_kinestetik INT DEFAULT 0,
    FOREIGN KEY (id_sesi) REFERENCES sesi_tes(id_sesi) ON DELETE CASCADE,
    INDEX idx_id_siswa (id_siswa),
    INDEX idx_tanggal_tes (tanggal_tes)
)";

if (mysqli_query($koneksi, $sql_create_hasil)) {
    echo "Tabel hasil_gayabelajar berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel hasil_gayabelajar: " . mysqli_error($koneksi) . "<br>";
}

// Insert contoh soal dengan opsi VAK (Visual, Auditori, Kinestetik)
$soal_data = [
    [
        'nomor' => 1,
        'pernyataan' => 'Ketika saya belajar sesuatu yang baru, saya lebih suka:',
        'opsi' => [
            'V' => 'Melihat diagram atau gambar yang menjelaskan',
            'A' => 'Mendengarkan penjelasan dari orang lain',
            'K' => 'Mencoba langsung atau mempraktekkannya'
        ]
    ],
    [
        'nomor' => 2,
        'pernyataan' => 'Saya lebih mudah mengingat sesuatu jika:',
        'opsi' => [
            'V' => 'Saya melihat kata-kata tertulis atau gambar',
            'A' => 'Saya mendengar penjelasan atau diskusi',
            'K' => 'Saya melakukan sesuatu secara langsung'
        ]
    ],
    [
        'nomor' => 3,
        'pernyataan' => 'Ketika saya sedang belajar, saya sering:',
        'opsi' => [
            'V' => 'Membuat catatan atau sketsa',
            'A' => 'Membaca dengan suara keras atau mendiskusikan',
            'K' => 'Berjalan-jalan sambil memikirkan atau menggerakkan tangan'
        ]
    ],
    [
        'nomor' => 4,
        'pernyataan' => 'Saya lebih suka guru yang:',
        'opsi' => [
            'V' => 'Menggunakan papan tulis, diagram, atau video',
            'A' => 'Menjelaskan dengan kata-kata dan diskusi',
            'K' => 'Memberikan demonstrasi praktis atau aktivitas'
        ]
    ],
    [
        'nomor' => 5,
        'pernyataan' => 'Ketika saya harus mempelajari arah, saya:',
        'opsi' => [
            'V' => 'Melihat peta atau gambar',
            'A' => 'Meminta petunjuk lisan',
            'K' => 'Berjalan mengikuti arah tersebut'
        ]
    ],
    [
        'nomor' => 6,
        'pernyataan' => 'Saya lebih mudah berkonsentrasi jika:',
        'opsi' => [
            'V' => 'Ruangan tenang dan saya bisa melihat bahan ajar',
            'A' => 'Ada musik latar atau suara yang menenangkan',
            'K' => 'Saya bisa bergerak atau melakukan aktivitas fisik'
        ]
    ],
    [
        'nomor' => 7,
        'pernyataan' => 'Ketika saya membaca buku, saya sering:',
        'opsi' => [
            'V' => 'Membayangkan gambar atau visualisasi',
            'A' => 'Membaca dengan suara keras',
            'K' => 'Menggunakan jari untuk menunjuk kata-kata'
        ]
    ],
    [
        'nomor' => 8,
        'pernyataan' => 'Saya lebih suka belajar bahasa asing dengan:',
        'opsi' => [
            'V' => 'Melihat kata-kata tertulis dan gambar',
            'A' => 'Mendengarkan percakapan dan musik',
            'K' => 'Berlatih berbicara dan menulis'
        ]
    ],
    [
        'nomor' => 9,
        'pernyataan' => 'Ketika saya sedang memikirkan masalah, saya:',
        'opsi' => [
            'V' => 'Menggambar diagram atau skema',
            'A' => 'Membicarakan masalah tersebut',
            'K' => 'Berjalan-jalan atau melakukan aktivitas fisik'
        ]
    ],
    [
        'nomor' => 10,
        'pernyataan' => 'Saya lebih mudah memahami instruksi jika:',
        'opsi' => [
            'V' => 'Ada gambar atau diagram yang menjelaskan',
            'A' => 'Ada penjelasan lisan yang detail',
            'K' => 'Saya bisa mencoba langsung'
        ]
    ],
    [
        'nomor' => 11,
        'pernyataan' => 'Di waktu senggang, saya suka:',
        'opsi' => [
            'V' => 'Melihat film atau membaca majalah',
            'A' => 'Mendengarkan musik atau podcast',
            'K' => 'Olahraga atau aktivitas luar ruangan'
        ]
    ],
    [
        'nomor' => 12,
        'pernyataan' => 'Ketika saya belajar matematika, saya lebih suka:',
        'opsi' => [
            'V' => 'Melihat rumus dan grafik',
            'A' => 'Mendengarkan penjelasan langkah demi langkah',
            'K' => 'Menggunakan alat bantu seperti kalkulator atau manipulatif'
        ]
    ],
    [
        'nomor' => 13,
        'pernyataan' => 'Saya merasa bosan jika kelas hanya:',
        'opsi' => [
            'V' => 'Diskusi tanpa visual',
            'A' => 'Presentasi tanpa interaksi',
            'K' => 'Teori tanpa praktik'
        ]
    ],
    [
        'nomor' => 14,
        'pernyataan' => 'Ketika saya harus mempelajari sejarah, saya lebih suka:',
        'opsi' => [
            'V' => 'Melihat timeline dan peta',
            'A' => 'Mendengarkan cerita atau narasi',
            'K' => 'Mengunjungi museum atau situs bersejarah'
        ]
    ],
    [
        'nomor' => 15,
        'pernyataan' => 'Saya lebih mudah belajar keterampilan baru jika:',
        'opsi' => [
            'V' => 'Ada video tutorial yang menunjukkan langkah-langkah',
            'A' => 'Ada instruktur yang menjelaskan',
            'K' => 'Saya bisa berlatih langsung dengan bimbingan'
        ]
    ],
    [
        'nomor' => 16,
        'pernyataan' => 'Ketika saya sedang stres, saya lebih suka:',
        'opsi' => [
            'V' => 'Melihat gambar yang menenangkan',
            'A' => 'Mendengarkan musik yang rileks',
            'K' => 'Berolahraga atau berjalan-jalan'
        ]
    ],
    [
        'nomor' => 17,
        'pernyataan' => 'Saya merasa lebih termotivasi belajar jika:',
        'opsi' => [
            'V' => 'Ada hadiah visual seperti sertifikat',
            'A' => 'Ada pujian verbal dari orang lain',
            'K' => 'Saya bisa langsung menerapkan pengetahuan tersebut'
        ]
    ],
    [
        'nomor' => 18,
        'pernyataan' => 'Ketika saya harus mengingat daftar belanja, saya:',
        'opsi' => [
            'V' => 'Membuat daftar tertulis',
            'A' => 'Mengulang-ulang dalam hati',
            'K' => 'Menggunakan gerakan tangan untuk menghitung'
        ]
    ],
    [
        'nomor' => 19,
        'pernyataan' => 'Saya lebih suka presentasi yang:',
        'opsi' => [
            'V' => 'Menggunakan slide dan gambar',
            'A' => 'Banyak diskusi dan tanya jawab',
            'K' => 'Melibatkan demonstrasi atau aktivitas'
        ]
    ],
    [
        'nomor' => 20,
        'pernyataan' => 'Ketika saya belajar fisika, saya lebih mudah memahami:',
        'opsi' => [
            'V' => 'Diagram dan grafik',
            'A' => 'Penjelasan konsep dengan analogi',
            'K' => 'Eksperimen dan demonstrasi'
        ]
    ],
    [
        'nomor' => 21,
        'pernyataan' => 'Saya merasa lebih nyaman belajar di lingkungan yang:',
        'opsi' => [
            'V' => 'Bersih dan terorganisir secara visual',
            'A' => 'Tenang dengan musik latar',
            'K' => 'Fleksibel dan bisa bergerak'
        ]
    ],
    [
        'nomor' => 22,
        'pernyataan' => 'Ketika saya harus mempelajari anatomi, saya lebih suka:',
        'opsi' => [
            'V' => 'Melihat gambar dan diagram tubuh',
            'A' => 'Mendengarkan penjelasan tentang fungsi organ',
            'K' => 'Menggunakan model 3D atau boneka'
        ]
    ],
    [
        'nomor' => 23,
        'pernyataan' => 'Saya lebih mudah fokus jika:',
        'opsi' => [
            'V' => 'Saya duduk di depan dan bisa melihat jelas',
            'A' => 'Tidak ada gangguan suara',
            'K' => 'Saya bisa mengunyah permen karet atau bergerak pelan'
        ]
    ],
    [
        'nomor' => 24,
        'pernyataan' => 'Ketika saya belajar bahasa, saya lebih suka:',
        'opsi' => [
            'V' => 'Flashcard dengan gambar',
            'A' => 'Aplikasi dengan fitur suara',
            'K' => 'Role-playing atau percakapan langsung'
        ]
    ],
    [
        'nomor' => 25,
        'pernyataan' => 'Saya merasa lebih paham pelajaran jika:',
        'opsi' => [
            'V' => 'Guru menulis di papan',
            'A' => 'Guru menjelaskan dengan contoh',
            'K' => 'Saya bisa mencoba sendiri'
        ]
    ],
    [
        'nomor' => 26,
        'pernyataan' => 'Di perpustakaan, saya lebih suka:',
        'opsi' => [
            'V' => 'Mencari buku di rak dan melihat cover',
            'A' => 'Meminta rekomendasi dari pustakawan',
            'K' => 'Membalik-balik halaman buku'
        ]
    ],
    [
        'nomor' => 27,
        'pernyataan' => 'Ketika saya harus menghafal, saya:',
        'opsi' => [
            'V' => 'Membuat mind map atau diagram',
            'A' => 'Menggunakan lagu atau irama',
            'K' => 'Berjalan sambil menghafal'
        ]
    ],
    [
        'nomor' => 28,
        'pernyataan' => 'Saya lebih suka ujian yang:',
        'opsi' => [
            'V' => 'Banyak diagram dan grafik',
            'A' => 'Essay dan pertanyaan terbuka',
            'K' => 'Praktik atau demonstrasi'
        ]
    ],
    [
        'nomor' => 29,
        'pernyataan' => 'Ketika saya belajar geografi, saya lebih suka:',
        'opsi' => [
            'V' => 'Melihat peta dan globe',
            'A' => 'Mendengarkan penjelasan tentang budaya',
            'K' => 'Mengunjungi tempat-tempat tersebut'
        ]
    ],
    [
        'nomor' => 30,
        'pernyataan' => 'Saya merasa lebih kreatif ketika:',
        'opsi' => [
            'V' => 'Melihat karya seni orang lain',
            'A' => 'Mendengarkan musik inspiratif',
            'K' => 'Melakukan aktivitas fisik atau membuat sesuatu'
        ]
    ]
];

foreach ($soal_data as $soal) {
    $nomor = $soal['nomor'];
    $pernyataan = mysqli_real_escape_string($koneksi, $soal['pernyataan']);

    $sql_insert_soal = "INSERT IGNORE INTO soal_gaya_belajar (nomor, pernyataan) VALUES ($nomor, '$pernyataan')";

    if (mysqli_query($koneksi, $sql_insert_soal)) {
        $id_soal = mysqli_insert_id($koneksi);
        if ($id_soal == 0) {
            // Jika INSERT IGNORE, dapatkan id_soal yang sudah ada
            $result = mysqli_query($koneksi, "SELECT id_soal FROM soal_gaya_belajar WHERE nomor = $nomor");
            $row = mysqli_fetch_assoc($result);
            $id_soal = $row['id_soal'];
        }

        // Insert opsi untuk soal ini
        foreach ($soal['opsi'] as $kode => $teks) {
            $teks_escaped = mysqli_real_escape_string($koneksi, $teks);
            $sql_insert_opsi = "INSERT IGNORE INTO soal_opsi_gaya_belajar (id_soal, kode_opsi, teks_opsi) VALUES ($id_soal, '$kode', '$teks_escaped')";

            if (!mysqli_query($koneksi, $sql_insert_opsi)) {
                echo "Error menambah opsi $kode untuk soal $nomor: " . mysqli_error($koneksi) . "<br>";
            }
        }

        echo "Soal $nomor berhasil ditambahkan dengan opsi.<br>";
    } else {
        echo "Error menambah soal $nomor: " . mysqli_error($koneksi) . "<br>";
    }
}

echo "<br>Proses selesai! Silakan akses tes_gayabelajar.php untuk melihat hasilnya.";
?>
