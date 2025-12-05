<?php
class BujurSangkar
{
    public function hitungLuas($ss, $ls)
    {
        $ls = $ss * $ss;
        return $ls;
    }

    public function hitungKeliling($ss, $kl)
    {
        $kl = 4 * $ss;
        return $kl;
    }
}

class Persegi
{
    public function hitungLuas($pj, $lb, $ls)
    {
        $ls = $pj * $lb;
        return $ls;
    }

    public function hitungKeliling($pj, $lb, $kl)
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

$persegipanjang = new PersegiPanjang();
$x = $persegipanjang->hitungLuas(6, 4);
echo "Luas persegi panjang: " . $x . PHP_EOL;

$x = $persegipanjang->hitungKeliling(6, 4);
echo "Keliling persegi panjang: " . $x . PHP_EOL;
?>