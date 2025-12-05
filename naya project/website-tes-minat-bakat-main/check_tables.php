<?php
include 'koneksi.php';

$result = mysqli_query($koneksi, "SHOW TABLES");
$tables = [];
while($row = mysqli_fetch_array($result)) {
    $tables[] = $row[0];
}

echo "Tables in database:" . PHP_EOL;
foreach($tables as $table) {
    echo "- " . $table . PHP_EOL;
}

echo PHP_EOL;
echo "Checking for learning style tables:" . PHP_EOL;
$learning_tables = ['soal_gaya_belajar', 'soal_opsi_gaya_belajar', 'jawaban_gayabelajar', 'hasil_gayabelajar'];
foreach($learning_tables as $table) {
    if (in_array($table, $tables)) {
        echo "✓ $table exists" . PHP_EOL;
    } else {
        echo "✗ $table missing" . PHP_EOL;
    }
}
?>
