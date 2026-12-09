# RPS REIS — Premium Gaming Rental Platform

Backend REST API penyewaan PlayStation menggunakan Laravel, PHP 8.4+, MySQL, Sanctum, Repository Pattern, Service Layer, dan OOP.

> Paket ini adalah **starter backend terstruktur**. Buat project Laravel 12/13 yang kompatibel dengan PHP 8.4, lalu salin isi folder ini ke root project Laravel. Jalankan migration dan test setelah konfigurasi lokal.

## Teknologi
- Laravel (versi yang kompatibel dengan PHP 8.4)
- PHP 8.4+
- MySQL
- Laravel Sanctum
- PHPUnit
- Postman
- PlantUML

## Instalasi
```bash
composer create-project laravel/laravel rps-reis
cd rps-reis
composer require laravel/sanctum
php artisan install:api
```
Salin seluruh isi paket ke root project Laravel (gabungkan folder `app`, `bootstrap`, `database`, `docs`, `routes`, `tests`, dan `postman`).

Buat database MySQL `rps_reis`, lalu atur `.env`:
```env
APP_NAME="RPS REIS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rps_reis
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:
```bash
php artisan key:generate
php artisan migrate --seed
php artisan route:list --path=api
php artisan test
php artisan serve
```

## Akun demo hasil seeder
- Admin: `admin@rpsreis.test` / `password`
- Pelanggan: `customer@rpsreis.test` / `password`

Ganti password demo sebelum deployment.

## Arsitektur
`Route -> Middleware/Auth -> FormRequest -> Controller -> Service -> Repository Interface -> Repository Eloquent -> MySQL`

Domain logic dipisah ke `app/Domain`. Controller hanya menjadi adapter HTTP. Repository menangani persistensi. Service mengatur use case dan transaksi database.

## Endpoint awal
| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/auth/register` | Publik |
| POST | `/api/auth/login` | Publik |
| POST | `/api/auth/logout` | Auth |
| GET | `/api/profile` | Auth |
| PUT | `/api/profile` | Auth |
| GET | `/api/playstations` | Publik |
| GET | `/api/playstations/{id}` | Publik |
| POST | `/api/playstations` | Admin |
| PUT | `/api/playstations/{id}` | Admin |
| DELETE | `/api/playstations/{id}` | Admin |
| GET | `/api/games` | Publik |
| POST | `/api/games` | Admin |
| GET | `/api/rentals` | Auth (data sendiri; admin semua) |
| POST | `/api/rentals` | Customer |
| GET | `/api/rentals/{id}` | Auth |
| POST | `/api/payments` | Customer |
| POST | `/api/payments/{id}/verify` | Admin |
| POST | `/api/returns` | Admin |
| GET | `/api/reports` | Admin |

## Aturan domain yang diterapkan
- Rental memiliki detail melalui composition.
- Jadwal unit dicek agar tidak bertabrakan.
- Durasi harus positif.
- Harga dihitung berdasarkan jam dan tarif unit.
- Pembayaran diverifikasi admin.
- Denda keterlambatan dihitung per jam (pembulatan ke atas).
- Pengembalian rusak mengubah status unit menjadi maintenance.
- Status rental memiliki transisi yang dibatasi enum.

## OOP yang tersedia
- Abstract class `UserAccount`, turunan `AdminAccount` dan `CustomerAccount`.
- Composition `Rental` memiliki `RentalDetail`.
- `RentalCalculatorInterface` dengan implementasi hourly dan daily.
- `RentalStatus` enum dengan behavior.
- Custom exceptions dengan data kontekstual.
- Constructor dependency injection dan binding repository.

## Testing
Test yang disediakan adalah baseline dan harus dijalankan pada lingkungan project:
```bash
php artisan test
```
Jangan mencantumkan klaim semua test lulus sebelum perintah tersebut benar-benar dijalankan.

## Kelompok
- Anggota 1: Rayza Aqsha Aditya — 4525210101
- Anggota 2: Irvan Indra Mustofa — 4525210107

Pembagian kerja dan riwayat commit harus mencerminkan kontribusi asli masing-masing anggota.

## Catatan pengembangan
Paket ini menyediakan fondasi implementasi, endpoint inti, skema database, seeder, test, diagram, dan collection Postman. Sebelum sidang, lakukan audit endpoint, authorization, race condition transaksi, dan uji integrasi lengkap pada database MySQL.

## Menjalankan dan Menguji REST API Melalui CMD (cURL)

RPS REIS menyediakan REST API yang dapat diuji langsung melalui Command Prompt (CMD) Windows menggunakan perintah `curl`.

### 1. Jalankan Laravel Server

Buka CMD, masuk ke folder project:

```cmd
cd C:\xampp\htdocs\rps-reis\rps-reis
```

Jalankan server Laravel:

```cmd
php artisan serve
```

Pastikan server berjalan pada:

```text
http://127.0.0.1:8000
```

Biarkan terminal server tetap terbuka.

### 2. Buka CMD Baru

Buka jendela CMD kedua untuk menjalankan perintah pengujian API.

Tentukan base URL:

```cmd
set BASE_URL=http://127.0.0.1:8000
```

### 3. Pengujian Login Admin

Kirim request login menggunakan akun admin:

```cmd
curl -i -X POST %BASE_URL%/api/auth/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"admin@rpsreis.test\",\"password\":\"password\"}"
```

Jika berhasil, API akan mengembalikan respons JSON yang berisi informasi akun dan token autentikasi.

Simpan token yang diperoleh untuk pengujian endpoint yang membutuhkan autentikasi.

### 4. Simpan Token Admin

Masukkan token hasil login ke variabel CMD:

```cmd
set ADMIN_TOKEN=MASUKKAN_TOKEN_ADMIN
```

Contoh penggunaan header autentikasi:

```cmd
-H "Authorization: Bearer %ADMIN_TOKEN%"
```

### 5. Pengujian Login Customer

Kirim request login customer:

```cmd
curl -i -X POST %BASE_URL%/api/auth/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"customer@rpsreis.test\",\"password\":\"password\"}"
```

Simpan token customer:

```cmd
set TOKEN=MASUKKAN_TOKEN_CUSTOMER
```

### 6. Pengujian Endpoint API

**A. Melihat profil pengguna**

```cmd
curl -i %BASE_URL%/api/profile -H "Accept: application/json" -H "Authorization: Bearer %TOKEN%"
```

**B. Melihat daftar PlayStation**

```cmd
curl -i %BASE_URL%/api/playstations -H "Accept: application/json"
```

**C. Melihat detail PlayStation**

```cmd
curl -i %BASE_URL%/api/playstations/1 -H "Accept: application/json"
```

**D. Melihat daftar game**

```cmd
curl -i %BASE_URL%/api/games -H "Accept: application/json"
```

**E. Melihat daftar penyewaan customer**

```cmd
curl -i %BASE_URL%/api/rentals -H "Accept: application/json" -H "Authorization: Bearer %TOKEN%"
```

**F. Melihat detail penyewaan**

```cmd
curl -i %BASE_URL%/api/rentals/3 -H "Accept: application/json" -H "Authorization: Bearer %TOKEN%"
```

Angka `3` merupakan ID penyewaan yang ingin dilihat. Ganti sesuai ID data yang tersedia.

### 7. Pengujian Hak Akses Admin

Contoh melihat laporan menggunakan token admin:

```cmd
curl -i %BASE_URL%/api/reports -H "Accept: application/json" -H "Authorization: Bearer %ADMIN_TOKEN%"
```

Contoh menambahkan PlayStation menggunakan token admin:

```cmd
curl -i -X POST %BASE_URL%/api/playstations -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer %ADMIN_TOKEN%" -d "{\"name\":\"PS5\",\"price_per_hour\":25000,\"stock\":5}"
```

Sesuaikan struktur JSON dengan field validasi pada aplikasi.

### 8. Pengujian Logout

Gunakan token pengguna yang ingin di-logout:

```cmd
curl -i -X POST %BASE_URL%/api/auth/logout -H "Accept: application/json" -H "Authorization: Bearer %TOKEN%"
```

### 9. Memahami Hasil Respons API

Opsi `-i` digunakan agar CMD menampilkan HTTP status code beserta response header dan body.

| HTTP Status | Keterangan |
|---|---|
| 200 OK | Request berhasil |
| 201 Created | Data berhasil dibuat |
| 401 Unauthorized | Belum login atau token tidak valid |
| 403 Forbidden | Pengguna tidak memiliki hak akses |
| 404 Not Found | Data atau endpoint tidak ditemukan |
| 422 Unprocessable Content | Data tidak memenuhi validasi |

### 10. Pengujian Tanpa Token

Contoh mengakses profil tanpa autentikasi:

```cmd
curl -i %BASE_URL%/api/profile -H "Accept: application/json"
```

Endpoint yang membutuhkan autentikasi seharusnya menolak request tersebut dengan status `401 Unauthorized`.

### 11. Catatan Penggunaan CMD

- Jalankan server Laravel terlebih dahulu sebelum mengirim request.
- Gunakan CMD Windows untuk contoh perintah di atas.
- `%TOKEN%` merupakan variabel token customer.
- `%ADMIN_TOKEN%` merupakan variabel token admin.
- Token harus diperoleh melalui login, bukan diketik secara sembarang.
- Jangan membagikan token autentikasi kepada orang lain.
- ID data seperti `/rentals/3` harus disesuaikan dengan data yang tersedia di database.

kalo mau liat code tanpa harus keluar
contoh :
type app\Http\Controllers\Api\PaymentController.php