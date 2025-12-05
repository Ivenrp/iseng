<?php
class ArrayList
{
    private $data = [];
    public function add($item)
    {
        $this->data[] = $item;
    }
    public function getAll()
    {
        return $this->data;
    }
}

class HashSet
{
    private $items = [];
    public function add($item)
    {
        // perbaikan: $this->item → $this->items
        if (!in_array($item, $this->items)) {
            $this->items[] = $item;
        }
    }
    public function getAll()
    {
        return $this->items;
    }
}

class HashMap
{
    // perbaikan: priavte → private
    private $data = [];
    public function put($key, $value)
    {
        $this->data[$key] = $value;
    }
    public function getAll()
    {
        return $this->data;
    }
}

$nim = $_POST['nim'];
$nama = $_POST['nama'];

$listMhs = new ArrayList();
$setMhs = new HashSet(); // perbaikan: settMhs → setMhs
$map = new HashMap();

$listMhs->add("NIM: $nim, Nama: $nama");
$setMhs->add($nama);
$map->put($nim, $nama);
?>

<h2>Hasil Penyimpanan Data</h2>

<h3>List (Semua Data):</h3>
<?php
// perbaikan: property private → pakai getAll()
foreach ($listMhs->getAll() as $mhs) {
    echo $mhs . "<br>";
}
?>

<h3>Set (Nama Unik):</h3>
<?php
foreach ($setMhs->getAll() as $namaUnik) {
    echo $namaUnik . "<br>";
}
?>

<h3>Map (NIM => Nama):</h3>
<?php
foreach ($map->getAll() as $key => $value) {
    echo "NIM: $key => Nama: $value <br>";
}
?>