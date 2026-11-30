
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        try {
            $db = new Database();

            if ($db->insertArticle($judul, $isi)) {
                $pesan = "Artikel berhasil ditambahkan.";
            } else {
                $pesan = "Artikel gagal ditambahkan.";
            }

            $db->close();

        } catch (Throwable $e) {
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}

$form = new Form("", "Simpan Artikel");

$form->addField("judul", "Judul Artikel");
$form->addField("isi", "Isi Artikel", "textarea");
?>

<h2>Tambah Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php $form->displayForm(); ?>

<a href="/lab10_php_oop/artikel/index">Kembali</a>
