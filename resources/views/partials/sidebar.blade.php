<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <style>
        .sidebar#sidebar { overflow-y: auto !important; }
    </style>

    <ul class="nav">

        {{-- Profile Section --}}
        <li class="nav-item nav-profile border-bottom">
            <a href="#" class="nav-link flex-column">
                <div class="nav-profile-image">
                    <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="profile">
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text d-flex ms-0 mb-3 flex-column">
                    <span class="fw-semibold mb-1 mt-2 text-center">{{ auth()->user()->name }}</span>
                    <span class="text-secondary icon-sm text-center text-capitalize">
                        {{ auth()->user()->role->value }}
                    </span>
                </div>
            </a>
        </li>

        {{-- Logo --}}
        <li class="nav-item pt-3">
            <a class="nav-link d-block" href="{{ route('dashboard') }}">
                <img class="sidebar-brand-logo" src="{{ asset('assets/images/logo.svg') }}" alt="">
                <img class="sidebar-brand-logomini" src="{{ asset('assets/images/logo-mini.svg') }}" alt="">
                <div class="small fw-light pt-1">Real Estate App</div>
            </a>
        </li>

        {{-- Dashboard — sirf Admin + Agent --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                <i class="mdi mdi-view-dashboard menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        @endif

        {{-- Sirf Admin --}}
        @if(auth()->user()->isAdmin())
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
               href="{{ route('users.index') }}">
                <i class="mdi mdi-account-multiple menu-icon"></i>
                <span class="menu-title">Users</span>
            </a>
        </li>
        @endif

        {{-- Admin + Agent --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('properties.*') ? 'active' : '' }}"
               href="{{ route('properties.index') }}">
                <i class="mdi mdi-home-city menu-icon"></i>
                <span class="menu-title">Properties</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}"
               href="{{ route('rooms.index') }}">
                <i class="mdi mdi-door menu-icon"></i>
                <span class="menu-title">Rooms</span>
            </a>
        </li>

        {{-- Messages --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}"
               href="{{ route('messages.index') }}">
                <i class="mdi mdi-message-text menu-icon"></i>
                <span class="menu-title">
                    Messages
                    @php
                        $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())
                                                          ->where('is_read', false)
                                                          ->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="badge bg-danger ms-1">{{ $unreadCount }}</span>
                    @endif
                </span>
            </a>
        </li>
        @endif

        {{-- Account Section --}}
        <li class="pt-2 pb-1">
            <span class="nav-item-head">Account</span>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
               href="{{ route('profile.edit') }}">
                <i class="mdi mdi-account-edit menu-icon"></i>
                <span class="menu-title">Edit Profile</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"
               onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"
               style="color: #fc5c7d !important;">
                <i class="mdi mdi-logout menu-icon" style="color: #fc5c7d !important;"></i>
                <span class="menu-title">Logout</span>
            </a>
            <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>

    </ul>
</nav>