<?php
require_once 'SepedaGunung.php';

$poligon = new SepedaGunung();
$poligon->gear = 1;
$poligon->pedal = 2;
$poligon->kecepatan = 40;
$poligon->setLampu(1);
$poligon->setShockbreaker(2);
$poligon->setTempatMinum(1);


echo "Jumlah gear: " . $poligon->gear .
    ", Jumlah Pedal: " . $poligon->pedal .
    ", Kecepatan: " . $poligon->kecepatan .
    ", Lampu: " . $poligon->getLampu() .
    ", Shockbreaker: " . $poligon->getShockbreaker() .
    ", Tempat Minum: " . $poligon->getTempatMinum();
?>