
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    // Menambahkan data
    if ($db->insertUser("Fahmi", "fahmi@example.com")) {
        echo "Data berhasil ditambahkan.<br>";
    }

    // Membaca seluruh data
    $users = $db->getAllUsers();

    echo "<h3>Daftar Pengguna</h3>";

    foreach ($users as $user) {
        echo "ID: " . $user["id"] . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br><br>";
    }

    $db->close();

} catch (Throwable $e) {
    echo "Terjadi kesalahan. Periksa database dan konfigurasi.";
}
?>
