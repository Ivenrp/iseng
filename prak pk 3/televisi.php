<?php
class Televisi
{
    public $merk;
    private $harga;
    public $channel; 
    private $status = false;

    // Constructor
    public function __construct($merk, $harga)
    {
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function informasiTv()
    {
        echo "Televisi " . $this->merk . " harga " . $this->harga . "\n";
    }

    public function hidupkanTv()
    {
        $this->status = true;
        echo "Televisi hidup\n";
    }

    public function matikanTv()
    {
        $this->status = false;
        echo "Televisi mati\n";
    }

    public function setChannel($channel)
    {
        if ($this->status) {
            $this->channel = $channel;
            echo "Channel disetel ke " . $this->channel . "\n";
        } else {
            echo "Televisi belum hidup. Tidak bisa menyetel channel.\n";
        }
    }

    public function getChannel()
    {
        if ($this->status) {
            return $this->channel;
        } else {
            return "Televisi mati. Tidak ada channel yang aktif.";
        }
    }
}
?>