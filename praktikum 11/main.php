<?php
header("Content-Type: text/plain"); // supaya \n turun ke bawah

require_once "televisi.php";

$tvku = new televisi("SHARP");

$tvku->hidupkan(true);
$tvku->keraskanVolume(10);
$tvku->pindahChannel(3);
$tvku->pelankanVolume(5);
$tvku->pindahChannel(5);
$tvku->hidupkan(false);
