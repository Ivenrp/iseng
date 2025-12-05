<?php
class BujurSangkar
{
    public function hitungLuas($ss)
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
$x = $bujur->hitungLuas(4);
echo "Luas bujur sangkar: " . $x . PHP_EOL;

$x = $bujur->hitungKeliling(5);
echo "Keliling bujur sangkar: " . $x . PHP_EOL;

$persegi = new Persegi();
$x = $persegi->hitungLuas(6, 4);
echo "Luas persegi panjang: " . $x . PHP_EOL;

$x = $persegi->hitungKeliling(6, 4);
echo "Keliling persegi panjang: " . $x . PHP_EOL;
?>