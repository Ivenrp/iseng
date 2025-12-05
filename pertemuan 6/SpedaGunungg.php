<?php
class Sepeda
{
    public $pedal;
    public $gear;
    public $kecepatan;
    private $standar;

    public function __construct($pedal = 0, $gear = 0, $kecepatan = 0)
    {
        $this->pedal = $pedal;
        $this->gear = $gear;
        $this->kecepatan = $kecepatan;
    }

    public function remSepeda($nilaiPengereman)
    {
        $this->kecepatan -= $nilaiPengereman;
    }

    public function tambahKecepatan($nilaiTambah)
    {
        $this->kecepatan += $nilaiTambah;
    }
}


class SepedaGunung extends Sepeda
{
    private $shockbreaker;
    private $lampu;
    private $tempatMinum;

    // Getter
    public function getShockbreaker()
    {
        return $this->shockbreaker;
    }

    public function getLampu()
    {
        return $this->lampu;
    }

    public function getTempatMinum()
    {
        return $this->tempatMinum;
    }


    public function setShockbreaker($shockbreaker)
    {
        $this->shockbreaker = $shockbreaker;
    }

    public function setLampu($lampu)
    {
        $this->lampu = $lampu;
    }

    public function setTempatMinum($tempatMinum)
    {
        $this->tempatMinum = $tempatMinum;
    }
}

$poligon = new SepedaGunung();
$poligon->gear = 1;
$poligon->pedal = 2;
$poligon->kecepatan = 40;
$poligon->setLampu(1);
$poligon->setShockbreaker(2);
$poligon->setTempatMinum(1);

// Output
echo "Jumlah gear: " . $poligon->gear .
    ", Jumlah Pedal: " . $poligon->pedal .
    ", Kecepatan: " . $poligon->kecepatan .
    ", Lampu: " . $poligon->getLampu() .
    ", Shockbreaker: " . $poligon->getShockbreaker() .
    ", Tempat Minum: " . $poligon->getTempatMinum();
?>