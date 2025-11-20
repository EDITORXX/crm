<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard.index') }}">
            <img src="{{ asset('logo.png') }}" alt="Logo" height="30" class="me-2">
            Akasha CRM
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('leads.index') }}">Leads</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('visits.index') }}">Visits</a>
                </li>
                
                @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brokers.index') }}">Brokers</a>
                    </li>
                @endif
                
                @if(auth()->user()->isBroker() && auth()->user()->broker_id)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brokers.employees.index', auth()->user()->broker_id) }}">My Team</a>
                    </li>
                @endif
                
                @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('companies.index') }}">Companies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('lockin.settings') }}">Lock-In Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.forms.index') }}">Form Builder</a>
                    </li>
                @endif
            </ul>
            
            <ul class="navbar-nav">
                @if(auth()->user()->isBroker() && auth()->user()->broker_id)
                    <!-- Notification Bell -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">
                                0
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown" style="width: 350px; max-height: 400px; overflow-y: auto;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <div id="notificationsList" class="px-3 py-2 text-center text-muted">
                                    <small>Loading notifications...</small>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <div class="d-flex justify-content-between px-3 py-2">
                                    <a href="#" class="text-decoration-none" id="markAllRead" style="display: none;">Mark all as read</a>
                                    <a href="{{ route('notifications.preferences') }}" class="text-decoration-none ms-auto">Settings</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                @endif
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        {{ auth()->user()->username }} ({{ ucfirst(auth()->user()->role) }})
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if(auth()->user()->isBroker() && auth()->user()->broker_id)
                            <li><a class="dropdown-item" href="{{ route('notifications.preferences') }}">Notification Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

