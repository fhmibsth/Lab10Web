# LAPORAN PRAKTIKUM 10 – PHP OOP DAN FRAMEWORK MODULAR

## Identitas Mahasiswa

| Keterangan | Data |
|---|---|
| **Nama** | M. Fahmi Abdul Basith |
| **NIM** | 312510260 |
| **Mata Kuliah** | Pemrograman Web |
| **Praktikum** | 10 – PHP OOP dan Framework Modular |

---

## 1. Deskripsi Praktikum

Praktikum 10 membahas penerapan **Object-Oriented Programming (OOP)** menggunakan PHP, pembuatan class library, pembuatan form dinamis, pengelolaan koneksi dan data MySQL, serta penyusunan aplikasi modular. Project ini menerapkan class dan object, class `Form`, class `Database`, pengelolaan data artikel dan barang, template, front controller, routing, dan URL rewrite melalui `.htaccess`.

## 2. Tujuan Praktikum

1. Memahami konsep class, object, property, method, constructor, dan visibility pada PHP.
2. Membuat object menggunakan operator `new` dan menjalankan method.
3. Membuat class library yang dapat digunakan kembali.
4. Membuat form dinamis dengan beberapa jenis input.
5. Mengelola koneksi dan operasi database menggunakan MySQLi.
6. Menyusun aplikasi menggunakan direktori class, module, template, dan konfigurasi.
7. Menerapkan front controller, routing, halaman 404, dan URL rewrite.

## 3. Perangkat dan Teknologi

- PHP
- MySQL / MariaDB
- Apache melalui XAMPP atau Laragon
- Visual Studio Code
- Browser
- Ekstensi PHP MySQLi

## 4. Langkah Praktikum dan Implementasi Kode

### Langkah 1 – Membuat Class dan Object Mobil

**File:** `mobil.php`

Pada langkah ini dibuat class `Mobil` dengan property `warna`, `merk`, dan `harga`. Property menggunakan visibility `private`. Constructor digunakan untuk memberikan nilai awal, sedangkan method `gantiWarna()` digunakan untuk mengubah warna mobil.

```php
<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

$mobilA->tampilkanInfo();
$mobilA->gantiWarna("Merah");
$mobilA->tampilkanInfo();
$mobilB->tampilkanInfo();
?>
```

**Hasil yang diharapkan:** dua object mobil mempunyai data masing-masing. Perubahan warna pada `$mobilA` tidak mengubah `$mobilB`.


### Langkah 2 – Membuat Class Mahasiswa

**File:** `mahasiswa.php`

Class `Mahasiswa` memiliki property NIM, nama, dan program studi. Constructor mengisi data setiap mahasiswa. Method `ubahProgramStudi()` mengubah program studi, sedangkan `tampilkanData()` menampilkan data mahasiswa.

```php
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$mahasiswa1 = new Mahasiswa("312510260", "Fahmi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("312510261", "Ramadan", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510262", "Ryan", "Manajemen Informatika");

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Sistem Informasi");
$mahasiswa1->tampilkanData();
?>
```

**Hasil yang diharapkan:** tiga object mahasiswa tampil dengan data berbeda dan program studi mahasiswa pertama dapat diubah.


### Langkah 3 – Membuat Class Produk

**File:** `class/produk.php` dan `uji_produk.php`

Class `Produk` mempunyai property kode, nama, harga, dan stok. Method `ubahHarga()` mengubah harga jika nilai tidak negatif, sedangkan `tambahStok()` menambah stok jika jumlah yang dimasukkan lebih dari nol.

```php
<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
            return true;
        }
        return false;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
            return true;
        }
        return false;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}
?>
```

Pemanggilan class pada `uji_produk.php`:

```php
<?php
require_once __DIR__ . "/class/Produk.php";

$produk = new Produk("BRG001", "Laptop Asus", 7500000, 10);
$produk->tampilkanInfo();

$produk->ubahHarga(7000000);
$produk->tambahStok(5);

$produk->tampilkanInfo();
?>
```

**Hasil yang diharapkan:** harga produk berubah menjadi Rp7.000.000 dan stok bertambah dari 10 menjadi 15.


### Langkah 4 – Membuat Class Library Form

**File:** `class/form.php`

Class `Form` digunakan untuk membuat elemen form secara dinamis. Pada project ini jenis input yang didukung meliputi text, textarea, select, radio, checkbox, password, date, hidden, dan file.

```php
<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox",
                    "password", "date", "hidden", "file"];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    // displayForm() menampilkan seluruh field yang sudah didaftarkan.
}
?>
```

> Kode di atas memperlihatkan bagian inti class. Implementasi lengkap method `displayForm()` terdapat pada file `class/form.php` di repository.

### Langkah 5 – Menggunakan Form Dinamis

**File:** `form_input.php`

File ini memanggil class `Form`, membuat object, lalu mendaftarkan field yang akan ditampilkan.

```php
<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_form.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date");
$form->addField("alamat", "Alamat Lengkap", "textarea");
?>

<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
```

**File penerima:** `proses_form.php`. File ini membaca data POST dan menampilkan kembali data menggunakan `htmlspecialchars()` agar input ditampilkan sebagai teks.

```php
<?php
function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "Nama: " . e($_POST["nama"] ?? "") . "<br>";
    echo "Email: " . e($_POST["email"] ?? "") . "<br>";
    echo "Jenis Kelamin: " . e($_POST["jenis_kelamin"] ?? "") . "<br>";
    echo "Agama: " . e($_POST["agama"] ?? "") . "<br>";
    echo "Tanggal Lahir: " . e($_POST["tanggal_lahir"] ?? "") . "<br>";
    echo "Alamat: " . e($_POST["alamat"] ?? "") . "<br>";

    foreach ($_POST["hobi"] ?? [] as $hobi) {
        echo e($hobi) . " ";
    }
}
?>
```


### Langkah 6 – Konfigurasi dan Koneksi Database

**File:** `config.php`

Konfigurasi database utama yang digunakan oleh class `Database` adalah:

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
?>
```

**File:** `class/database.php`

Constructor membuat koneksi MySQLi berdasarkan konfigurasi tersebut.

```php
public function __construct()
{
    require __DIR__ . '/../config.php';

    $this->conn = new mysqli(
        $config["host"],
        $config["username"],
        $config["password"],
        $config["db_name"]
    );

    if ($this->conn->connect_error) {
        throw new RuntimeException("Koneksi database OOP gagal.");
    }

    $this->conn->set_charset("utf8mb4");
}
```

**Pengujian koneksi:** `cek_database.php` memanggil class Database.

```php
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
    $db->close();
} catch (Throwable $e) {
    echo "Koneksi database gagal: " . htmlspecialchars($e->getMessage());
}
?>
```

Project juga memiliki konfigurasi database barang terpisah pada `config/database.php` dengan nama database `latihan1`. Sesuaikan konfigurasi tersebut dengan database lokal yang digunakan.


### Langkah 7 – Operasi Database dengan Prepared Statement

Class `Database` menyediakan operasi data untuk tabel `users`, `artikel`, dan `data_barang`. Contoh method untuk menyimpan user menggunakan prepared statement:

```php
public function insertUser($nama, $email)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $nama, $email);
    return $stmt->execute();
}
```

Contoh method untuk menambahkan artikel:

```php
public function insertArticle($judul, $isi)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $judul, $isi);
    return $stmt->execute();
}
```

Prepared statement membantu memisahkan perintah SQL dari nilai input yang dikirimkan pengguna.

### Langkah 8 – Membuat Aplikasi Modular dan Template

Project memisahkan file class, module, template, konfigurasi, dan helper. Template digunakan bersama agar tampilan halaman lebih konsisten.

Contoh pemanggilan sidebar pada `template/header.php`:

```php
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>
```

Contoh navigasi pada `template/sidebar.php`:

```php
<nav>
    <a href="/lab10_php_oop/artikel/index">Data Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <a href="/lab10_php_oop/barang/index">Data Barang</a>
</nav>
```

**Screenshot struktur folder:** project menyertakan gambar struktur direktori berikut.

![Struktur Direktori Project](gambar/direstory.png)

**Screenshot template aplikasi:**

![Tampilan Template Aplikasi Modular](gambar/template.png)

### Langkah 9 – Membuat Routing dan Front Controller

**File:** `index.php`

File `index.php` menjadi pintu masuk aplikasi. Router membaca `PATH_INFO`, menentukan module dan page, lalu memeriksa route pada daftar yang diizinkan.

```php
<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "artikel/form-dinamis" => __DIR__ . "/module/artikel/form-dinamis.php",
    "barang/index" => __DIR__ . "/module/barang/list.php",
    "barang/tambah" => __DIR__ . "/module/barang/add.php",
    "barang/ubah" => __DIR__ . "/module/barang/edit.php",
    "barang/hapus" => __DIR__ . "/module/barang/delete.php"
];

$routeKey = $module . "/" . $page;
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
```

**File:** `.htaccess`

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab10_php_oop/

    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d

    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

Pastikan `mod_rewrite` aktif di Apache dan `AllowOverride` mengizinkan `.htaccess`. Nilai `RewriteBase` harus sesuai dengan nama folder project.

### Langkah 10 – Menguji CRUD Artikel dan Barang

Project menyediakan modul artikel dan barang. Contoh proses tambah artikel pada `module/artikel/tambah.php` memeriksa data POST, kemudian memanggil method `insertArticle()`.

```php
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
            $pesan = $db->insertArticle($judul, $isi)
                ? "Artikel berhasil ditambahkan."
                : "Artikel gagal ditambahkan.";
            $db->close();
        } catch (Throwable $e) {
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}
?>
```

Untuk barang, halaman `module/barang/list.php` mengambil data melalui method `getAllBarang()` dan menampilkan data dalam tabel.

**Screenshot hasil CRUD barang dari project:**

![Tampilan Data Barang](gambar/crud.png)


## 5. Struktur Folder Project

```text
lab10_php_oop/
├── .htaccess
├── README.md
├── index.php
├── config.php
├── cek_database.php
├── form_input.php
├── proses_form.php
├── mobil.php
├── mahasiswa.php
├── uji_produk.php
├── uji_database.php
├── uji_database_artikel.php
├── tambah_user.php
├── class/
│   ├── database.php
│   ├── form.php
│   └── produk.php
├── config/
│   └── database.php
├── helpers/
│   └── functions.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   ├── hapus.php
│   │   └── form-dinamis.php
│   └── barang/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
├── modules/
│   ├── auth/
│   ├── barang/
│   └── user/
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── views/
├── latihan/
├── assets/
│   └── css/
├── gambar/
└── screenshots/
```

**Keterangan:** router pada `index.php` saat ini mengarah ke folder `module/` (tunggal). Folder `modules/` (jamak) juga terdapat di dalam arsip sebagai bagian project, tetapi bukan folder tujuan route yang didaftarkan pada router utama.

## 6. Cara Menjalankan Project

1. Install XAMPP atau Laragon.
2. Jalankan Apache dan MySQL.
3. Ekstrak folder `lab10_php_oop` ke `C:\xampp\htdocs\` (XAMPP) atau `C:\laragon\www\` (Laragon).
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dan tabel sesuai query yang digunakan oleh file `class/database.php`.
6. Sesuaikan koneksi pada `config.php` dan `config/database.php`.
7. Buka `http://localhost/lab10_php_oop/` melalui browser.

## 7. Konfigurasi Database

Project ini menggunakan dua konfigurasi:

### Database utama

File `config.php` menggunakan database `latihan_oop` dengan host `localhost`, username `root`, dan password kosong secara default. Tabel yang dipanggil pada kode utama meliputi `users` dan `artikel`.

Contoh SQL tabel user dan artikel:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL
);
```

### Database barang

File `config/database.php` menggunakan database `latihan1`. Class Database mengakses tabel `data_barang` dengan kolom `id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, dan `gambar`. Pastikan struktur tabel sesuai query yang digunakan pada class dan modul barang.

**Penting:** sesuaikan konfigurasi dengan MySQL lokal. Jangan menyimpan password database produksi di repository publik.

## 8. Daftar Route

| URL route | Fungsi |
|---|---|
| `/artikel/index` | Menampilkan daftar artikel |
| `/artikel/tambah` | Menampilkan dan memproses form tambah artikel |
| `/artikel/ubah` | Mengubah artikel |
| `/artikel/hapus` | Route penghapusan artikel |
| `/artikel/form-dinamis` | Menampilkan latihan form dinamis artikel |
| `/barang/index` | Menampilkan daftar barang |
| `/barang/tambah` | Menambahkan barang |
| `/barang/ubah` | Mengubah barang |
| `/barang/hapus` | Menghapus barang |

Contoh URL lengkap: `http://localhost/lab10_php_oop/artikel/index`.

## 9. Pengujian

- [ ] Membuka `mobil.php` dan memeriksa perubahan warna object.
- [ ] Membuka `mahasiswa.php` dan memeriksa tiga object mahasiswa.
- [ ] Membuka `uji_produk.php` dan memeriksa perubahan harga serta stok.
- [ ] Membuka `form_input.php`, mengisi seluruh field, dan mengirim form.
- [ ] Membuka `cek_database.php` dan memeriksa koneksi database.
- [ ] Menguji operasi database user dan artikel.
- [ ] Menguji halaman daftar, tambah, dan ubah artikel.
- [ ] Menguji halaman daftar, tambah, dan ubah barang.
- [ ] Mengakses route yang tidak terdaftar dan memeriksa respons 404.

## 10. Catatan Hasil Pemeriksaan Project

- `module/artikel/hapus.php` dan `module/barang/delete.php` pada arsip yang diperiksa masih kosong. Route hapus sudah didaftarkan di `index.php`, tetapi implementasi penghapusan melalui kedua file tersebut perlu dilengkapi dan diuji.
- Class `Database` sudah menyediakan method `close()` untuk menutup koneksi utama dan koneksi barang.
- Project memakai dua database, yaitu `latihan_oop` dan `latihan1`; keduanya perlu disiapkan sesuai konfigurasi masing-masing.
- Folder `modules/` dan `module/` berbeda. Router utama menggunakan `module/`.

## 11. Kesimpulan

Praktikum 10 memberikan pemahaman mengenai penerapan konsep OOP pada PHP melalui pembuatan class dan object, constructor, property, method, serta visibility. Class `Form` digunakan untuk membangun form secara dinamis, sedangkan class `Database` digunakan untuk mengelola koneksi dan operasi data MySQL. Project juga menerapkan struktur modular, template, front controller, routing, dan URL rewrite sehingga pengelolaan kode aplikasi menjadi lebih terstruktur.