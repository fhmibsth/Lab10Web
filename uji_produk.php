
<?php

require_once __DIR__ . "/class/Produk.php";

// Membuat object Produk
$produk = new produk("BRG001", "Laptop Asus", 7500000, 10);

// Menampilkan informasi awal
echo "<h2>Data Produk Awal</h2>";
$produk->tampilkanInfo();

// Mengubah harga
$produk->ubahHarga(7000000);

// Menambah stok
$produk->tambahStok(5);

// Menampilkan informasi setelah perubahan
echo "<hr>";
echo "<h2>Data Produk Setelah Diubah</h2>";
$produk->tampilkanInfo();

?>
