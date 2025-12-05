<?php
require_once 'Speda.php';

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

    // Setter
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
?>