# Sistem Booking Ruangan Kampus

Aplikasi web untuk sistem pemesanan ruangan kampus menggunakan Laravel dan PostgreSQL.

## Fitur Utama

- **Autentikasi & Role**: Mahasiswa, Dosen, dan Admin
- **CRUD Ruangan**: Manajemen data ruangan (Nama, Kapasitas, Fasilitas)
- **Kalender Ketersediaan**: Melihat jadwal ketersediaan ruangan
- **Form Pemesanan**: Booking dengan validasi (cek tabrakan jadwal)
- **Dashboard Admin**: Menyetujui atau menolak pemesanan

## Konsep Laravel yang Digunakan

- **Eloquent Relationships**: User -> Booking, Room -> Booking
- **Middleware**: AdminMiddleware untuk akses admin
- **Form Request Validation**: Validasi form dengan cek konflik jadwal
- **Policies/Gates**: Authorization (hanya Admin yang bisa approve/reject)

## Persyaratan

- PHP >= 8.2
- Composer
- PostgreSQL
- Node.js & NPM

## Instalasi

1. Clone repository atau extract project
2. Install dependencies:
```bash
composer install
npm install
```

3. Copy file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Konfigurasi database di file `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

6. Buat database PostgreSQL:
```sql
CREATE DATABASE nama_database;
```

7. Jalankan migrations:
```bash
php artisan migrate
```

8. Jalankan seeder untuk data awal:
```bash
php artisan db:seed
```

9. Build assets:
```bash
npm run build
```

10. Jalankan server:
```bash
php artisan serve
```

## Akun Default

Setelah menjalankan seeder, akun berikut tersedia:

### Admin
- Email: `admin@kampus.ac.id`
- Password: `password`

### Dosen
- Email: `ahmad@kampus.ac.id`
- Password: `password`

### Mahasiswa
- Email: `budi@kampus.ac.id` atau `siti@kampus.ac.id`
- Password: `password`

## Struktur Database

### Users
- `id`, `name`, `email`, `password`, `role` (student/lecturer/admin), `timestamps`

### Rooms
- `id`, `name`, `capacity`, `facilities`, `is_active`, `timestamps`

### Bookings
- `id`, `user_id`, `room_id`, `booking_date`, `start_time`, `end_time`, `purpose`, `status` (pending/approved/rejected), `admin_notes`, `timestamps`

## Routes

### Public
- `GET /` - Redirect ke dashboard
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `POST /logout` - Logout

### Protected (Auth Required)
- `GET /dashboard` - Dashboard berdasarkan role
- `GET /rooms` - Daftar ruangan
- `GET /rooms/create` - Form tambah ruangan (Admin only)
- `POST /rooms` - Simpan ruangan (Admin only)
- `GET /rooms/{room}` - Detail ruangan
- `GET /rooms/{room}/edit` - Form edit ruangan (Admin only)
- `PUT /rooms/{room}` - Update ruangan (Admin only)
- `DELETE /rooms/{room}` - Hapus ruangan (Admin only)
- `GET /bookings` - Daftar pemesanan user
- `GET /bookings/create` - Form buat pemesanan
- `POST /bookings` - Simpan pemesanan
- `GET /bookings/{booking}` - Detail pemesanan
- `GET /bookings/{booking}/edit` - Form edit pemesanan
- `PUT /bookings/{booking}` - Update pemesanan
- `DELETE /bookings/{booking}` - Batalkan pemesanan

### Admin Only
- `GET /admin/dashboard` - Dashboard admin
- `GET /admin/bookings` - Semua pemesanan
- `POST /admin/bookings/{booking}/approve` - Setujui pemesanan
- `POST /admin/bookings/{booking}/reject` - Tolak pemesanan

## Validasi

### Booking Validation
- Cek tabrakan jadwal dengan booking yang sudah disetujui
- Validasi tanggal tidak boleh di masa lalu
- Validasi waktu selesai harus setelah waktu mulai
- Validasi ruangan harus aktif

## Authorization

- **Admin**: Bisa CRUD ruangan, approve/reject booking, lihat semua booking
- **Lecturer/Student**: Bisa membuat booking, lihat/edit/hapus booking sendiri (jika masih pending)
- **Semua User**: Bisa melihat daftar ruangan dan detail ruangan

## Development

Jalankan development server dengan hot reload:
```bash
npm run dev
php artisan serve
```

## Testing

Jalankan tests:
```bash
php artisan test
```

## License

MIT
