
<?php

$db = new database();

$id = (int)($_GET["id"] ?? 0);
$pesan = "";

if ($id <= 0) {
    echo "<h2>ID barang tidak ditemukan.</h2>";
    echo '<a href="/lab10_php_oop/barang/index">Kembali</a>';
    return;
}

$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<h2>Data barang tidak ditemukan.</h2>";
    echo '<a href="/lab10_php_oop/barang/index">Kembali</a>';
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga_jual = (float)($_POST["harga_jual"] ?? 0);
    $harga_beli = (float)($_POST["harga_beli"] ?? 0);
    $stok = (int)($_POST["stok"] ?? 0);

    $gambar = $barang["gambar"];

    if ($nama === "" || $kategori === "" ||
        $harga_jual < 0 || $harga_beli < 0 || $stok < 0) {

        $pesan = "Mohon isi data dengan benar.";

    } else {

        if (isset($_FILES["gambar"]) &&
            $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["gambar"]["error"] === UPLOAD_ERR_OK) {

                $ekstensi = strtolower(
                    pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION)
                );

                $diizinkan = ["jpg", "jpeg", "png", "gif", "webp"];

                if (in_array($ekstensi, $diizinkan, true)) {

                    $folder = __DIR__ . "/../../gambar/";

                    if (!is_dir($folder)) {
                        mkdir($folder, 0777, true);
                    }

                    $namaFile = uniqid("barang_") . "." . $ekstensi;

                    if (move_uploaded_file(
                        $_FILES["gambar"]["tmp_name"],
                        $folder . $namaFile
                    )) {
                        $gambar = "gambar/" . $namaFile;
                    } else {
                        $pesan = "Gagal mengunggah gambar.";
                    }

                } else {
                    $pesan = "Format gambar tidak didukung.";
                }

            } else {
                $pesan = "Terjadi kesalahan saat mengunggah gambar.";
            }
        }

        if ($pesan === "") {

            $berhasil = $db->updateBarang(
                $id,
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar
            );

            if ($berhasil) {
                $pesan = "Data barang berhasil diperbarui.";
                $barang = $db->getBarangById($id);
            } else {
                $pesan = "Data barang gagal diperbarui.";
            }
        }
    }
}

echo "<h2>Ubah Data Barang</h2>";
echo "<p>" . htmlspecialchars($pesan) . "</p>";

$form = new form("", "Simpan Perubahan");

$form->addField("nama", "Nama Barang", "text", $barang["nama"]);
$form->addField("kategori", "Kategori", "text", $barang["kategori"]);
$form->addField("harga_jual", "Harga Jual", "number", $barang["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "number", $barang["harga_beli"]);
$form->addField("stok", "Stok", "number", $barang["stok"]);
$form->addField("gambar", "Ganti Gambar (Opsional)", "file");

$form->displayForm();

echo '<p><a href="/lab10_php_oop/barang/index">Kembali ke Daftar Barang</a></p>';

$db->close();

?>
