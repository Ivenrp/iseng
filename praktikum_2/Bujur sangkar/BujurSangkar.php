<?php
class BujurSangkar
{
    public function hitungLuas($s)
    {
        $ls = $ss * $ss;
        return $ls;
    }

    public function hitungKeliling($ss)
    {
        $kl = 4 * $ss;
        return $kl;
    }
}

class Persegi
{
    public function hitungLuas($pj, $lb)
    {
        $ls = $pj * $lb;
        return $ls;
    }

    public function hitungKeliling($pj, $lb)
    {
        $kl = 2 * ($pj + $lb);
        return $kl;
    }
}

// Program utama
$bujur = new BujurSangkar();
$x = $bujur->hitungLuas(10);
echo "Luas bujur sangkar: " . $x . PHP_EOL;

$x = $bujur->hitungKeliling(8);
echo "Keliling bujur sangkar: " . $x . PHP_EOL;

$persegipanjang = new PersegiPanjang();
$x = $persegipanjang->hitungLuas(8, 3);
echo "Luas persegi panjang: " . $x . PHP_EOL;

$x = $persegipanjang->hitungKeliling(23, 4);
echo "Keliling persegi panjang: " . $x . PHP_EOL;
?>