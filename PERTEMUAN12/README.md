# Sistem Perpustakaan — Praktikum PBO

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Irvan Indra Mustofa |
| **NPM** | 4525210107 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 12 — Prinsip SOLID dan Design Pattern Dasar |
| **Tanggal** | Kamis, 19 November 2026 |

Repositori ini berisi implementasi sistem perpustakaan dalam dua bahasa: Java
dengan Maven dan PHP dengan Composer. Keduanya mendemonstrasikan pengelolaan
buku, anggota, peminjaman, stok, serta ekspor laporan. Implementasi Java juga
memakai repository, dependency injection, dan Strategy/Factory untuk aturan
denda; versi PHP memuat model koleksi buku dengan operasi fungsional.

## Struktur proyek

```text
Prak12/
├── README.md
├── composer.phar
├── images/
│   ├── RunJava.png
│   └── RunPhp.png
├── java/
│   ├── pom.xml
│   ├── laporan_buku.txt
│   ├── struktur.txt
│   └── src/
│       ├── main/java/id/ac/univpancasila/perpustakaan/
│       │   ├── Main.java
│       │   ├── denda/
│       │   ├── exception/
│       │   ├── model/
│       │   ├── repository/
│       │   ├── service/
│       │   └── util/
│       └── test/java/id/ac/univpancasila/perpustakaan/
│           ├── repository/
│           └── service/
└── php/
    ├── composer.json
    ├── composer.lock
    ├── main.php
    ├── laporan_buku.txt
    ├── STRUKTUR.md
    ├── TODO-composer.md
    ├── src/
    │   ├── Model/
    │   ├── Repository/
    │   ├── Service/
    │   ├── Util/
    │   ├── denda/
    │   └── exception/
    └── tests/
```

Folder `java/target/` dan `php/vendor/` berisi hasil build/dependensi yang
dibuat oleh Maven dan Composer. Keduanya bukan bagian dari source utama.

### Gambaran implementasi

- **Java:** `Main` menyediakan menu tambah buku, tambah anggota, peminjaman,
  dan laporan koleksi. `LibraryService` menggunakan `BookRepository` yang
  diimplementasikan oleh `InMemoryBookRepository`, serta menerima aturan denda
  melalui constructor. Paket `denda` berisi Strategy dan Factory untuk aturan
  denda anggota.
- **PHP:** `main.php` menjalankan demo peminjaman, penanganan kegagalan
  transaksi, operasi koleksi buku, dan ekspor laporan. Class di `src/`
  dikelompokkan menurut model, repository, service, utilitas, aturan denda,
  dan exception. Autoload memakai namespace PSR-4 `Perpustakaan\\` ke `src/`.
- Kedua program menyimpan hasil ekspor sebagai `laporan_buku.txt` pada folder
  tempat program dijalankan.

## Persyaratan

- Java 25 dan Maven
- PHP 8.2.4 atau lebih baru
- Composer

## Menjalankan dan menguji

Jalankan perintah dari folder proyek masing-masing.

### Java

```bash
cd java
mvn clean test
mvn exec:java
```

Program menampilkan menu interaktif di terminal. Pilih `0` untuk keluar dan
mengekspor laporan buku.

### PHP

```bash
cd php
composer install
php main.php
.\vendor\bin\phpunit.bat tests
```

Jika Composer tidak tersedia sebagai perintah global, gunakan `composer.phar`
yang ada di root repositori:

```bash
php ..\composer.phar install
```

## Hasil run

### Java

![Hasil run Java](images/RunJava.png)

### PHP

![Hasil run PHP](images/RunPhp.png)

## Kesimpulan

Proyek ini menerapkan konsep PBO melalui sistem perpustakaan dengan fitur
pengelolaan buku, anggota, peminjaman, dan laporan. Implementasi Java
menunjukkan pemisahan tanggung jawab melalui repository dan service,
dependency injection, serta Strategy dan Factory untuk aturan denda.
Implementasi PHP mendemonstrasikan alur peminjaman, penanganan exception,
autoload PSR-4, dan operasi fungsional pada koleksi buku. Kedua versi
memperlihatkan bagaimana konsep PBO dapat digunakan untuk membuat program
lebih terstruktur dan mudah dikembangkan.
