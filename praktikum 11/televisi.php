<?php
require_once "kontrolTv.php";

class televisi implements kontrolTv
{

    private $merk;
    private $hidup = false;
    private $volume = 0;
    private $saluran = ["RCTI", "SCTV", "INDOSIAR", "MNC", "ANTV", "TRANS7", "TRANS"];

    public function __construct($merk)
    {
        $this->merk = $merk;
    }

    public function hidupkan($hidup)
    {
        if ($hidup) {
            $this->hidup = true;
            echo "Televisi dihidupkan!\n";
        } else {
            $this->hidup = false;
            echo "Televisi dimatikan!\n";
        }
    }

    public function keraskanVolume($tambah)
    {
        if ($this->hidup) {
            $this->volume += $tambah;
            echo "Volume menjadi {$this->volume}\n";
        } else {
            echo "Televisi dalam keadaan mati!\n";
        }
    }

    public function pelankanVolume($kurangi)
    {
        if ($this->hidup) {
            $this->volume -= $kurangi;
            echo "Volume di set ke {$this->volume}\n";
        } else {
            echo "Televisi dalam keadaan mati!\n";
        }
    }

    public function pindahChannel($channel)
    {
        if ($this->hidup) {
            if (isset($this->saluran[$channel])) {
                echo "TV pindah ke channel: " . $this->saluran[$channel] . "\n";
            } else {
                echo "Channel tidak ditemukan!\n";
            }
        } else {
            echo "Televisi dalam keadaan mati!\n";
        }
    }
}
