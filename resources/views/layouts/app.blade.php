<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Akasha CRM')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #D22027;
            --primary-hover: #E43A3E;
            --bg-gradient: linear-gradient(135deg, #F2F2F2 0%, #ffffff 25%, #F2F2F2 50%, #ffffff 75%, #F2F2F2 100%);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
            overflow-x: hidden;
            max-width: 100%;
        }

        html {
            overflow-x: hidden;
            max-width: 100%;
        }

        body.dark-mode {
            background: #1a1a1a !important;
            color: #ffffff;
        }

        .navbar {
            background: linear-gradient(135deg, rgba(210, 32, 39, 0.9) 0%, rgba(228, 58, 62, 0.9) 50%, rgba(241, 90, 93, 0.9) 100%);
            box-shadow: 0 4px 15px rgba(210, 32, 39, 0.3);
        }

        .navbar-brand {
            color: white !important;
            font-weight: 600;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .nav-link:hover {
            color: white !important;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .alert {
            border-radius: 8px;
        }

        .table {
            background: white;
        }

        .table thead {
            background-color: #f8f9fa;
        }

        footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            margin-top: 50px;
            position: relative;
            z-index: 1;
        }

        main {
            overflow-x: hidden;
            position: relative;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @auth
        @include('layouts.header')
    @endauth

    <!-- Main Content -->
    <main class="container-fluid py-4">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto">
        <div class="container text-center">
            <p class="mb-0 text-muted">&copy; 2025-2026 BIH TECH. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(auth()->check() && auth()->user()->isBroker() && auth()->user()->broker_id)
    <!-- Notification Script -->
    <script>
        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
            // Refresh notifications every 30 seconds
            setInterval(loadNotifications, 30000);
        });

        function loadNotifications() {
            fetch('{{ route("notifications.index") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notificationBadge');
                    const list = document.getElementById('notificationsList');
                    const markAllRead = document.getElementById('markAllRead');
                    
                    if (data.unread_count > 0) {
                        badge.textContent = data.unread_count;
                        badge.style.display = 'block';
                        if (markAllRead) markAllRead.style.display = 'block';
                    } else {
                        badge.style.display = 'none';
                        if (markAllRead) markAllRead.style.display = 'none';
                    }
                    
                    if (data.notifications && data.notifications.length > 0) {
                        let html = '';
                        data.notifications.forEach(notif => {
                            const timeAgo = new Date(notif.created_at).toLocaleString();
                            const messageText = notif.message.replace(/<[^>]*>/g, '').substring(0, 100);
                            html += `
                                <div class="notification-item p-2 border-bottom" data-id="${notif.id}" onclick="markNotificationRead(${notif.id}, this)" style="cursor: pointer;">
                                    <div class="d-flex justify-content-between">
                                        <div class="flex-grow-1">
                                            <strong class="d-block ${!notif.read_at ? 'text-primary' : ''}">${notif.title}</strong>
                                            <small class="text-muted">${messageText}${messageText.length >= 100 ? '...' : ''}</small>
                                            <br><small class="text-muted">${timeAgo}</small>
                                        </div>
                                        ${!notif.read_at ? '<span class="badge bg-primary ms-2">New</span>' : ''}
                                    </div>
                                </div>
                            `;
                        });
                        list.innerHTML = html;
                    } else {
                        list.innerHTML = '<div class="text-center text-muted py-3"><small>No new notifications</small></div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                    const list = document.getElementById('notificationsList');
                    if (list) {
                        list.innerHTML = '<div class="text-center text-muted py-3"><small>Error loading notifications</small></div>';
                    }
                });
        }

        function markNotificationRead(notifId, element) {
            fetch('{{ url("notifications") }}/' + notifId + '/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && element) {
                    element.classList.add('opacity-50');
                    const badge = element.querySelector('.badge');
                    if (badge) badge.remove();
                    loadNotifications();
                }
            });
        }

        const markAllReadBtn = document.getElementById('markAllRead');
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                fetch('{{ route("notifications.read-all") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadNotifications();
                    }
                });
            });
        }
    </script>
    @endif
    
    @stack('scripts')
</body>
</html>

