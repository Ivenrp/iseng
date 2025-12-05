<?php
class Dasar
{
    private $x;

    public function __construct($x)
    {
        $this->x = $x;
    }

    public function getX()
    {
        return $this->x;
    }

    public function tampilkanInformasi()
    {
        echo "Method dari class induk\n";
        echo "x = " . $this->x . "\n";
    }
}
?>