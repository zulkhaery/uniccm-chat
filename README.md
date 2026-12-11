# Live Chat API

API live chat berbasis Laravel dengan database MariaDB/MySQL dan Laravel database queue.

## Dokumentasi API

Clone repo, jalankan `php artisan serve`, kemudian buka halaman dokumentasi API & demo chat di:

```text
https://localhost:xxxx
```

Ganti `xxxx` dengan port aplikasi yang aktif. Jika menggunakan `php artisan serve`, URL default adalah:

```text
http://127.0.0.1:8000
```

Demo menggunakan Bootstrap dan jQuery untuk:

- Membuat user.
- Membuat room.
- Memilih user dan room.
- Mengirim pesan.
- Membaca dan memperbarui pesan secara otomatis.

## Prasyarat

- PHP 8.2 atau lebih baru.
- Composer.
- MariaDB/MySQL.
- Ekstensi PHP PDO MySQL.

## Instalasi

1. Masuk ke folder project:

   ```bash
   cd C:\xampp\htdocs\uniccm-chat
   ```

2. Install dependency:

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

6. Sesuaikan konfigurasi database di `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=chat
   DB_USERNAME=root
   DB_PASSWORD=

   QUEUE_CONNECTION=database
   ```

7. Siapkan struktur database dengan salah satu cara berikut.

   **Opsi A - Import SQL (direkomendasikan untuk testing):**

   Import file `db-chat.sql` yang berada di root project ke database `chat`.

   Melalui phpMyAdmin:

   1. Pilih database `chat`.
   2. Buka tab **Import**.
   3. Pilih file `db-chat.sql`.
   4. Klik **Import**.

   Atau melalui terminal:

   ```bash
   mysql -u root -p chat < db-chat.sql
   ```

   Jika username atau password berbeda, sesuaikan perintah di atas.

   > File `db-chat.sql` berisi struktur tabel dan data testing. Import akan
   > menghapus tabel dengan nama yang sama sebelum membuatnya kembali.

   **Opsi B - Menggunakan migrasi Laravel:**

   ```bash
   php artisan config:clear
   php artisan migrate
   ```

   Jangan menjalankan kedua opsi bersamaan pada database yang sama. Pilih
   import SQL atau migrasi Laravel.

## Menjalankan Aplikasi

Buka dua terminal pada folder project.

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
php artisan queue:work --queue=chat
```

Queue worker wajib aktif agar request create user, room, dan message diproses.

## Endpoint API

| Method | Endpoint | Keterangan |
|---|---|---|
| `POST` | `/api/users` | Membuat user melalui queue |
| `GET` | `/api/users` | Menampilkan daftar user |
| `POST` | `/api/rooms` | Membuat room melalui queue |
| `GET` | `/api/rooms` | Menampilkan daftar room |
| `POST` | `/api/messages` | Mengirim pesan melalui queue |
| `GET` | `/api/rooms/{room}/messages` | Menampilkan pesan room |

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

Endpoint GET mengembalikan HTTP `200 OK`.

## Validasi

- User: `name` wajib, `email` valid dan unik, `password` minimal 8 karakter.
- Room: `name` wajib dan unik.
- Message: `room_id` dan `user_id` harus tersedia, `message` maksimal 10.000 karakter.

## Testing

```bash
php artisan test
```

## Realtime

WebSocket belum diimplementasikan. Kontrak endpoint realtime sementara adalah:

```text
ws://127.0.0.1:8000/ws/chat/{roomId}
```
