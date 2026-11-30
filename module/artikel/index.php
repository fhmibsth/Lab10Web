
<?php
$db = new Database();
$artikels = $db->getAllArticles();
?>

<h2>Daftar Artikel</h2>

<a href="/lab10_php_oop/artikel/tambah">
    Tambah Artikel
</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Isi</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>

    <?php foreach ($artikels as $artikel): ?>
    <tr>
        <td><?= $no++ ?></td>

        <td>
            <?= htmlspecialchars($artikel["judul"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($artikel["isi"]) ?>
        </td>

        <td>
            <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$artikel["id"] ?>">
                Ubah
            </a>

            <form action="/lab10_php_oop/artikel/hapus" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus artikel?')">

                <input type="hidden" name="id"
                       value="<?= (int)$artikel["id"] ?>">

                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php $db->close(); ?>
