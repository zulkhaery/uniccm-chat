<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Live Chat API Docs</title>
        <style>
            :root {
                color-scheme: light;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: #172033;
                background: #f4f7fb;
                line-height: 1.65;
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                margin: 0;
            }

            header {
                padding: 64px 24px;
                color: #fff;
                background: linear-gradient(135deg, #312e81, #4f46e5);
            }

            header > div,
            main {
                width: min(1080px, 100%);
                margin: 0 auto;
            }

            header p {
                max-width: 760px;
                margin-bottom: 0;
                color: #e0e7ff;
            }

            h1 {
                margin: 0 0 12px;
                font-size: clamp(2rem, 5vw, 3.5rem);
                line-height: 1.15;
            }

            h2 {
                margin: 0 0 16px;
            }

            h3 {
                margin: 0 0 10px;
            }

            main {
                padding: 40px 24px 64px;
            }

            nav {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 24px;
            }

            nav a {
                padding: 8px 12px;
                border: 1px solid #c7d2fe;
                border-radius: 999px;
                color: #3730a3;
                background: #fff;
                font-size: 0.9rem;
                font-weight: 600;
                text-decoration: none;
            }

            .card {
                margin-bottom: 24px;
                padding: 24px;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                background: #fff;
                box-shadow: 0 12px 32px rgb(15 23 42 / 6%);
            }

            .notice {
                border-left: 4px solid #f59e0b;
                background: #fffbeb;
            }

            .success {
                border-left: 4px solid #059669;
                background: #ecfdf5;
            }

            .steps {
                margin: 0;
                padding-left: 24px;
            }

            .steps li {
                margin-bottom: 18px;
            }

            .table-wrap {
                overflow-x: auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                padding: 14px;
                border-bottom: 1px solid #e2e8f0;
                text-align: left;
                vertical-align: top;
            }

            th {
                color: #475569;
                background: #f8fafc;
                font-size: 0.82rem;
                letter-spacing: 0.05em;
                text-transform: uppercase;
            }

            code {
                padding: 2px 6px;
                border-radius: 5px;
                color: #3730a3;
                background: #eef2ff;
                font-family: "Cascadia Code", Consolas, monospace;
            }

            .method {
                display: inline-block;
                min-width: 54px;
                padding: 4px 8px;
                border-radius: 999px;
                color: #fff;
                background: #4f46e5;
                font-size: 0.76rem;
                font-weight: 700;
                text-align: center;
            }

            .method.get {
                background: #0f766e;
            }

            .grid {
                display: grid;
                gap: 16px;
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            }

            .grid article {
                padding: 18px;
                border-radius: 12px;
                background: #f8fafc;
            }

            pre {
                overflow-x: auto;
                margin: 12px 0 0;
                padding: 16px;
                border-radius: 12px;
                color: #e2e8f0;
                background: #0f172a;
                line-height: 1.55;
            }

            ul {
                padding-left: 20px;
            }

            .endpoint {
                margin-bottom: 28px;
                padding-bottom: 28px;
                border-bottom: 1px solid #e2e8f0;
            }

            .endpoint:last-child {
                margin-bottom: 0;
                padding-bottom: 0;
                border-bottom: 0;
            }
        </style>
    </head>
    <body>
        <header>
            <div>
                <h1>Live Chat API DOCS</h1>
                <p>
                    Dibuat untuk keperluan testing dalam rangka proses rekrutmen PT. UNICCM. 
                </p>
            </div>
        </header>

        <main>
            <nav aria-label="Navigasi dokumentasi">
                <a href="{{ route('demo') }}">Buka Demo Chat</a>
                <a href="#setup">Setup</a>
                <a href="#jalankan">Menjalankan API</a>
                <a href="#testing">Testing API</a>
                <a href="#endpoint">Endpoint</a>
                <a href="#technical">Technical Spec</a>
                <a href="#troubleshooting">Troubleshooting</a>
            </nav>

            <section class="card notice">
                <strong>Tujuan dokumen ini:</strong>
                Memungkinkan tester menginstal project dari awal, menjalankan database dan
                queue, lalu menguji seluruh endpoint tanpa mengetahui struktur internal project.
            </section>

            <section class="card" id="setup">
                <h2>1. Prasyarat dan Instalasi</h2>
                <div class="grid">
                    <article>
                        <h3>Software wajib</h3>
                        <ul>
                            <li>PHP 8.2 atau lebih baru dengan ekstensi PDO MySQL.</li>
                            <li>Composer.</li>
                            <li>XAMPP / MariaDB 10.11 atau MySQL 8.</li>
                            <li>Git atau file project yang sudah tersedia.</li>
                        </ul>
                    </article>
                    <article>
                        <h3>Terminal yang digunakan</h3>
                        <ul>
                            <li>Windows PowerShell atau Command Prompt.</li>
                            <li>Pastikan <code>php</code> dan <code>composer</code> dapat dijalankan dari terminal.</li>
                            <li>Untuk XAMPP, jalankan Apache tidak diperlukan untuk API; hanya MariaDB yang dibutuhkan.</li>
                        </ul>
                    </article>
                </div>

                <ol class="steps">
                    <li>
                        Masuk ke folder project:
                        <pre>cd C:\xampp\htdocs\uniccm-chat</pre>
                    </li>
                    <li>
                        Install dependency PHP:
                        <pre>composer install</pre>
                    </li>
                    <li>
                        Buat file konfigurasi dari contoh:
                        <pre>Copy-Item .env.example .env</pre>
                        Jika file <code>.env</code> sudah ada, jangan menimpa atau mengganti nilainya.
                    </li>
                    <li>
                        Buat application key:
                        <pre>php artisan key:generate</pre>
                    </li>
                    <li>
                        Buat database MariaDB/MySQL bernama <code>chat</code> melalui phpMyAdmin
                        atau SQL:
                        <pre>CREATE DATABASE chat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</pre>
                    </li>
                    <li>
                        Ubah bagian database pada file <code>.env</code>:
                        <pre>DB_CONNECTION=mysql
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
REVERB_SCHEME=http</pre>
                        Sesuaikan username dan password dengan konfigurasi MariaDB/MySQL lokal.
                    </li>
                    <li>
                        Siapkan struktur database dengan salah satu cara berikut.
                        <p><strong>Opsi A - Import SQL (direkomendasikan untuk testing):</strong></p>
                        <p>
                            Pilih database <code>chat</code> di phpMyAdmin, buka tab
                            <code>Import</code>, lalu pilih file <code>db-chat.sql</code>
                            dari folder root project dan klik <code>Import</code>.
                        </p>
                        <pre>mysql -u root -p chat &lt; db-chat.sql</pre>
                        <p>
                            File SQL berisi struktur tabel dan data testing. Import akan
                            menghapus tabel dengan nama yang sama sebelum membuatnya kembali.
                        </p>
                        <p><strong>Opsi B - Menggunakan migrasi Laravel:</strong></p>
                        <pre>php artisan config:clear
php artisan migrate</pre>
                        Migrasi membuat tabel users, rooms, messages, jobs, job_batches, dan failed_jobs.
                        <p>
                            Jangan menjalankan import SQL dan migrasi pada database yang sama.
                            Pilih salah satu opsi.
                        </p>
                    </li>
                </ol>
            </section>

            <section class="card" id="jalankan">
                <h2>2. Menjalankan API untuk Testing</h2>
                <p>Buka tiga terminal pada folder project dan jalankan perintah berikut.</p>

                <h3>Terminal 1 - API server</h3>
                <pre>php artisan serve</pre>
                <p>Base URL default adalah <code>http://127.0.0.1:8000</code>.</p>

                <h3>Terminal 2 - Queue worker</h3>
                <pre>php artisan queue:work --queue=chat</pre>
                <p>
                    Worker wajib aktif. Tanpa worker, request create akan diterima tetapi data
                    belum masuk database.
                </p>

                <h3>Terminal 3 - Laravel Reverb</h3>
                <pre>php artisan reverb:start</pre>
                <p>
                    Reverb wajib aktif agar pesan baru dikirim ke semua client pada room
                    yang sama secara realtime.
                </p>

                <p>
                    Alternatif: jalankan server, queue, Reverb, dan Vite sekaligus dengan
                    <code>composer run dev</code>.
                </p>

                <div class="card success">
                    <strong>Siap testing jika:</strong>
                    server menampilkan URL API, worker menampilkan <code>Listening for new jobs</code>,
                    dan Reverb menampilkan <code>Starting server</code>.
                </div>
            </section>

            <section class="card" id="testing">
                <h2>3. Alur Testing API</h2>
                <p>
                    Gunakan Postman, Insomnia, atau curl. Header untuk seluruh request POST
                    adalah <code>Content-Type: application/json</code> dan
                    <code>Accept: application/json</code>.
                </p>

                <ol class="steps">
                    <li>
                        Buat user:
                        <pre>curl -X POST "http://127.0.0.1:8000/api/users" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"name\":\"Budi\",\"email\":\"budi@example.com\",\"password\":\"password123\"}"</pre>
                        Response yang diharapkan: HTTP <code>202 Accepted</code>.
                    </li>
                    <li>
                        Tunggu beberapa detik, lalu baca daftar user:
                        <pre>curl "http://127.0.0.1:8000/api/users"</pre>
                    </li>
                    <li>
                        Buat room:
                        <pre>curl -X POST "http://127.0.0.1:8000/api/rooms" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"name\":\"General\"}"</pre>
                    </li>
                    <li>
                        Ambil ID room dan user dari response <code>GET /api/rooms</code>
                        dan <code>GET /api/users</code>, lalu kirim message:
                        <pre>curl -X POST "http://127.0.0.1:8000/api/messages" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"room_id\":1,\"user_id\":1,\"message\":\"Halo!\"}"</pre>
                    </li>
                    <li>
                        Baca daftar room:
                        <pre>curl "http://127.0.0.1:8000/api/rooms"</pre>
                    </li>
                    <li>
                        Baca pesan room:
                        <pre>curl "http://127.0.0.1:8000/api/rooms/1/messages"</pre>
                    </li>
                </ol>

                <p>
                    Karena create bersifat asynchronous, response <code>202 Accepted</code>
                    hanya menandakan request masuk queue. Tunggu worker menyelesaikan job,
                    kemudian gunakan endpoint GET untuk memverifikasi data.
                </p>
            </section>

            <section class="card" id="endpoint">
                <h2>4. Referensi Endpoint</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Endpoint</th>
                                <th>Request</th>
                                <th>Response</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="method">POST</span></td>
                                <td><code>/api/users</code></td>
                                <td>name, email, password</td>
                                <td>202 - request masuk queue</td>
                            </tr>
                            <tr>
                                <td><span class="method get">GET</span></td>
                                <td><code>/api/users</code></td>
                                <td>Tidak ada</td>
                                <td>200 - daftar user</td>
                            </tr>
                            <tr>
                                <td><span class="method">POST</span></td>
                                <td><code>/api/rooms</code></td>
                                <td>name</td>
                                <td>202 - request masuk queue</td>
                            </tr>
                            <tr>
                                <td><span class="method get">GET</span></td>
                                <td><code>/api/rooms</code></td>
                                <td>Tidak ada</td>
                                <td>200 - daftar room</td>
                            </tr>
                            <tr>
                                <td><span class="method">POST</span></td>
                                <td><code>/api/messages</code></td>
                                <td>room_id, user_id, message, request_id opsional</td>
                                <td>202 - request masuk queue</td>
                            </tr>
                            <tr>
                                <td><span class="method get">GET</span></td>
                                <td><code>/api/rooms/{room}/messages</code></td>
                                <td>room ID pada URL</td>
                                <td>200 - daftar pesan room</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="endpoint">
                    <h3>Create User</h3>
                    <p><span class="method">POST</span> <code>/api/users</code></p>
                    <pre>{
  "name": "Budi",
  "email": "budi@example.com",
  "password": "password123"
}</pre>
                </div>

                <div class="endpoint">
                    <h3>Create Room</h3>
                    <p><span class="method">POST</span> <code>/api/rooms</code></p>
                    <pre>{
  "name": "General"
}</pre>
                </div>

                <div class="endpoint">
                    <h3>Send Message</h3>
                    <p><span class="method">POST</span> <code>/api/messages</code></p>
                    <pre>{
  "room_id": 1,
  "user_id": 1,
  "message": "Halo!",
  "request_id": "8f14e45f-ea6f-4b58-85d7-3cde6ffb9a17"
}</pre>
                </div>

                <div class="endpoint">
                    <h3>Response Queue</h3>
                    <pre>{
  "status": "queued",
  "request_id": "8f14e45f-ea6f-4b58-85d7-3cde6ffb9a17",
  "message": "User creation has been queued."
}</pre>
                </div>

                <div class="endpoint">
                    <h3>Response Daftar Pesan</h3>
                    <pre>{
  "status": "success",
  "data": [
    {
      "id": 1,
      "room_id": 1,
      "user_id": 1,
      "message": "Halo!",
      "created_at": "2026-12-11T14:55:46.000000Z",
      "updated_at": "2026-12-11T14:55:46.000000Z",
      "user": {
        "id": 1,
        "name": "Budi"
      }
    }
  ]
}</pre>
                </div>
            </section>

            <section class="card" id="technical">
                <h2>5. Technical Specification</h2>
                <div class="grid">
                    <article>
                        <h3>Database</h3>
                        <ul>
                            <li><code>users</code>: id, name, email unik, password, timestamps.</li>
                            <li><code>rooms</code>: id, name unik, timestamps.</li>
                            <li><code>messages</code>: id, room_id, user_id, message, timestamps.</li>
                        </ul>
                    </article>
                    <article>
                        <h3>Queue</h3>
                        <ul>
                            <li>Driver: database.</li>
                            <li>Queue: <code>chat</code>.</li>
                            <li>Jobs: create user, room, dan message.</li>
                            <li>Retry: 3 kali dengan jeda 10 detik.</li>
                        </ul>
                    </article>
                    <article>
                        <h3>Realtime</h3>
                        <ul>
                            <li>Server: Laravel Reverb.</li>
                            <li>Channel: <code>chat.room.{roomId}</code>.</li>
                            <li>Event: <code>message.sent</code>.</li>
                            <li>Fallback: polling GET messages setiap 3 detik jika koneksi terputus.</li>
                        </ul>
                    </article>
                    <article>
                        <h3>Validasi</h3>
                        <ul>
                            <li>User: name wajib, email valid dan unik, password minimal 8 karakter.</li>
                            <li>Room: name wajib dan unik.</li>
                            <li>Message: room_id dan user_id harus ada; message maksimal 10.000 karakter.</li>
                        </ul>
                    </article>
                    <article>
                        <h3>Status HTTP</h3>
                        <ul>
                            <li><code>200</code>: pembacaan berhasil.</li>
                            <li><code>202</code>: request masuk queue.</li>
                            <li><code>404</code>: room tidak ditemukan.</li>
                            <li><code>422</code>: validasi gagal.</li>
                            <li><code>500</code>: kegagalan server atau queue.</li>
                        </ul>
                    </article>
                </div>
            </section>

            <section class="card" id="troubleshooting">
                <h2>6. Troubleshooting</h2>
                <div class="grid">
                    <article>
                        <h3>SQLSTATE connection refused</h3>
                        <p>Pastikan MariaDB/MySQL aktif dan nilai DB_HOST, DB_PORT, DB_USERNAME, serta DB_PASSWORD pada <code>.env</code> benar.</p>
                    </article>
                    <article>
                        <h3>Data tidak muncul setelah POST</h3>
                        <p>Pastikan terminal queue worker aktif dan menggunakan <code>--queue=chat</code>. Periksa juga tabel <code>failed_jobs</code>.</p>
                    </article>
                    <article>
                        <h3>Realtime gagal</h3>
                        <p>Pastikan <code>php artisan reverb:start</code> aktif dan <code>REVERB_HOST=127.0.0.1</code> dengan port <code>8080</code>.</p>
                    </article>
                    <article>
                        <h3>HTTP 422</h3>
                        <p>Periksa JSON, email unik, password minimal 8 karakter, serta keberadaan room_id dan user_id.</p>
                    </article>
                    <article>
                        <h3>HTTP 404 pada messages</h3>
                        <p>ID room pada URL tidak ada. Jalankan <code>GET /api/rooms</code> untuk memperoleh ID yang valid.</p>
                    </article>
                </div>
            </section>

            <section class="card">
                <h2>Realtime WebSocket</h2>
                <p>
                    Laravel Reverb membroadcast event <code>message.sent</code> ke channel
                    <code>chat.room.{roomId}</code>. Demo memakai Laravel Echo dan Pusher JS
                    untuk menerima pesan realtime.
                </p>
            </section>
        </main>
    </body>
</html>
