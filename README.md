# Vehicle Booking System

Aplikasi web untuk mengelola pemesanan kendaraan perusahaan dengan sistem approval berjenjang (Manager dan Admin).

---

## Teknologi yang Digunakan

* PHP : 8.2
* Framework : Laravel 11
* Database : MySQL
* Library Excel Export : Laravel Excel
* Frontend : Blade + Tailwind CSS

---

## Informasi Database

Database Name:

```
vehicle_booking
```

Import file database yang tersedia di folder:

```
database/vehicle_booking.sql
```

---

## Akun Login

| Role    | Username                                          | Password |
| ------- | ------------------------------------------------- | -------- |
| admin   | [Admin](admin1@gmail.com)                         | adminsatu|
| manager | [Manager](manager1@gmail.com)                     | managersatu|
| user    | [lunairo](lunaairoo@gmail.com)                    | kucing12345 |

---

## Fitur Aplikasi

* Login & Authentication
* Manajemen Kendaraan
* Manajemen Driver
* Pemesanan Kendaraan
* Approval Manager
* Approval Admin
* Dashboard Statistik
* Export Laporan Pemesanan Kendaraan ke Excel

---

## Cara Menjalankan Project

1. Clone repository

```
git clone https://github.com/Aliy08/vehicle-booking.git
```

2. Masuk ke folder project

```
cd vehicle-booking
```

3. Install dependency

```
composer install
```

4. Copy file environment

```
cp .env.example .env
```

5. Generate key Laravel

```
php artisan key:generate
```

6. Setup database di file `.env`

```
DB_DATABASE=vehicle_booking
DB_USERNAME=root
DB_PASSWORD=
```

7. Jalankan migration

```
php artisan migrate
```

8. Jalankan server

```
php artisan serve
```

Akses aplikasi di:

```
http://127.0.0.1:8000
```

---

## Author

Nama: Nabila Aliyyuanda
Project: Sistem Pemesanan Kendaraan (PKL)
