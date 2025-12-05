<?php
class Orang {
    private int $tahunUmur = 32;

    public function hitungUmur(): void {
        $hariUmur = $this->tahunUmur * 365;
        $detikUmur = $this->tahunUmur * 365 * 24 * 60 * 60;

        echo "Umur anda adalah: {$hariUmur} hari\n";
        echo "Umur anda adalah: {$detikUmur} detik\n";
    }
}

// Contoh pemanggilan
$orang = new Orang();
$orang->hitungUmur();
?>