# Live Chat API

API live chat berbasis Laravel 12 dengan MariaDB/MySQL, database queue, dan Laravel Reverb untuk realtime messaging.

## Dokumentasi dan Demo

- Dokumentasi API: `http://127.0.0.1:8000/`
- Demo chat: `http://127.0.0.1:8000/demo`

Jika aplikasi dijalankan pada port atau domain lain, ganti host dan port sesuai konfigurasi lokal.

## Prasyarat

- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan npm.
- MariaDB/MySQL.
- Ekstensi PHP PDO MySQL.

## Instalasi

1. Masuk ke folder project:

   ```powershell
   cd C:\xampp\htdocs\uniccm-chat
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Buat file environment:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Generate application key:

   ```bash
   php artisan key:generate
   ```

5. Buat database `chat`:

   ```sql
   CREATE DATABASE chat
   CHARACTER SET utf8mb4
   COLLATE utf8mb4_unicode_ci;
   ```

6. Sesuaikan `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=chat
   DB_USERNAME=root
   DB_PASSWORD=

   QUEUE_CONNECTION=database
   BROADCAST_CONNECTION=reverb

   REVERB_APP_ID=live-chat
   REVERB_APP_KEY=live-chat-key
   REVERB_APP_SECRET=live-chat-secret
   REVERB_HOST=127.0.0.1
   REVERB_PORT=8080
   REVERB_SCHEME=http
   ```

7. Siapkan tabel database dengan salah satu opsi berikut.

   **Opsi A: import SQL**

   Import `db-chat.sql` dari root project ke database `chat`.

   Melalui phpMyAdmin:

   1. Pilih database `chat`.
   2. Buka tab **Import**.
   3. Pilih `db-chat.sql`.
   4. Klik **Import**.

   Melalui terminal:

   ```bash
   mysql -u root -p chat < db-chat.sql
   ```

   File SQL berisi struktur tabel dan data testing. Import akan menghapus tabel lama dengan nama yang sama.

   **Opsi B: migrasi Laravel**

   ```bash
   php artisan config:clear
   php artisan migrate
   ```

   Jangan menjalankan import SQL dan migrasi pada database yang sama.

8. Bersihkan cache konfigurasi:

   ```bash
   php artisan config:clear
   ```

## Menjalankan Aplikasi

Jalankan tiga proses pada terminal berbeda:

```bash
php artisan serve
```

```bash
php artisan queue:work --queue=chat
```

```bash
php artisan reverb:start
```

Atau jalankan seluruh proses dengan:

```bash
composer run dev
```

Queue worker wajib aktif agar create user, room, dan message diproses. Reverb wajib aktif agar pesan dikirim secara realtime.

## Endpoint API

| Method | Endpoint | Keterangan |
|---|---|---|
| `POST` | `/api/users` | Membuat user melalui queue |
| `GET` | `/api/users` | Menampilkan daftar user |
| `POST` | `/api/rooms` | Membuat room melalui queue |
| `GET` | `/api/rooms` | Menampilkan daftar room |
| `POST` | `/api/messages` | Mengirim pesan melalui queue |
| `GET` | `/api/rooms/{room}/messages` | Menampilkan pesan room |

Semua endpoint API menggunakan prefix `/api`.

## Contoh Request

### Create User

```bash
curl -X POST "http://127.0.0.1:8000/api/users" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"name\":\"Budi\",\"email\":\"budi@example.com\",\"password\":\"password123\"}"
```

### Create Room

```bash
curl -X POST "http://127.0.0.1:8000/api/rooms" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"name\":\"General\"}"
```

### Send Message

```bash
curl -X POST "http://127.0.0.1:8000/api/messages" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"room_id\":1,\"user_id\":1,\"message\":\"Halo!\"}"
```

### Read Users

```bash
curl "http://127.0.0.1:8000/api/users"
```

### Read Rooms

```bash
curl "http://127.0.0.1:8000/api/rooms"
```

### Read Messages

```bash
curl "http://127.0.0.1:8000/api/rooms/1/messages"
```

## Response

Endpoint create mengembalikan HTTP `202 Accepted`:

```json
{
  "status": "queued",
  "request_id": "8f14e45f-ea6f-4b58-85d7-3cde6ffb9a17",
  "message": "User creation has been queued."
}
```

Endpoint GET mengembalikan HTTP `200 OK`. Validasi gagal mengembalikan HTTP `422`.

## Realtime

Setelah message berhasil disimpan oleh queue, event `message.sent` dibroadcast ke channel publik:

```text
chat.room.{roomId}
```

Demo menggunakan Laravel Echo dan Pusher JS untuk menerima event tersebut. Pesan ditampilkan segera saat dikirim, lalu disinkronkan dengan event Reverb agar tidak duplikat. Jika Reverb terputus, demo menggunakan polling GET messages setiap 3 detik sebagai fallback.

## Testing

```bash
php artisan test
```

## Troubleshooting

- `SQLSTATE[HY000] [2002]`: pastikan MariaDB/MySQL aktif dan konfigurasi `.env` benar.
- Data tidak muncul setelah POST: pastikan queue worker aktif pada queue `chat`.
- Realtime gagal: pastikan `php artisan reverb:start` aktif dan port `8080` tidak digunakan aplikasi lain.
- HTTP `422`: periksa payload, email unik, password minimum 8 karakter, serta ID room dan user.
- HTTP `404` pada messages: pastikan room ID tersedia pada `GET /api/rooms`.
