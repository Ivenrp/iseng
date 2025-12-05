<?php
// Class pertama
class orang
{
    private $tahunumur = 32;

    public function hitungumur()
    {
        $umurHari = $this->tahunumur * 365;
        $umurDetik = $this->tahunumur * 365 * 24 * 60 * 60;
        echo "=== Objek orang ===\n";
        echo "Umur saya adalah: {$umurHari} hari\n";
        echo "Umur anda adalah: {$umurDetik} detik\n\n";
    }
}

// Class kedua
class NewClass
{
    private $tahunumur = 21;

    public function hitungumur()
    {
        $umurHari = $this->tahunumur * 365;
        $umurDetik = $this->tahunumur * 365 * 24 * 60 * 60;
        echo "=== Objek NewClass ===\n";
        echo "Umur saya adalah: {$umurHari} hari\n";
        echo "Umur anda adalah: {$umurDetik} detik\n";
    }
}

// Membuat dan menjalankan dua objek
$o = new orang();
$o->hitungumur();

$o = new NewClass();
$o->hitungumur();
?>