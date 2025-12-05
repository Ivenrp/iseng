<?php
require_once "televisi.php";

$tvFlat = new Televisi("Sharp", "3 Juta");
$tvFlat->informasiTv();
$tvFlat->hidupkanTv();
$tvFlat->setChannel(1);
echo "Televisi diset pada channel: " . $tvFlat->getChannel() . "\n";
$tvFlat->matikanTv();
?>