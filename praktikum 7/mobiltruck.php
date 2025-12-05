<?php
require_once 'classmobil.php';
class MobilTruck extends Mobil
{
    private $bakpasir;
    private $gandengan;
    public function __construct($merek, $roda, $kursi, $transmisi, $bakpasir, $gandengan)
    {
        parent::__construct($merek, $roda, $kursi, $transmisi);
        $this->bakpasir = $bakpasir;
        $this->gandengan = $gandengan;
    }
    public function getbakpasir()
    {
        return $this->bakpasir;
    }
    public function getGandengan()
    {
        return $this->gandengan;
    }
    public function tampilkanTruck()
    {
        echo "mobil dengan merek: " . $this->getMerek() . PHP_EOL;
        echo "Mempunyai roda: " . $this->getRoda() . PHP_EOL;
        echo "Dilengkapi bak pasir: " . $this->getbakpasir() . PHP_EOL;
        echo "Memiliki gandengan: " . $this->getGandengan() . PHP_EOL;
    }
}

$truk = new MobilTruck("Hino", 6, 2, 6, 1, 1);
$truk->tampilkanTruck();
?>