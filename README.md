# 🌍 Jejak Karbon: Sistem Pemantauan Jejak Karbon & Daur Ulang

Aplikasi web berbasis Laravel untuk mencatat emisi karbon harian, menghitungnya lewat kalkulator,
mengumpulkan **Poin Hijau** dari aksi daur ulang dan penanaman pohon, lalu menukarnya dengan reward.

**Fitur pembeda:** Carbon Budget Bulanan (status Aman/Waspada/Melebihi), Green Level
(Seedling, Sprout, Tree, Forest), dan simulator jumlah pohon untuk menetralkan emisi.

## Identitas Mahasiswa

| | |
|---|---|
| Nama | Amelia Suci Fitriani |
| No. Absen | 2025606601058 |
| Kelas | B |

## Teknologi

- PHP 8.1
- Laravel 10.50
- MySQL (XAMPP)
- Bootstrap 5.3, PHPUnit

## Fitur

- Autentikasi: login, logout, registrasi
- Role: Admin dan User (middleware `role`)
- Dashboard terpisah untuk admin dan user
- CRUD 4 entitas: Aktivitas Emisi, Aksi Offset, Faktor Emisi (admin), Reward (admin)
- Kalkulator karbon + simulator pohon
- Poin hijau otomatis dari aksi offset, penukaran reward
- Pencarian dan filter pada tabel data
- Laporan bulanan user dan admin (bisa dicetak)
- Validasi input dan aturan bisnis (poin tidak cukup, stok habis)

## Pemetaan 14 Materi PBO

| No | Konsep | Class | File |
|---|---|---|---|
| 1-2 | Class & Object | CarbonBudget, GreenLevel, CarbonConverter, EmissionSource, TransportEmission, RecyclingOffset | `app/Domain/` |
| 3 | Property & Method | CarbonBudget | `app/Domain/CarbonBudget.php` |
| 4 | Constructor & Destructor | CarbonBudget (`__construct`, `__destruct`) | `app/Domain/CarbonBudget.php` |
| 5 | Encapsulation | CarbonBudget (private + getter/setter), EmissionSource (protected) | `app/Domain/` |
| 6 | Inheritance | EmissionSource → TransportEmission, ElectricityEmission | `app/Domain/Emission/` |
| 7 | Polymorphism | override `calculate()`; RecyclingOffset vs TreePlantingOffset | `app/Domain/` |
| 8 | Abstraction | EmissionSource (abstract class) | `app/Domain/Emission/EmissionSource.php` |
| 9 | Interface | CarbonOffsetInterface | `app/Interfaces/CarbonOffsetInterface.php` |
| 10 | Static, Final, Trait | CarbonConverter (final + static), EmissionSourceFactory::make, FormatsCarbon | `app/Domain/`, `app/Traits/` |
| 11 | Exception Handling | InvalidEmissionInputException, InsufficientPointsException, RewardOutOfStockException | `app/Exceptions/` |
| 12 | Relasi Objek & DB | OffsetService, ReportService + relasi Eloquent | `app/Services/`, `app/Models/` |
| 13 | MVC & Service Layer | Route → Controller → Service → Domain/Model → View | `routes/`, `app/` |
| 14 | Testing & Publikasi | EmissionPolymorphismTest, CarbonBudgetTest, AccessControlTest, RewardRedemptionTest | `tests/` |

## Instalasi

```bash
git clone https://github.com/2025606601058-aml/pbo-laravel-12-jejakkarbon.git
cd pbo-laravel-12-jejakkarbon
composer install
cp .env.example .env
php artisan key:generate
```

1. Nyalakan **MySQL** di XAMPP, lalu buat database `jejakkarbon` lewat phpMyAdmin.
2. Atur `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
3. Jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

**Akun demo**

| Role | Email | Password |
|---|---|---|
| Admin | admin@jejakkarbon.test | password |
| User | amelia@jejakkarbon.test | password |

**Menjalankan test:** `php artisan test`

## Screenshot

### Sisi User
![Login](docs/login.png)
![Dashboard](docs/dashboard.png)
![Kalkulator](docs/calculator.png)
![Aktivitas](docs/activities.png)
![Reward](docs/rewards.png)
![Laporan](docs/report.png)

### Sisi Admin
![Dashboard Admin](docs/admin-dashboard.png)
![Faktor Emisi](docs/admin-factors.png)
![Kelola Reward](docs/admin-rewards.png)
![Laporan](docs/admin-report.png)

### Pengujian
![Hasil Test](docs/test.png)


## Video Demo

[Tonton di YouTube](https://youtube.com/...)