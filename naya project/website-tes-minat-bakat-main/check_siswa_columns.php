<?php
include 'koneksi.php';

$result = mysqli_query($koneksi, 'DESCRIBE siswa');
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
?>
