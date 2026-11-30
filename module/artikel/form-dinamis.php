
<?php

$judul = "";
$kategori = "";
$status = "";
$tag = [];
$isi = "";
$pesan = "";
$error = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $tag = $_POST["tag"] ?? [];
    $isi = trim($_POST["isi"] ?? "");

    // Validasi server-side
    if ($judul === "") {
        $error[] = "Judul artikel wajib diisi.";
    }

    if ($kategori === "") {
        $error[] = "Kategori wajib dipilih.";
    }

    if ($status === "") {
        $error[] = "Status wajib dipilih.";
    }

    if (!is_array($tag) || count($tag) === 0) {
        $error[] = "Pilih minimal satu tag.";
        $tag = [];
    }

    if ($isi === "") {
        $error[] = "Isi artikel wajib diisi.";
    }

    // Jika tidak ada kesalahan
    if (empty($error)) {
        $pesan = "Validasi berhasil! Semua data sudah terisi.";
    }
}

// Membuat object Form
$form = new form("", "Periksa Form");

// Field judul
$form->addField(
    "judul",
    "Judul Artikel",
    "text",
    ["value" => $judul]
);

// Field kategori
$form->addField(
    "kategori",
    "Kategori",
    [
        "type" => "select",
        "value" => $kategori,
        "choices" => [
            "" => "-- Pilih Kategori --",
            "Teknologi" => "Teknologi",
            "Pendidikan" => "Pendidikan",
            "Bisnis" => "Bisnis"
        ]
    ]
);

// Field status
$form->addField(
    "status",
    "Status Artikel",
    [
        "type" => "radio",
        "value" => $status,
        "choices" => [
            "Draft" => "Draft",
            "Terbit" => "Terbit"
        ]
    ]
);

// Field tag
$form->addField(
    "tag[]",
    "Tag Artikel",
    [
        "type" => "checkbox",
        "value" => $tag,
        "choices" => [
            "PHP" => "PHP",
            "OOP" => "OOP",
            "Web" => "Web Programming",
            "Database" => "Database"
        ]
    ]
);

// Field isi
$form->addField(
    "isi",
    "Isi Artikel",
    "textarea",
    ["value" => $isi]
);

?>

<h2>Latihan B - Form Dinamis Artikel</h2>

<?php if (!empty($error)): ?>
    <div style="color:red;">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            <?php foreach ($error as $item): ?>
                <li><?php echo htmlspecialchars($item); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($pesan !== ""): ?>
    <p style="color:green;">
        <?php echo htmlspecialchars($pesan); ?>
    </p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<p>
    <a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>
</p>
