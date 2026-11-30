
<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [

    // ROUTING ARTIKEL
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "artikel/form-dinamis" => __DIR__ . "/module/artikel/form-dinamis.php",

    // ROUTING BARANG
    "barang/index" => __DIR__ . "/module/barang/list.php",
    "barang/tambah" => __DIR__ . "/module/barang/add.php",
    "barang/ubah" => __DIR__ . "/module/barang/edit.php",
    "barang/hapus" => __DIR__ . "/module/barang/delete.php"
];

$routeKey = $module . "/" . $page;

// Tampilkan header
include __DIR__ . "/template/header.php";

// Periksa route
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Tampilkan footer
include __DIR__ . "/template/footer.php";
?>
