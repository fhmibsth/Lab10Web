
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$mahasiswa1 = new Mahasiswa("312510260", "Fahmi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("312510261", "Ramadan", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510262", "Ryan", "Manajemen Informatika");

echo "<h3>Data Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Data Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Data Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Program Studi Diubah</h3>";
$mahasiswa1->tampilkanData();
?>
