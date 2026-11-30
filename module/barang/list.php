
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new database();
$data_barang = $db->getAllBarang();

?>

<h2>Data Barang</h2>

<p>
    <a href="/lab10_php_oop/barang/tambah">+ Tambah Barang</a>
</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($data_barang)): ?>

        <?php foreach ($data_barang as $row): ?>

            <?php
            // Mengambil alamat gambar dari database
            $gambar = trim($row['gambar'] ?? '');

            // Menyesuaikan alamat gambar dengan folder project
            if ($gambar !== '') {
                $gambar = str_replace('\\', '/', $gambar);

                if (preg_match('/^https?:\/\//i', $gambar)) {
                    $gambarSrc = $gambar;
                } elseif (strpos($gambar, '/lab10_php_oop/') === 0) {
                    $gambarSrc = $gambar;
                } elseif (strpos($gambar, '/') === 0) {
                    $gambarSrc = '/lab10_php_oop' . $gambar;
                } else {
                    $gambarSrc = '/lab10_php_oop/' . ltrim($gambar, './');
                }
            }
            ?>

            <tr>

                <!-- GAMBAR BARANG -->
                <td>
                    <?php if (!empty($gambar)): ?>

                        <img
                            src="<?php echo htmlspecialchars($gambarSrc); ?>"
                            width="80"
                            height="80"
                            alt="Gambar barang"
                            style="object-fit: cover;"
                        >

                    <?php else: ?>

                        Tidak ada gambar

                    <?php endif; ?>
                </td>

                <!-- NAMA BARANG -->
                <td>
                    <?php echo htmlspecialchars($row['nama']); ?>
                </td>

                <!-- KATEGORI -->
                <td>
                    <?php echo htmlspecialchars($row['kategori']); ?>
                </td>

                <!-- HARGA JUAL -->
                <td>
                    Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?>
                </td>

                <!-- HARGA BELI -->
                <td>
                    Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?>
                </td>

                <!-- STOK -->
                <td>
                    <?php echo htmlspecialchars($row['stok']); ?>
                </td>

                <!-- AKSI -->
                <td>

                    <a href="/lab10_php_oop/barang/ubah?id=<?php echo (int)$row['id_barang']; ?>">
                        Ubah
                    </a>

                    <form
                        method="POST"
                        action="/lab10_php_oop/barang/hapus"
                        onsubmit="return confirm('Yakin ingin menghapus barang ini?');"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php echo (int)$row['id_barang']; ?>"
                        >

                        <button type="submit">Hapus</button>

                    </form>

                </td>

            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">
                Belum ada data barang.
            </td>
        </tr>

    <?php endif; ?>

</table>

<?php
$db->close();
?>
