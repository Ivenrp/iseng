<?php
// Class BujurSangkar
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
    public function hitungLuas($panjang, $lebar)
    {
        $ls = $panjang * $lebar;
        return $ls;
    }

    public function hitungKeliling($panjang, $lebar)
    {
        $kl = 2 * ($panjang + $lebar);
        return $kl;
    }
}


class Uji
{
    private $x;

    public function main()
    {
        $bujur = new BujurSangkar();

        $this->x = $bujur->hitungLuas(4);
        echo "Luas bujur sangkar: " . $this->x . PHP_EOL;

        $this->x = $bujur->hitungKeliling(5);
        echo "Keliling bujur sangkar: " . $this->x . PHP_EOL;

        $persegi = new Persegi();

        $this->x = $persegi->hitungLuas(6, 4);
        echo "Luas persegi panjang: " . $this->x . PHP_EOL;

        $this->x = $persegi->hitungKeliling(6, 4);
        echo "Keliling persegi panjang: " . $this->x . PHP_EOL;
    }
}


$uji = new Uji();
$uji->main();
?>