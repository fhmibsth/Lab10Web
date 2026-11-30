
<?php

class Produk
{
    // Property dengan visibility private
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    // Constructor
    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // Method mengubah harga
    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
            return true;
        }

        return false;
    }

    // Method menambah stok
    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
            return true;
        }

        return false;
    }

    // Method menampilkan informasi produk
    public function tampilkanInfo()
    {
        echo "<h2>Informasi Produk</h2>";
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}

?>
