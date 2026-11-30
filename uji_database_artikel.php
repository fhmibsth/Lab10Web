
<?php

require_once __DIR__ . "/class/Database.php";

$db = new Database();

// Membuat teks uji dengan tanda kutip dan karakter khusus
$judul = "Uji Database " . uniqid() . " - 'PHP OOP'";
$isi = "Pengujian tanda kutip: ' dan karakter khusus: & < >";

// 1. INSERT
echo "<h2>1. Pengujian Insert</h2>";

if ($db->insertArticle($judul, $isi)) {

    echo "<p style='color:green'>Artikel berhasil ditambahkan.</p>";

    // 2. Membaca artikel yang baru ditambahkan
    $artikels = $db->getAllArticles();
    $idArtikel = null;

    foreach ($artikels as $artikel) {
        if ($artikel["judul"] === $judul) {
            $idArtikel = (int)$artikel["id"];
            break;
        }
    }

    if ($idArtikel !== null) {

        echo "<p>ID artikel: " . $idArtikel . "</p>";

        // 3. UPDATE
        echo "<h2>2. Pengujian Update</h2>";

        $judulBaru = $judul . " - Diubah";
        $isiBaru = "Isi berhasil diubah dengan tanda kutip ' dan simbol &.";

        if ($db->updateArticle($idArtikel, $judulBaru, $isiBaru)) {
            echo "<p style='color:green'>Artikel berhasil diperbarui.</p>";
        } else {
            echo "<p style='color:red'>Artikel gagal diperbarui.</p>";
        }

        // 4. Membaca hasil update
        echo "<h2>3. Membaca Hasil Update</h2>";

        $hasil = $db->getArticleById($idArtikel);

        echo "<p>Judul: " .
            htmlspecialchars($hasil["judul"]) . "</p>";

        echo "<p>Isi: " .
            htmlspecialchars($hasil["isi"]) . "</p>";

        // 5. DELETE
        echo "<h2>4. Pengujian Delete</h2>";

        if ($db->deleteArticle($idArtikel)) {
            echo "<p style='color:green'>Artikel uji berhasil dihapus.</p>";
        } else {
            echo "<p style='color:red'>Artikel uji gagal dihapus.</p>";
        }

    } else {
        echo "<p style='color:red'>Artikel uji tidak ditemukan.</p>";
    }

} else {
    echo "<p style='color:red'>Insert artikel gagal.</p>";
}

$db->close();

?>
