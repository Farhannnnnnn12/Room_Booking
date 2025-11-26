# Langkah-Langkah Instalasi Sistem Booking Ruangan Kampus

## Persiapan

1. Pastikan PostgreSQL sudah terinstall dan berjalan
2. Pastikan PHP >= 8.2, Composer, dan Node.js sudah terinstall

## Langkah 1: Setup Database PostgreSQL

1. Buka PostgreSQL (pgAdmin atau command line)
2. Buat database baru:
```sql
CREATE DATABASE booking_ruangan;
```

3. Catat informasi koneksi:
   - Host: biasanya `localhost` atau `127.0.0.1`
   - Port: biasanya `5432`
   - Database: `booking_ruangan`
   - Username: (username PostgreSQL Anda)
   - Password: (password PostgreSQL Anda)

## Langkah 2: Konfigurasi Environment

1. Buka file `.env` di root project
2. Update konfigurasi database:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=booking_ruangan
DB_USERNAME=username_postgresql_anda
DB_PASSWORD=password_postgresql_anda
```

## Langkah 3: Install Dependencies

```bash
composer install
npm install
```

## Langkah 4: Generate Application Key

```bash
php artisan key:generate
```

## Langkah 5: Jalankan Migrations

```bash
php artisan migrate
```

Ini akan membuat tabel-tabel berikut:
- `users` (dengan kolom role)
- `rooms`
- `bookings`

## Langkah 6: Seed Database

```bash
php artisan db:seed
```

Ini akan membuat:
- 1 Admin user
- 1 Dosen user
- 2 Mahasiswa users
- 5 Ruangan contoh

## Langkah 7: Build Assets

```bash
npm run build
```

## Langkah 8: Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Login dengan Akun Default

### Sebagai Admin:
- Email: `admin@kampus.ac.id`
- Password: `password`
- Akses: Full access, bisa manage ruangan dan approve/reject booking

### Sebagai Dosen:
- Email: `ahmad@kampus.ac.id`
- Password: `password`
- Akses: Bisa membuat booking ruangan

### Sebagai Mahasiswa:
- Email: `budi@kampus.ac.id` atau `siti@kampus.ac.id`
- Password: `password`
- Akses: Bisa membuat booking ruangan

## Fitur yang Tersedia

### Untuk Semua User (setelah login):
1. **Lihat Daftar Ruangan** (`/rooms`)
   - Melihat semua ruangan yang tersedia
   - Melihat detail ruangan termasuk jadwal pemesanan

### Untuk Mahasiswa/Dosen:
1. **Buat Pemesanan** (`/bookings/create`)
   - Pilih ruangan
   - Pilih tanggal dan waktu
   - Isi tujuan pemesanan
   - Sistem akan otomatis cek tabrakan jadwal

2. **Lihat Pemesanan Saya** (`/bookings`)
   - Melihat semua pemesanan yang sudah dibuat
   - Status: Menunggu, Disetujui, atau Ditolak

3. **Edit/Batalkan Pemesanan**
   - Hanya bisa edit/batalkan jika status masih "Menunggu"

### Untuk Admin:
1. **Manage Ruangan** (`/rooms`)
   - Tambah, Edit, Hapus ruangan
   - Set ruangan aktif/non-aktif

2. **Dashboard Admin** (`/admin/dashboard`)
   - Statistik: Total ruangan, ruangan aktif, total booking, pending booking
   - Daftar pemesanan yang menunggu persetujuan
   - Tombol untuk approve/reject pemesanan

3. **Lihat Semua Pemesanan** (`/admin/bookings`)
   - Melihat semua pemesanan dari semua user

## Validasi yang Diterapkan

1. **Validasi Booking:**
   - Tanggal tidak boleh di masa lalu
   - Waktu selesai harus setelah waktu mulai
   - Cek tabrakan jadwal dengan booking yang sudah disetujui
   - Ruangan harus aktif

2. **Authorization:**
   - Hanya Admin yang bisa CRUD ruangan
   - Hanya Admin yang bisa approve/reject booking
   - User hanya bisa edit/hapus booking sendiri jika masih pending

## Troubleshooting

### Error: "SQLSTATE[HY000] [2002] Connection refused"
- Pastikan PostgreSQL service berjalan
- Cek host dan port di file `.env`

### Error: "SQLSTATE[42P01] Undefined table"
- Pastikan migrations sudah dijalankan: `php artisan migrate`

### Error: "Class 'App\Models\Room' not found"
- Jalankan: `composer dump-autoload`

### Error saat login
- Pastikan seeder sudah dijalankan: `php artisan db:seed`
- Pastikan menggunakan email dan password yang benar

## Catatan Penting

1. **Password Default**: Semua akun default menggunakan password `password`. **PENTING**: Ganti password di production!

2. **Database**: Pastikan backup database secara berkala

3. **Security**: 
   - Jangan commit file `.env` ke repository
   - Gunakan environment variables untuk production
   - Update password default sebelum deploy

## Struktur File Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php      # Controller untuk admin
│   │   ├── AuthController.php       # Controller untuk login/logout
│   │   ├── BookingController.php    # Controller untuk booking
│   │   └── RoomController.php       # Controller untuk ruangan
│   ├── Middleware/
│   │   └── AdminMiddleware.php      # Middleware untuk cek admin
│   └── Requests/
│       ├── StoreBookingRequest.php  # Validasi booking
│       ├── StoreRoomRequest.php      # Validasi ruangan
│       └── UpdateRoomRequest.php     # Validasi update ruangan
├── Models/
│   ├── Booking.php                  # Model Booking
│   ├── Room.php                     # Model Room
│   └── User.php                     # Model User (dengan role)
└── Policies/
    ├── BookingPolicy.php            # Policy untuk booking
    └── RoomPolicy.php               # Policy untuk ruangan

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php    # Migration users (dengan role)
│   ├── 2025_11_20_034649_create_rooms_table.php    # Migration rooms
│   └── 2025_11_20_034658_create_bookings_table.php # Migration bookings
└── seeders/
    └── DatabaseSeeder.php           # Seeder untuk data awal

resources/views/
├── layouts/
│   └── app.blade.php                # Layout utama
├── auth/
│   └── login.blade.php              # Halaman login
├── rooms/
│   ├── index.blade.php              # Daftar ruangan
│   ├── create.blade.php             # Form tambah ruangan
│   ├── edit.blade.php               # Form edit ruangan
│   └── show.blade.php               # Detail ruangan (dengan kalender)
├── bookings/
│   ├── index.blade.php              # Daftar pemesanan user
│   ├── create.blade.php             # Form buat pemesanan
│   ├── edit.blade.php               # Form edit pemesanan
│   └── show.blade.php               # Detail pemesanan
└── admin/
    └── dashboard.blade.php          # Dashboard admin
```

## Next Steps (Opsional)

1. **Email Notifications**: Tambahkan notifikasi email saat booking disetujui/ditolak
2. **Calendar View**: Implementasi kalender visual yang lebih interaktif
3. **Export Report**: Fitur export laporan pemesanan
4. **Recurring Booking**: Fitur pemesanan berulang
5. **Room Images**: Upload gambar untuk ruangan

