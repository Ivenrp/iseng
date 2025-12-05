<?php

class FinalWord
{
    public const PHI = 3.14;

    public function kelilingLingkaran($jari)
    {
        $kl = 2 * self::PHI * $jari;
        return $kl;
    }

    public function luasLingkaran($jari)
    {
        $ls = self::PHI * $jari * $jari;
        return $ls;
    }
}
class Uji
{
    public function main()
    {
        $objFinal = new FinalWord();

        echo "Keliling = " . $objFinal->kelilingLingkaran(2) . PHP_EOL;
        echo "Luas = " . $objFinal->luasLingkaran(3) . PHP_EOL;

        //test obj
        //$objFinal->PHI = 3.17;
        //echo "Nilai PHI setelah diubah: " . $objFinal->PHI . PHP_EOL;
    }
}

$uji = new Uji();
$uji->main();
?>