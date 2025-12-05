<?php
class InputKosongException extends Exception
{
}
class PembagianException extends Exception
{
}

function bagi($a, $b)
{
    if ($a === "" || $b === "") {
        throw new InputKosongException("Input tidak boleh kosong!");
    }
    if ($b == 0) {
        throw new PembagianException("Tidak bisa membagi dengan nol!");
    }
    return $a / $b;
}

$angka1 = $_POST['angka1'] ?? "";
$angka2 = $_POST['angka2'] ?? "";

try {
    try {
        $hasil = bagi($angka1, $angka2);
        echo "Hasil pembagian = " . $hasil;
    } catch (InputKosongException $e) {
        echo "Kesalahan input: " . $e->getMessage();
    }
} catch (PembagianException $e) {
    echo "Kesalahan hitung: " . $e->getMessage();
} finally {
    echo "<br><br><strong>Proses selesai.</strong>";
}
?>

//proses.php untuk memproses pembagian angka dengan penanganan exception terdiri dari (try,catch,finally)