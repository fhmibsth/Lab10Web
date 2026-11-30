
<?php
$db = new Database();

$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArticleById($id);

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan.</h2>";
} else {

    $pesan = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $judul = trim($_POST["judul"] ?? "");
        $isi = trim($_POST["isi"] ?? "");

        if ($judul === "" || $isi === "") {
            $pesan = "Judul dan isi wajib diisi.";
        } else {
            if ($db->updateArticle($id, $judul, $isi)) {
                $pesan = "Artikel berhasil diubah.";

                $artikel = $db->getArticleById($id);
            } else {
                $pesan = "Artikel gagal diubah.";
            }
        }
    }

    $form = new Form("", "Update Artikel");

    $form->addField("id", "", "hidden", [
        "value" => $id
    ]);

    $form->addField("judul", "Judul Artikel");
    $form->addField("isi", "Isi Artikel", "textarea");
?>

<h2>Ubah Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Judul Artikel</label><br>
    <input type="text" name="judul" required
           value="<?= htmlspecialchars($artikel["judul"]) ?>">

    <br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" required><?= htmlspecialchars($artikel["isi"]) ?></textarea>

    <br>

    <button type="submit">Update Artikel</button>
</form>

<?php
}

$db->close();
?>
```

Pada halaman ubah ini, kita menggunakan nilai artikel yang sudah diambil dari database agar data sebelumnya bisa ditampilkan dan diedit.

### Langkah 6. Buat module/artikel/hapus.php

<CodeBlock language="php" editable>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int)($_POST["id"] ?? 0);

    if ($id > 0) {
        $db = new Database();

        if ($db->deleteArticle($id)) {
            echo "<h2>Artikel berhasil dihapus.</h2>";
        } else {
            echo "<h2>Artikel gagal dihapus.</h2>";
        }

        $db->close();
    } else {
        echo "<h2>ID artikel tidak valid.</h2>";
    }

} else {
    echo "<h2>Permintaan tidak valid.</h2>";
}
?>

<br>

<a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>
