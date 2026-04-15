# Medify - Aplikasi Manajemen Items

Aplikasi manajemen items untuk Apotek/Medical dengan fitur CRUD, filter, dan export.

## Fitur

- **Master Items**
  - CRUD lengkap master items
  - Filter berdasarkan kode, nama, dan harga
  - Relasi many-to-many ke category items
  - Export ke Excel
  - Export ke PDF (detail & download)

- **Category Items**
  - CRUD lengkap category items
  - Filter berdasarkan kode dan nama
  - Relasi many-to-many ke master items
  - Export ke PDF

## Instalasi

### 1. Clone dan Install Dependencies

```bash
composer install
```

### 2. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Setup Database

Edit file `.env` sesuaikan konfigurasi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medify
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrate

```bash
php artisan migrate
```

Buat user admin untuk login:

```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@medify.com', 'password' => bcrypt('password')]);
```

### 5. Jalankan Aplikasi

```bash
php artisan serve
```

Akses di `http://127.0.0.1:8000`

## Login

- **URL**: `/login`
- **Email**: `admin@medify.com`
- **Password**: `password`

Atau buat user baru:

```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin User', 'email' => 'admin@medify.com', 'password' => bcrypt('password')]);
```

## Struktur Menu

- **Master Items** - `/master-items`
  - Tambah/Edit/Delete master items
  - Filter & Export Excel
  - Detail & Export PDF
- **Category Items** - `/category-items`
  - Tambah/Edit/Delete category items
  - Filter & Export PDF

## Tech Stack

- Laravel 9
- Bootstrap 5
- DataTables
- Maatwebsite Excel 3.1
- Barryvdh DomPDF

## Lisensi

MIT