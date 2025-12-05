<?php
require_once 'dasar.php';
require_once 'turunandasar.php';

$a = new Dasar(3);
$a->tampilkanInformasi();

$b = new Turunan(4, 5);
$b->tampilkanInformasi();
?>