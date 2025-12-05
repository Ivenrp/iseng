<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $alamat;
    private $umur;
    private $jurusan;

    // Konstruktor dengan semua parameter
    public function __construct($nama, $nim, $alamat, $jurusan, $umur)
    {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->alamat = $alamat;
        $this->jurusan = $jurusan;
        $this->umur = $umur;
    }

    // Getter & Setter
    public function getNim()
    {
        return $this->nim;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function setNim($nim)
    {
        $this->nim = $nim;
    }

    public function getAlamat()
    {
        return $this->alamat;
    }

    public function setAlamat($alamat)
    {
        $this->alamat = $alamat;
    }

    public function getUmur()
    {
        return $this->umur;
    }

    public function setUmur($umur)
    {
        $this->umur = $umur;
    }

    public function getJurusan()
    {
        return $this->jurusan;
    }

    public function setJurusan($jurusan)
    {
        $this->jurusan = $jurusan;
    }

    // Method untuk cetak informasi
    public function cetakInformasi()
    {
        echo "NIM mahasiswa {$this->nim} adalah {$this->nama}, "
            . "alamat {$this->alamat}, jurusan {$this->jurusan}, umur {$this->umur}"
            . PHP_EOL;
    }
}

// Uji coba
$mahasiswa1 = new Mahasiswa("Ardhis Alivio Rajendra", "H1H024031", "Cilacap", "Teknik Komputer", 19);
$mahasiswa1->cetakInformasi();

$mhs2 = new Mahasiswa("Iven Rival Pangestu", "H1H02413", "Banten", "Teknik Komputer", 20);
$mhs2->cetakInformasi();

?>