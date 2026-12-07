# LAPORAN PRAKTIKUM 11 – PHP OOP DAN FRAMEWORK MODULAR

## Identitas Mahasiswa

| Keterangan | Data |
|---|---|
| **Nama** | M. Fahmi Abdul Basith |
| **NIM** | 312510260 |
| **Mata Kuliah** | Pemrograman Web |
| **Praktikum** | 11 – PHP OOP dan Framework Modular |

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

![Struktur Direktori Project](gambar/direstory2.png)

**Screenshot template aplikasi:**

![Tampilan Template Aplikasi Modular](gambar/aplikasi.png)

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

![Tampilan Data Barang](gambar/databarang.png)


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

---

# BAGIAN II – UPDATE PRAKTIKUM 11: AUTENTIKASI DAN MANAJEMEN SESI PHP

## 12. Identitas dan Capaian Praktikum 11

Praktikum 11 merupakan kelanjutan dari base project Praktikum 10. Project yang digunakan tetap project yang sama, yaitu project PHP OOP dan Framework Modular. Praktikum ini menambahkan fitur autentikasi dan manajemen sesi tanpa menghapus class `Form`, class `Database`, konfigurasi, front controller, routing, direktori module, template, serta fitur CRUD yang telah dibuat pada Praktikum 10.

**Tujuan Praktikum 11:**

1. Memahami autentikasi, otorisasi, session, dan cookie.
2. Mengembangkan registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Mengelola session PHP dan membatasi akses route berdasarkan status login/role.
5. Mengintegrasikan fitur autentikasi dengan Database, router, module, dan template Praktikum 10.

## 13. Struktur Project Setelah Update

Pertahankan struktur Praktikum 10. Praktikum 11 menambahkan class `Auth.php`, modul `auth`, dan modul `dashboard`, serta memperluas class Database.

```text
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php                 # Baru pada Praktikum 11
├── module/
│   ├── artikel/                 # Dipertahankan dari Praktikum 10
│   ├── barang/                  # Dipertahankan dari Praktikum 10
│   ├── auth/                    # Baru pada Praktikum 11
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   └── dashboard/               # Baru pada Praktikum 11
│       └── index.php
└── template/
    ├── header.php
    ├── sidebar.php              # Diperbarui
    └── footer.php
```

Nama folder project boleh tetap `lab10_php_oop` jika itu yang digunakan sebelumnya. Sesuaikan `RewriteBase` pada `.htaccess` dan seluruh URL contoh dengan nama folder project sebenarnya.

## 14. Konsep Autentikasi dan Session

| Istilah | Penjelasan | Contoh pada project |
|---|---|---|
| Autentikasi | Memastikan identitas pengguna. | Memeriksa email dan password. |
| Otorisasi | Menentukan hak akses pengguna. | Hanya pengguna login membuka dashboard. |
| Session | Data sementara di server yang diacu session ID. | Menyimpan id, nama, email, dan role. |
| Cookie | Data kecil yang disimpan browser. | Browser menyimpan cookie session ID. |
| Password hash | Representasi satu arah password. | `password_hash()` dan `password_verify()`. |

Alur autentikasi: browser mengirim kredensial, server mencari akun, `password_verify()` memeriksa password, session dibuat, lalu route terproteksi dapat diakses. Logout menghapus data session dan menghentikan session.

**Prinsip keamanan:**

- Jangan menyimpan password asli; simpan hasil `password_hash()`.
- Gunakan `password_verify()` untuk memeriksa password.
- Gunakan prepared statement untuk query yang menerima input.
- Panggil `session_start()` sebelum HTML/output.
- Regenerasi session ID setelah login dengan `session_regenerate_id(true)`.
- Periksa autentikasi di sisi server pada setiap route terlindungi.
- Gunakan `htmlspecialchars()` saat menampilkan data pengguna.

## 15. Persiapan Database

Praktikum 10 memperkenalkan tabel `users` dengan kolom `id`, `nama`, dan `email`. Tambahkan `password_hash` dan `role` pada tabel yang sama.

Jika tabel belum berisi data, jalankan SQL berikut pada database `latihan_oop`:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Jika tabel sudah memiliki baris, lakukan migrasi bertahap: tambahkan `password_hash` sebagai nullable, isi hash yang valid untuk akun lama, lalu ubah menjadi `NOT NULL`. Jangan isi dengan password teks biasa. Pastikan kolom email memiliki indeks `UNIQUE`.

Struktur akhir minimum tabel `users`:

| Kolom | Tipe/Keterangan |
|---|---|
| `id` | Primary key |
| `nama` | Nama pengguna |
| `email` | Email pengguna, UNIQUE |
| `password_hash` | VARCHAR(255), menyimpan hash password |
| `role` | VARCHAR(20), default `user` |

## 16. Memperluas Class Database

Buka `class/Database.php` dari Praktikum 10. Pertahankan constructor, properti koneksi, konfigurasi, serta method CRUD yang telah dibuat. Tambahkan dua method berikut ke dalam class sebelum kurung kurawal penutup. Contoh ini menggunakan properti koneksi `$this->conn`, sesuaikan jika nama properti pada project berbeda.

```php
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    // Registrasi publik selalu memberikan role user.
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
    return $stmt->execute();
}
```

Contoh memakai MySQLi `get_result()` yang tersedia pada instalasi dengan mysqlnd. Jika lingkungan tidak mendukungnya, gunakan `bind_result()` dan `fetch()`. Jangan mengganti seluruh class Database Praktikum 10.

## 17. Membuat Class Auth

Buat file `class/Auth.php` untuk memusatkan pemeriksaan status login dan role. Class ini mengasumsikan session sudah dimulai oleh `index.php`.

```php
<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
```

Ganti `/lab10_php_oop` dengan nama folder project sebenarnya. Jika menggunakan virtual host atau root domain, sesuaikan URL redirect.

## 18. Memperbarui Front Controller dan Routing

Buka `index.php` Praktikum 10. Pastikan `session_start()` berada paling awal, sebelum template menghasilkan output. Muat `Auth.php` dan daftarkan route autentikasi ke whitelist. Pertahankan seluruh route CRUD yang sudah ada.

Tambahkan pemanggilan file class:

```php
session_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
```

Tambahkan route berikut ke dalam array `$routes` yang sudah ada:

```php
"auth/register" => __DIR__ . "/module/auth/register.php",
"auth/login"    => __DIR__ . "/module/auth/login.php",
"auth/logout"   => __DIR__ . "/module/auth/logout.php",
"dashboard/index" => __DIR__ . "/module/dashboard/index.php",
```

Tambahkan route yang memerlukan login ke `$protectedRoutes`:

```php
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
```

Sesuaikan daftar route dengan file yang benar-benar ada. Tambahkan route hapus jika fitur tersebut tersedia dan lindungi route perubahan data. Router tetap menggunakan whitelist; jangan membentuk path file langsung dari input URL.

## 19. Membuat Modul Registrasi

Buat `module/auth/register.php`. Form menerima nama, email, password, dan konfirmasi password. Password di-hash sebelum disimpan.

```php
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();

            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>

<h2>Registrasi Pengguna</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<form method="post">
    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" minlength="8" required>

    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>
<p><a href="/lab10_php_oop/auth/login">Sudah punya akun? Login</a></p>
```

HTML native digunakan agar `required`, `minlength`, dan tipe email terlihat jelas. Class Form Praktikum 10 tetap dapat digunakan, termasuk field password. Validasi server-side tetap wajib.

## 20. Membuat Modul Login

Buat `module/auth/login.php`. Login mengambil pengguna berdasarkan email dan memeriksa password dengan `password_verify()`.

```php
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);

            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];

            header("Location: /lab10_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>

<h2>Login</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<form method="post">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>
<p><a href="/lab10_php_oop/auth/register">Belum punya akun? Registrasi</a></p>
```

Pesan gagal dibuat umum agar aplikasi tidak membocorkan apakah email tertentu terdaftar. Jangan menyimpan password atau `password_hash` ke session.

## 21. Dashboard dan Logout

### 21.1 Dashboard terproteksi

Buat `module/dashboard/index.php`. Route dashboard harus masuk ke `$protectedRoutes` sehingga pengguna yang belum login diarahkan ke login.

```php
<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang,
<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<a href="/lab10_php_oop/auth/logout">Logout</a>
```

### 21.2 Logout

Buat `module/auth/logout.php` untuk menghapus data session dan cookie session.

```php
<?php
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
header("Location: /lab10_php_oop/auth/login");
exit;
```

Untuk latihan dasar, logout ditunjukkan melalui route. Pada aplikasi produksi, operasi yang mengubah state sebaiknya menggunakan POST dan token CSRF.

## 22. Menyesuaikan Navigasi Template

Buka `template/sidebar.php`. Tampilkan menu sesuai status login. Menyembunyikan menu bukan pengganti pemeriksaan akses di router. Contoh inti sesuai modul:

```php
<nav>
    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
        <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
        <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
        <a href="/lab10_php_oop/auth/logout">Logout</a>
    <?php else: ?>
        <a href="/lab10_php_oop/auth/login">Login</a>
        <a href="/lab10_php_oop/auth/register">Registrasi</a>
    <?php endif; ?>
</nav>
```

Menu Barang dan menu Praktikum 10 lainnya dapat tetap dipertahankan sesuai route yang tersedia pada project. Pastikan `Auth.php` dimuat oleh `index.php` sebelum `template/sidebar.php` disertakan.

## 23. Pengujian dan Skenario Praktikum

| No. | Skenario | Hasil yang diharapkan |
|---:|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil. |
| 2 | Registrasi data kosong/email tidak valid | Validasi server menolak data. |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak. |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar. |
| 5 | Registrasi valid | Data tersimpan; password berupa hash. |
| 6 | Login password salah | Login ditolak dengan pesan umum. |
| 7 | Login benar | Session dibuat dan dashboard terbuka. |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login. |
| 9 | Refresh dashboard | Status login tetap aktif. |
| 10 | Logout lalu akses dashboard | Session berakhir; akses ditolak. |
| 11 | Akses route tak terdaftar | Router menampilkan 404. |
| 12 | Role user membuka route admin | Server menolak dengan 403. |

### 23.1 Pengujian hash password

Buka tabel `users` melalui phpMyAdmin. Kolom `password_hash` harus berisi hash (format dapat diawali `$2y$` atau format lain sesuai `PASSWORD_DEFAULT`), bukan password asli.

### 23.2 Pengayaan role

Tambahkan route `admin/kelola` ke whitelist dan panggil `Auth::requireRole('admin')` pada modul tersebut atau melalui aturan router. Atur role akun uji melalui phpMyAdmin; jangan menyediakan pilihan admin pada form registrasi publik.

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
```

Ganti email contoh dengan email akun pengujian yang benar-benar dibuat.

## 24. Latihan dan Tugas Pengembangan

1. Integrasikan fitur ke project Praktikum 10 milik sendiri; pertahankan halaman CRUD, class Form, class Database, template, dan routing.
2. Tambahkan menu login dan registrasi saat pengguna belum login.
3. Batasi halaman tambah, ubah, dan hapus data agar hanya dapat diakses setelah login.
4. Tambahkan halaman profil yang menampilkan nama, email, dan role dari session.
5. Tambahkan aturan role admin untuk satu route pengelolaan.
6. Pastikan pengguna tidak dapat memilih role admin pada registrasi publik.
7. Perbarui README.md dengan struktur, skema `users`, dan daftar route.

## 25. Debugging dan Permasalahan Umum

| Gejala | Kemungkinan penyebab | Pemeriksaan/perbaikan |
|---|---|---|
| Headers already sent | `session_start()`/`header()` setelah output. | Pindahkan `session_start()` ke awal `index.php`; cek spasi/BOM. |
| Session tidak bertahan | Session tidak dimulai pada request. | Pastikan `session_start()` melalui front controller setiap request. |
| Class Auth not found | File belum dimuat/path salah. | Periksa `require_once` dan `__DIR__`. |
| Login selalu gagal | Kolom/hash tidak sesuai. | Periksa `password_hash` dan `password_verify()`. |
| Duplicate email | Email sudah ada/unique index. | Periksa akun dan tangani duplikasi. |
| Dashboard tetap terbuka | Route tidak dilindungi/session belum dihapus. | Periksa `$protectedRoutes` dan logout. |
| 403 untuk semua akun | Role session/database tidak sesuai. | Periksa nilai role. |
| 404 route auth | Route belum terdaftar/URL rewrite salah. | Periksa whitelist, `RewriteBase`, `mod_rewrite`, dan `PATH_INFO`. |


## 26. Pertanyaan Pemahaman

**1. Apa perbedaan autentikasi dan otorisasi?**

Autentikasi adalah proses memverifikasi identitas pengguna, sedangkan otorisasi adalah proses menentukan hak akses pengguna.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**

Karena password dapat diketahui orang lain jika database bocor. Oleh karena itu, password harus disimpan dalam bentuk hash.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**

- `password_hash()` digunakan untuk mengenkripsi password menjadi hash.
- `password_verify()` digunakan untuk mencocokkan password dengan hash yang tersimpan.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**

Untuk memulai atau melanjutkan session. Dipanggil sebelum output karena PHP perlu mengirimkan header HTTP.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**

Untuk membuat ID session baru dan menghapus ID lama agar lebih aman dari serangan session fixation.

**6. Data apa yang layak disimpan ke session?**

ID pengguna, nama, email, dan role. Password tidak boleh disimpan dalam session.

**7. Mengapa route dashboard harus diperiksa di sisi server?**

Agar hanya pengguna yang sudah login yang dapat mengakses dashboard, termasuk ketika membuka URL secara langsung.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**

Menyembunyikan menu hanya menghilangkan tampilan menu, sedangkan membatasi route mencegah pengguna membuka halaman tanpa izin.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**

Agar pengguna tidak dapat mendaftarkan diri sebagai administrator dan memperoleh hak akses yang tidak semestinya.

**10. Jelaskan alur login hingga dashboard ditampilkan.**

1. Pengguna membuka halaman login.
2. Memasukkan email dan password.
3. Sistem memeriksa data pengguna di database.
4. Password diverifikasi menggunakan `password_verify()`.
5. Jika benar, sistem membuat session dan mengganti ID session.
6. Pengguna diarahkan ke dashboard.
7. Dashboard memeriksa session dan menampilkan informasi pengguna.


## 29. Kesimpulan Praktikum 11

Praktikum 11 mengembangkan base project Praktikum 10 dengan menambahkan autentikasi dan manajemen sesi menggunakan PHP. Fitur yang dipelajari meliputi registrasi dengan password hash, login menggunakan `password_verify()`, logout, pengelolaan session, pembatasan route, serta pengaturan hak akses berdasarkan role. Seluruh fitur tersebut diintegrasikan ke dalam class Database, class Auth, front controller, module, dan template yang sudah tersedia dari Praktikum 10. Fitur lama seperti CRUD dan struktur modular tetap dipertahankan.


