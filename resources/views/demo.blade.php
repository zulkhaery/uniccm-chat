<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Live Chat API Demo</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: #f4f7fb;
            }

            .app-shell {
                min-height: 100vh;
            }

            .chat-panel {
                height: 500px;
                overflow-y: auto;
                background: #f8fafc;
            }

            .chat-message {
                max-width: 82%;
                padding: 10px 14px;
                border-radius: 14px;
                background: #fff;
                box-shadow: 0 2px 8px rgb(15 23 42 / 8%);
            }

            .chat-message.me {
                margin-left: auto;
                color: #fff;
                background: #4f46e5;
            }

            .chat-message small {
                opacity: 0.75;
            }

            pre {
                white-space: pre-wrap;
            }
        </style>
    </head>
    <body>
        <div class="app-shell py-4">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h1 class="h3 mb-1">Live Chat API Demo</h1>
                        <p class="text-secondary mb-0">Demo seluruh endpoint menggunakan jQuery dan Bootstrap.</p>
                    </div>
                    <a href="{{ url('/') }}" class="btn btn-outline-primary">Lihat Dokumentasi API</a>
                </div>

                <div id="alertBox" class="alert d-none" role="alert"></div>

                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">1. Buat User</h2>
                                <form id="userForm">
                                    <div class="mb-3">
                                        <label for="userName" class="form-label">Nama</label>
                                        <input id="userName" name="name" class="form-control" value="Budi" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="userEmail" class="form-label">Email</label>
                                        <input id="userEmail" name="email" type="email" class="form-control" value="budi@example.com" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="userPassword" class="form-label">Password</label>
                                        <input id="userPassword" name="password" type="password" class="form-control" value="password123" minlength="8" required>
                                    </div>
                                    <button class="btn btn-primary w-100" type="submit">
                                        <span class="button-label">POST /api/users</span>
                                    </button>
                                </form>
                                <div class="form-text mt-3">
                                    Setelah job selesai, ambil ID user dari tabel <code>users</code>
                                    dan masukkan pada field User ID di bagian chat.
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body">
                                <h2 class="h5">2. Buat Room</h2>
                                <form id="roomForm">
                                    <div class="mb-3">
                                        <label for="roomName" class="form-label">Nama Room</label>
                                        <input id="roomName" name="name" class="form-control" value="General" required>
                                    </div>
                                    <button class="btn btn-primary w-100" type="submit">
                                        <span class="button-label">POST /api/rooms</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                                    <div>
                                        <h2 class="h5 mb-1">3. Chat Room</h2>
                                        <p id="realtimeStatus" class="text-secondary small mb-0">
                                            Menghubungkan realtime...
                                        </p>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button id="refreshUsers" class="btn btn-outline-secondary btn-sm" type="button">
                                            Refresh User
                                        </button>
                                        <button id="refreshRooms" class="btn btn-outline-secondary btn-sm" type="button">
                                            Refresh Room
                                        </button>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="userId" class="form-label">User</label>
                                        <select id="userId" class="form-select" required>
                                            <option value="">Muat user terlebih dahulu</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="roomSelect" class="form-label">Room</label>
                                        <select id="roomSelect" class="form-select">
                                            <option value="">Muat room terlebih dahulu</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="chatPanel" class="chat-panel rounded-3 p-3 mb-3">
                                    <div class="text-center text-secondary py-5">
                                        Pilih room untuk melihat pesan.
                                    </div>
                                </div>

                                <form id="messageForm">
                                    <div class="input-group">
                                        <input id="messageInput" class="form-control" maxlength="10000" placeholder="Tulis pesan..." required>
                                        <button class="btn btn-primary" type="submit">
                                            <span class="button-label">POST /api/messages</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body">
                                <h2 class="h5">Response Terakhir</h2>
                                <pre id="responseOutput" class="bg-dark text-light rounded-3 p-3 mb-0">Belum ada request.</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/laravel-echo@2.2.0/dist/echo.iife.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(function () {
                const apiBase = '/api';
                let activeChannel = null;
                let fallbackTimer = null;
                let reverbConnection = null;

                function initializeRealtime() {
                    if (typeof window.Echo === 'undefined' || typeof window.Pusher === 'undefined') {
                        $('#realtimeStatus').text('Realtime tidak tersedia - menggunakan fallback');
                        return;
                    }

                    try {
                        window.Echo = new window.Echo({
                            broadcaster: 'reverb',
                            key: @json(config('broadcasting.connections.reverb.key')),
                            wsHost: @json(config('broadcasting.connections.reverb.options.host')),
                            wsPort: @json(config('broadcasting.connections.reverb.options.port')),
                            wssPort: @json(config('broadcasting.connections.reverb.options.port')),
                            forceTLS: @json(config('broadcasting.connections.reverb.options.useTLS')),
                            enabledTransports: ['ws', 'wss'],
                        });

                        reverbConnection = window.Echo.connector.pusher.connection;
                        reverbConnection.bind('connected', function () {
                            $('#realtimeStatus').text('Realtime terhubung');
                            clearInterval(fallbackTimer);
                            fallbackTimer = null;
                        });
                        reverbConnection.bind('disconnected', function () {
                            $('#realtimeStatus').text('Realtime terputus - menggunakan fallback');
                            startFallbackPolling();
                        });
                        reverbConnection.bind('error', function () {
                            $('#realtimeStatus').text('Realtime gagal - menggunakan fallback');
                            startFallbackPolling();
                        });
                    } catch (error) {
                        $('#realtimeStatus').text('Realtime gagal - menggunakan fallback');
                        reverbConnection = null;
                    }
                }

                function showAlert(message, type) {
                    $('#alertBox')
                        .removeClass('d-none alert-success alert-danger alert-warning')
                        .addClass(`alert-${type}`)
                        .text(message);
                }

                function showResponse(response) {
                    $('#responseOutput').text(JSON.stringify(response, null, 2));
                }

                function setLoading($form, loading) {
                    const $button = $form.find('button[type="submit"]');
                    $button.prop('disabled', loading);
                    $button.find('.button-label').text(loading ? 'Memproses...' : $button.data('label'));
                }

                function request(options) {
                    const $form = options.form;
                    const originalLabel = $form.find('button[type="submit"] .button-label').text();

                    $form.find('button[type="submit"]').data('label', originalLabel);
                    setLoading($form, true);

                    return $.ajax({
                        url: options.url,
                        method: options.method,
                        contentType: 'application/json',
                        dataType: 'json',
                        data: options.data ? JSON.stringify(options.data) : undefined,
                    })
                        .done(function (response) {
                            showResponse(response);
                            if (options.onSuccess) {
                                options.onSuccess(response);
                            }
                        })
                        .fail(function (xhr) {
                            const response = xhr.responseJSON || {
                                status: 'error',
                                message: 'Request gagal.',
                            };
                            showResponse(response);
                            showAlert(response.message || 'Request gagal. Periksa response.', 'danger');
                            if (options.onFailure) {
                                options.onFailure(response);
                            }
                        })
                        .always(function () {
                            setLoading($form, false);
                        });
                }

                function loadUsers(selectUserId) {
                    $.ajax({
                        url: `${apiBase}/users`,
                        method: 'GET',
                        dataType: 'json',
                    })
                        .done(function (response) {
                            showResponse(response);
                            const $select = $('#userId').empty();

                            if (!response.data.length) {
                                $select.append('<option value="">Belum ada user</option>');
                                return;
                            }

                            $select.append('<option value="">Pilih user</option>');
                            response.data.forEach(function (user) {
                                $select.append(
                                    $('<option></option>')
                                        .val(user.id)
                                        .text(`${user.name} (${user.email})`)
                                );
                            });

                            if (selectUserId) {
                                $select.val(String(selectUserId));
                            }
                        })
                        .fail(function (xhr) {
                            showResponse(xhr.responseJSON || { status: 'error' });
                            showAlert('Gagal memuat user.', 'danger');
                        });
                }

                function loadRooms(selectRoomId) {
                    $.ajax({
                        url: `${apiBase}/rooms`,
                        method: 'GET',
                        dataType: 'json',
                    })
                        .done(function (response) {
                            showResponse(response);
                            const $select = $('#roomSelect').empty();

                            if (!response.data.length) {
                                $select.append('<option value="">Belum ada room</option>');
                                return;
                            }

                            $select.append('<option value="">Pilih room</option>');
                            response.data.forEach(function (room) {
                                $select.append(
                                    $('<option></option>')
                                        .val(room.id)
                                        .text(`${room.name} (#${room.id})`)
                                );
                            });

                            if (selectRoomId) {
                                $select.val(String(selectRoomId));
                            }
                        })
                        .fail(function (xhr) {
                            showResponse(xhr.responseJSON || { status: 'error' });
                            showAlert('Gagal memuat room.', 'danger');
                        });
                }

                function loadMessages() {
                    const roomId = $('#roomSelect').val();
                    if (!roomId) {
                        return;
                    }

                    $.ajax({
                        url: `${apiBase}/rooms/${roomId}/messages`,
                        method: 'GET',
                        dataType: 'json',
                    })
                        .done(function (response) {
                            showResponse(response);
                            const $panel = $('#chatPanel').empty();

                            if (!response.data.length) {
                                $panel.html('<div class="text-center text-secondary py-5">Belum ada pesan.</div>');
                                return;
                            }

                            const currentUserId = Number($('#userId').val());
                            response.data.forEach(function (message) {
                                const isMe = Number(message.user_id) === currentUserId;
                                const author = message.user ? message.user.name : `User #${message.user_id}`;
                                const time = message.created_at
                                    ? new Date(message.created_at).toLocaleTimeString('id-ID')
                                    : '';
                                const $message = $('<div></div>')
                                    .addClass(`chat-message mb-3${isMe ? ' me' : ''}`)
                                    .append($('<div></div>').text(message.message))
                                    .append($('<small></small>').addClass('d-block mt-1').text(`${author} • ${time}`));

                                $panel.append($message);
                            });

                            $panel.scrollTop($panel[0].scrollHeight);
                        })
                        .fail(function (xhr) {
                            showResponse(xhr.responseJSON || { status: 'error' });
                            showAlert('Gagal memuat pesan.', 'danger');
                        });
                }

                function appendMessage(message, requestId = null, pending = false) {
                    const currentUserId = Number($('#userId').val());
                    const isMe = Number(message.user_id) === currentUserId;
                    const author = message.user ? message.user.name : `User #${message.user_id}`;
                    const time = message.created_at
                        ? new Date(message.created_at).toLocaleTimeString('id-ID')
                        : '';
                    const $panel = $('#chatPanel');

                    if ($panel.find('.text-secondary.py-5').length) {
                        $panel.empty();
                    }

                    if (requestId) {
                        $panel.find(`[data-request-id="${requestId}"]`).remove();
                    }

                    $panel.append(
                        $('<div></div>')
                            .addClass(`chat-message mb-3${isMe ? ' me' : ''}`)
                            .attr('data-request-id', requestId || '')
                            .append($('<div></div>').text(message.message))
                            .append($('<small></small>').addClass('d-block mt-1').text(
                                pending ? `${author} • mengirim...` : `${author} • ${time}`
                            ))
                    );
                    $panel.scrollTop($panel[0].scrollHeight);
                }

                function subscribeToRoom(roomId) {
                    if (!window.Echo || !reverbConnection) {
                        return;
                    }

                    if (activeChannel) {
                        window.Echo.leaveChannel(activeChannel);
                    }

                    activeChannel = `chat.room.${roomId}`;
                    window.Echo.channel(activeChannel)
                        .listen('.message.sent', function (event) {
                            appendMessage(event.message, event.request_id);
                            showResponse(event);
                        });
                }

                function startFallbackPolling() {
                    if (
                        fallbackTimer
                        || reverbConnection?.state === 'connected'
                        || !$('#roomSelect').val()
                    ) {
                        return;
                    }

                    fallbackTimer = setInterval(loadMessages, 3000);
                }

                $('#userForm').on('submit', function (event) {
                    event.preventDefault();
                    const $form = $(this);

                    request({
                        form: $form,
                        url: `${apiBase}/users`,
                        method: 'POST',
                        data: {
                            name: $('#userName').val(),
                            email: $('#userEmail').val(),
                            password: $('#userPassword').val(),
                        },
                        onSuccess: function () {
                            showAlert('User masuk queue. Daftar user akan dimuat ulang dalam 2 detik.', 'warning');
                            setTimeout(loadUsers, 2000);
                        },
                    });
                });

                $('#roomForm').on('submit', function (event) {
                    event.preventDefault();
                    const $form = $(this);

                    request({
                        form: $form,
                        url: `${apiBase}/rooms`,
                        method: 'POST',
                        data: {
                            name: $('#roomName').val(),
                        },
                        onSuccess: function () {
                            showAlert('Room masuk queue. Daftar room akan dimuat ulang dalam 2 detik.', 'warning');
                            setTimeout(loadRooms, 2000);
                        },
                    });
                });

                $('#messageForm').on('submit', function (event) {
                    event.preventDefault();
                    const $form = $(this);
                    const roomId = $('#roomSelect').val();
                    const userId = $('#userId').val();

                    if (!roomId) {
                        showAlert('Pilih room terlebih dahulu.', 'warning');
                        return;
                    }

                    if (!userId) {
                        showAlert('Pilih user terlebih dahulu.', 'warning');
                        return;
                    }

                    const messageText = $('#messageInput').val().trim();
                    if (!messageText) {
                        showAlert('Pesan tidak boleh kosong.', 'warning');
                        return;
                    }

                    const requestId = crypto.randomUUID();
                    const selectedUser = $('#userId option:selected').text();
                    const userName = selectedUser.split(' (')[0];

                    appendMessage({
                        room_id: Number(roomId),
                        user_id: Number(userId),
                        message: messageText,
                        user: { name: userName },
                    }, requestId, true);

                    $('#messageInput').val('');

                    request({
                        form: $form,
                        url: `${apiBase}/messages`,
                        method: 'POST',
                        data: {
                            room_id: Number(roomId),
                            user_id: Number(userId),
                            message: messageText,
                            request_id: requestId,
                        },
                        onSuccess: function () {
                            showAlert('Pesan dikirim dan sedang diproses.', 'success');
                        },
                        onFailure: function () {
                            $('#chatPanel').find(`[data-request-id="${requestId}"]`).remove();
                        },
                    });
                });

                $('#roomSelect').on('change', function () {
                    clearInterval(fallbackTimer);
                    fallbackTimer = null;

                    if (!$(this).val()) {
                        $('#chatPanel').html('<div class="text-center text-secondary py-5">Pilih room untuk melihat pesan.</div>');
                        return;
                    }

                    loadMessages();
                    subscribeToRoom($(this).val());
                    startFallbackPolling();
                });

                $('#refreshRooms').on('click', function () {
                    loadRooms($('#roomSelect').val());
                });

                $('#refreshUsers').on('click', function () {
                    loadUsers($('#userId').val());
                });

                loadUsers();
                loadRooms();
                initializeRealtime();
            });
        </script>
    </body>
</html>
