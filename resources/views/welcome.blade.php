<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Live Chat API Documentation</title>
        <style>
            :root {
                color-scheme: light;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: #1f2937;
                background: #f5f7fb;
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

            .layout {
                display: grid;
                grid-template-columns: 220px minmax(0, 760px);
                gap: 32px;
                justify-content: center;
                min-height: 100vh;
                padding: 48px 24px 80px;
            }

            .sidebar {
                position: sticky;
                top: 24px;
                align-self: start;
                padding: 20px;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                background: #fff;
            }

            .sidebar h2 {
                margin: 0 0 6px;
                font-size: 1.15rem;
            }

            .sidebar p {
                margin: 0 0 24px;
                color: #6b7280;
                font-size: 0.88rem;
            }

            .sidebar nav {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .sidebar a {
                padding: 9px 12px;
                border-radius: 8px;
                color: #374151;
                font-size: 0.92rem;
                text-decoration: none;
            }

            .sidebar a:hover {
                color: #111827;
                background: #f3f4f6;
            }

            .sidebar .demo-link {
                margin-top: 18px;
                color: #fff;
                background: #111827;
                font-weight: 700;
                text-align: center;
            }

            main {
                min-width: 0;
            }

            header {
                margin-bottom: 24px;
            }

            h1 {
                margin: 0 0 8px;
                font-size: clamp(2rem, 5vw, 3.2rem);
                line-height: 1.15;
            }

            h2 {
                margin: 0 0 14px;
                font-size: 1.45rem;
            }

            h3 {
                margin: 0 0 8px;
                font-size: 1.05rem;
            }

            header p,
            .card p {
                margin-top: 0;
            }

            .card {
                margin-bottom: 20px;
                padding: 24px;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                background: #fff;
            }

            .card h2 {
                padding-top: 8px;
            }

            code {
                padding: 2px 6px;
                border-radius: 4px;
                color: #3730a3;
                background: #eef2ff;
                font-family: Consolas, "Cascadia Code", monospace;
            }

            pre {
                overflow-x: auto;
                margin: 12px 0;
                padding: 16px;
                border-radius: 8px;
                color: #e5e7eb;
                background: #111827;
                line-height: 1.55;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                padding: 12px;
                border-bottom: 1px solid #e5e7eb;
                text-align: left;
                vertical-align: top;
            }

            th {
                color: #4b5563;
                background: #f9fafb;
                font-size: 0.82rem;
                text-transform: uppercase;
            }

            .method {
                display: inline-block;
                min-width: 48px;
                padding: 3px 8px;
                border-radius: 999px;
                color: #fff;
                background: #4f46e5;
                font-size: 0.75rem;
                font-weight: 700;
                text-align: center;
            }

            .method.get {
                background: #0f766e;
            }

            .grid {
                display: grid;
                gap: 16px;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            }

            .grid article {
                padding: 16px;
                border-radius: 8px;
                background: #f9fafb;
            }

            ul,
            ol {
                padding-left: 22px;
            }

            .note {
                border-left: 4px solid #f59e0b;
                background: #fffbeb;
            }

            @media (max-width: 760px) {
                .layout {
                    display: block;
                    padding: 24px 16px 60px;
                }

                .sidebar {
                    position: static;
                    margin-bottom: 24px;
                }

                .sidebar nav {
                    flex-direction: row;
                    flex-wrap: wrap;
                }

            }
        </style>
    </head>
    <body>
        <div class="layout">
            <aside class="sidebar">
                <h2>Live Chat API</h2>
                <p>Dokumentasi dan pengujian lokal.</p>
                <nav aria-label="Daftar isi">
                    <a href="#ringkas">Ringkasan</a>
                    <a href="#setup">Instalasi</a>
                    <a href="#menjalankan">Menjalankan</a>
                    <a href="#endpoint">Endpoint</a>
                    <a href="#contoh">Contoh Request</a>
                    <a href="#realtime">Realtime</a>
                    <a href="#troubleshooting">Troubleshooting</a>
                    <a class="demo-link" href="{{ route('demo') }}" target="_blank" rel="noopener noreferrer">Buka Demo Chat</a>
                </nav>
            </aside>

            <main>
                <header>
                    <h1>Live Chat API</h1>
                    <p>Live chat API untuk keperluan practical assessment PT. UNICCM</p>
                </header>

                <section class="card" id="ringkas">
                    <h2>Ringkasan</h2>
                    <p>
                        API menggunakan Laravel, MariaDB/MySQL, database queue, dan Laravel Reverb.
                        Create user, room, dan message diproses oleh queue. Pesan baru dikirim ke
                        client melalui Reverb.
                    </p>
                    <p>
                        Demo tersedia di <a href="{{ route('demo') }}"><code>/demo</code></a>.
                    </p>
                </section>

                <section class="card" id="setup">
                    <h2>Instalasi</h2>
                    <ol>
                        <li>
                            Install dependency:
                            <pre>composer install</pre>
                        </li>
                        <li>
                            Buat file environment:
                            <pre>Copy-Item .env.example .env
php artisan key:generate</pre>
                        </li>
                        <li>
                            Buat database <code>chat</code>.
                            <pre>CREATE DATABASE chat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</pre>
                        </li>
                        <li>
                            Sesuaikan konfigurasi database dan Reverb di <code>.env</code>.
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
                        </li>
                        <li>
                            Import <code>db-chat.sql</code> melalui phpMyAdmin atau terminal:
                            <pre>mysql -u root -p chat &lt; db-chat.sql</pre>
                            Alternatif tanpa SQL:
                            <pre>php artisan migrate</pre>
                        </li>
                    </ol>
                    <p class="card note">
                        Jangan menjalankan import SQL dan migrasi pada database yang sama.
                    </p>
                </section>

                <section class="card" id="menjalankan">
                    <h2>Menjalankan</h2>
                    <p>Jalankan tiga terminal berikut dari folder project:</p>
                    <pre>php artisan serve
php artisan queue:work --queue=chat
php artisan reverb:start</pre>
                    <p>
                        Atau jalankan semuanya sekaligus:
                        <code>composer run dev</code>
                    </p>
                    <p>
                        Buka <code>http://127.0.0.1:8000/demo</code> untuk testing.
                    </p>
                </section>

                <section class="card" id="endpoint">
                    <h2>Endpoint</h2>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Method</th>
                                    <th>Endpoint</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="method">POST</span></td>
                                    <td><code>/api/users</code></td>
                                    <td>Buat user</td>
                                </tr>
                                <tr>
                                    <td><span class="method get">GET</span></td>
                                    <td><code>/api/users</code></td>
                                    <td>Daftar user</td>
                                </tr>
                                <tr>
                                    <td><span class="method">POST</span></td>
                                    <td><code>/api/rooms</code></td>
                                    <td>Buat room</td>
                                </tr>
                                <tr>
                                    <td><span class="method get">GET</span></td>
                                    <td><code>/api/rooms</code></td>
                                    <td>Daftar room</td>
                                </tr>
                                <tr>
                                    <td><span class="method">POST</span></td>
                                    <td><code>/api/messages</code></td>
                                    <td>Kirim pesan</td>
                                </tr>
                                <tr>
                                    <td><span class="method get">GET</span></td>
                                    <td><code>/api/rooms/{room}/messages</code></td>
                                    <td>Pesan pada room</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="card" id="contoh">
                    <h2>Contoh Request</h2>
                    <h3>Create User</h3>
                    <pre>{
  "name": "Budi",
  "email": "budi@example.com",
  "password": "password123"
}</pre>

                    <h3>Create Room</h3>
                    <pre>{
  "name": "General"
}</pre>

                    <h3>Send Message</h3>
                    <pre>{
  "room_id": 1,
  "user_id": 1,
  "message": "Halo!",
  "request_id": "8f14e45f-ea6f-4b58-85d7-3cde6ffb9a17"
}</pre>

                    <p>
                        Request create mengembalikan HTTP <code>202 Accepted</code>.
                        Request GET mengembalikan HTTP <code>200 OK</code>.
                    </p>
                </section>

                <section class="card" id="realtime">
                    <h2>Realtime</h2>
                    <div class="grid">
                        <article>
                            <h3>Server</h3>
                            <p>Laravel Reverb</p>
                        </article>
                        <article>
                            <h3>Channel</h3>
                            <p><code>chat.room.{roomId}</code></p>
                        </article>
                        <article>
                            <h3>Event</h3>
                            <p><code>message.sent</code></p>
                        </article>
                    </div>
                    <p>
                        Demo menampilkan pesan segera setelah dikirim dan menyinkronkannya
                        dengan event Reverb. Jika koneksi terputus, polling digunakan sebagai fallback.
                    </p>
                </section>

                <section class="card" id="troubleshooting">
                    <h2>Troubleshooting</h2>
                    <ul>
                        <li>Data tidak muncul: pastikan queue worker aktif.</li>
                        <li>Realtime gagal: pastikan Reverb aktif pada port <code>8080</code>.</li>
                        <li>HTTP <code>422</code>: periksa payload dan nilai yang wajib diisi.</li>
                        <li>HTTP <code>404</code>: pastikan room ID tersedia pada <code>GET /api/rooms</code>.</li>
                    </ul>
                </section>
            </main>
        </div>
    </body>
</html>
