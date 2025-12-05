<?php
session_start();

/* =======================
   CLASS ARRAYLIST
======================= */
class ArrayList{
    private $data = [];
    public function add($item){
        $this->data[] = $item;
    }
    public function getAll(){
        return $this->data;
    }
}

/* =======================
   CLASS HASHSET
======================= */
class HashSet{
    private $items = [];
    public function add($item){
        if(!in_array($item, $this->items)){
            $this->items[] = $item;
        }
    }
    public function getAll(){
        return $this->items;
    }
}

/* =======================
   CLASS HASHMAP
======================= */
class HashMap{
    private $data = [];
    public function put($key, $value){
        $this->data[$key] = $value;
    }
    public function getAll(){
        return $this->data;
    }
}

/* =======================
   INISIALISASI SESSION
======================= */
if (!isset($_SESSION['list'])) $_SESSION['list'] = [];
if (!isset($_SESSION['set'])) $_SESSION['set'] = [];
if (!isset($_SESSION['map'])) $_SESSION['map'] = [];

/* =======================
   AMBIL DATA FORM
======================= */
$nim  = $_POST['nim'];
$nama = $_POST['nama'];

/* =======================
   SIMPAN KE STRUKTUR DATA
======================= */
$listMhs = new ArrayList();
$setMhs  = new HashSet();
$map     = new HashMap();

// Load session kembali ke object
foreach ($_SESSION['list'] as $item) {
    $listMhs->add($item);
}
foreach ($_SESSION['set'] as $item) {
    $setMhs->add($item);
}
foreach ($_SESSION['map'] as $key => $value) {
    $map->put($key, $value);
}

// Tambahkan data baru
$listMhs->add("NIM: $nim, Nama: $nama");
$setMhs->add($nama);
$map->put($nim, $nama);

// Simpan kembali ke session
$_SESSION['list'] = $listMhs->getAll();
$_SESSION['set']  = $setMhs->getAll();
$_SESSION['map']  = $map->getAll();
?>

<h2>Hasil Penyimpanan Data</h2>

<h3>List (Semua Data):</h3>
<?php
foreach($listMhs->getAll() as $mhs){
    echo $mhs . "<br>";
}
?>

<h3>Set (Nama Unik):</h3>
<?php
foreach($setMhs->getAll() as $namaUnik){
    echo $namaUnik . "<br>";
}
?>

<h3>Map (NIM => Nama):</h3>
<?php
foreach($map->getAll() as $k => $v){
    echo "NIM: $k => Nama: $v <br>";
}
?>

<br><br>
<a href="form.php">⬅ Kembali ke Form</a>
<br>
<a href="reset.php">❌ Reset Data</a>
