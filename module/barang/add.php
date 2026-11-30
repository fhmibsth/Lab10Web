
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "");
    $harga_jual = (int) ($_POST["harga_jual"] ?? 0);
    $harga_beli = (int) ($_POST["harga_beli"] ?? 0);
    $stok       = (int) ($_POST["stok"] ?? 0);

    $gambar = "";

    if (
        isset($_FILES["gambar"]) &&
        $_FILES["gambar"]["error"] === UPLOAD_ERR_OK
    ) {
        $folder = __DIR__ . "/../../gambar/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $namaFile = basename($_FILES["gambar"]["name"]);
        $namaFile = preg_replace('/[^A-Za-z0-9._-]/', '_', $namaFile);

        $ekstensi = strtolower(
            pathinfo($namaFile, PATHINFO_EXTENSION)
        );

        $allowed = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($ekstensi, $allowed, true)) {

            $namaFile = uniqid() . "_" . $namaFile;

            if (move_uploaded_file(
                $_FILES["gambar"]["tmp_name"],
                $folder . $namaFile
            )) {
                $gambar = "gambar/" . $namaFile;
            }
        }
    }

    if ($nama === "" || $kategori === "") {
        $pesan = "Nama dan kategori barang wajib diisi.";
    } else {
        try {
            $db = new database();

            if ($db->insertBarang(
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar
            )) {
                $db->close();

                header("Location: /lab10_php_oop/barang/index");
                exit;
            } else {
                $pesan = "Barang gagal ditambahkan.";
            }

            $db->close();

        } catch (Throwable $e) {
            $pesan = "Terjadi kesalahan saat menyimpan barang.";
        }
    }
}

$form = new form("", "Simpan Barang");

$form->addField("nama", "Nama Barang", "text", [], true);

$form->addField(
    "kategori",
    "Kategori",
    "select",
    [
        "Komputer" => "Komputer",
        "Elektronik" => "Elektronik",
        "Hand Phone" => "Hand Phone"
    ],
    true
);

$form->addField("harga_jual", "Harga Jual", "text", [], true);
$form->addField("harga_beli", "Harga Beli", "text", [], true);
$form->addField("stok", "Stok", "text", [], true);
$form->addField("gambar", "Gambar Barang", "file");

?>

<h2>Tambah Barang</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php $form->displayForm(); ?>

<a href="/lab10_php_oop/barang/index">Kembali</a>
