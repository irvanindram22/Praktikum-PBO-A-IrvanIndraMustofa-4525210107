# Struktur proyek PHP

```text
php/
├── composer.json
├── composer.lock
├── main.php
├── laporan_buku.txt
├── src/
│   ├── Model/
│   ├── Repository/
│   ├── Service/
│   ├── Util/
│   ├── denda/
│   └── exception/
├── tests/
└── vendor/                 dibuat oleh Composer, tidak perlu di-commit
```

Composer memakai pemetaan PSR-4 `"Perpustakaan\\": "src/"`. Nama namespace dan
huruf besar-kecil folder harus sama, misalnya `Perpustakaan\Model\Buku` berada
di `src/Model/Buku.php`.

## Menjalankan

Dari folder `php`:

```bash
composer install
php main.php
.\vendor\bin\phpunit.bat tests
```
