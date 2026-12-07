
<nav>
    <h3>Menu Utama</h3>

    <?php if (auth::check()): ?>

        <!-- MENU JIKA SUDAH LOGIN -->

        <a href="/lab10_php_oop/dashboard/index">
            Dashboard
        </a>

        <!-- MENU ARTIKEL -->
        <a href="/lab10_php_oop/artikel/index">
            Daftar Artikel
        </a>

        <a href="/lab10_php_oop/artikel/tambah">
            Tambah Artikel
        </a>

        <a href="/lab10_php_oop/artikel/form-dinamis">
            Latihan Form Dinamis
        </a>

        <!-- MENU BARANG -->
        <a href="/lab10_php_oop/barang/index">
            Daftar Barang
        </a>

        <!-- MENU MAHASISWA -->
        <a href="/lab10_php_oop/mahasiswa/index">
            Data Mahasiswa
        </a>

        <a href="/lab10_php_oop/barang/tambah">
            Tambah Barang
        </a>

        <!-- MENU LOGOUT -->
        <a href="/lab10_php_oop/auth/logout">
            Logout
        </a>
        
    <?php else: ?>

        <!-- MENU JIKA BELUM LOGIN -->

        <a href="/lab10_php_oop/auth/login">
            Login
        </a>

        <a href="/lab10_php_oop/auth/register">
            Registrasi
        </a>

    <?php endif; ?>

</nav>
