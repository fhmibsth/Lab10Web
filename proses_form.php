
<?php
function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    echo "<h2>Data Berhasil Diterima</h2>";

    echo "Nama: " . e($_POST["nama"] ?? "") . "<br>";
    echo "Email: " . e($_POST["email"] ?? "") . "<br>";
    echo "Jenis Kelamin: " . e($_POST["jenis_kelamin"] ?? "") . "<br>";
    echo "Agama: " . e($_POST["agama"] ?? "") . "<br>";
    echo "Tanggal Lahir: " . e($_POST["tanggal_lahir"] ?? "") . "<br>";
    echo "Alamat: " . e($_POST["alamat"] ?? "") . "<br>";

    echo "Hobi: ";

    foreach ($_POST["hobi"] ?? [] as $hobi) {
        echo e($hobi) . " ";
    }

} else {
    echo "Tidak ada data yang dikirim.";
}
?>
