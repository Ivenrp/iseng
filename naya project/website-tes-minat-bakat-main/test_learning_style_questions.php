<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT
        sgb.id_soal, sgb.nomor, sgb.pernyataan,
        sogb.kode_opsi, sogb.teks_opsi
    FROM soal_gaya_belajar sgb
    JOIN soal_opsi_gaya_belajar sogb ON sgb.id_soal = sogb.id_soal
    WHERE sgb.nomor BETWEEN 1 AND 30
    ORDER BY sgb.nomor ASC, sogb.kode_opsi ASC
");

$soal_lengkap = [];
$current_id_soal = null;

while ($row = mysqli_fetch_assoc($query)) {
    if ($row['id_soal'] !== $current_id_soal) {
        $current_id_soal = $row['id_soal'];
        $soal_lengkap[$current_id_soal] = [
            'id_soal' => $row['id_soal'],
            'nomor' => $row['nomor'],
            'pernyataan' => $row['pernyataan'],
            'opsi' => []
        ];
    }

    $map_kode = [
        'V' => ['label' => 'A', 'value' => 'V'],
        'A' => ['label' => 'B', 'value' => 'A'],
        'K' => ['label' => 'C', 'value' => 'K']
    ];

    $kode_opsi_db = strtoupper($row['kode_opsi']);

    if (isset($map_kode[$kode_opsi_db])) {
        $soal_lengkap[$current_id_soal]['opsi'][$map_kode[$kode_opsi_db]['label']] = [
            'teks' => $row['teks_opsi'],
            'value' => $map_kode[$kode_opsi_db]['value']
        ];
    }
}

foreach ($soal_lengkap as $id => &$soal) {
    if (!empty($soal['opsi'])) {
        ksort($soal['opsi']);
    }
}

echo "Total learning style questions loaded: " . count($soal_lengkap) . PHP_EOL;
echo PHP_EOL;

$sample_questions = array_slice($soal_lengkap, 0, 5); // Show first 5 questions as sample

foreach ($sample_questions as $soal_item) {
    echo "Question " . $soal_item['nomor'] . ": " . $soal_item['pernyataan'] . PHP_EOL;
    echo "Options:" . PHP_EOL;
    foreach ($soal_item['opsi'] as $label => $option_data) {
        echo "  $label. " . $option_data['teks'] . " (Value: " . $option_data['value'] . ")" . PHP_EOL;
    }
    echo PHP_EOL;
}

echo "Learning style questions loaded successfully!" . PHP_EOL;
?>
