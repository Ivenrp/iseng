<?php
require_once 'dasar.php';

class Turunan extends Dasar
{
    private $y;

    public function __construct($x, $y)
    {
        parent::__construct($x); // memanggil constructor induk
        $this->y = $y;
    }

    // override method
    public function tampilkanInformasi()
    {
        echo "Method dari class turunan\n";
        echo "nilai x = " . $this->getX() . "\n";
        echo "nilai y = " . $this->y . "\n";
    }
}
?>