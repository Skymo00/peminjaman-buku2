<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Perpustakaan Digital Sekolah')</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('app.css').'?v='.filemtime(public_path('app.css')) }}">
            <script type="module" src="{{ asset('app.js').'?v='.filemtime(public_path('app.js')) }}" defer></script>
        @endif
    </head>
    <body class="@yield('bodyClass')">
        @php($user = auth()->user())
        @php($isAuthPage = trim($__env->yieldContent('authPage')) !== '')

        <div class="app-shell {{ $isAuthPage ? 'app-shell-auth' : '' }}">
            @unless ($isAuthPage)
                <header class="topbar">
                    <div class="brand-lockup">
                        <a href="{{ route('home') }}" class="brand-mark">PD</a>
                        <div>
                            <p class="eyebrow">Sistem Lokal Sekolah</p>
                            <a href="{{ route('home') }}" class="brand-name">Perpustakaan Digital</a>
                        </div>
                    </div>

                    <nav class="topnav">
                        @guest
                            <a href="{{ route('login.admin') }}" class="nav-link {{ request()->routeIs('login.admin*') ? 'is-active' : '' }}">Login Admin</a>
                            <a href="{{ route('login.siswa') }}" class="nav-link {{ request()->routeIs('login.siswa*') ? 'is-active' : '' }}">Login Siswa</a>
                            <a href="{{ route('register') }}" class="button button-primary">Daftar User</a>
                        @else
                            <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('student.dashboard') ? 'is-active' : '' }}">Dashboard</a>

                            @if ($user->isAdmin())
                                <a href="{{ route('admin.books.index') }}" class="nav-link {{ request()->routeIs('admin.books.*') ? 'is-active' : '' }}">Data Buku</a>
                                <a href="{{ route('admin.members.index') }}" class="nav-link {{ request()->routeIs('admin.members.*') ? 'is-active' : '' }}">Kelola User</a>
                                <a href="{{ route('admin.borrowings.index') }}" class="nav-link {{ request()->routeIs('admin.borrowings.*') ? 'is-active' : '' }}">Transaksi</a>
                                <a href="{{ route('admin.fines.index') }}" class="nav-link {{ request()->routeIs('admin.fines.*') ? 'is-active' : '' }}">Denda</a>
                                <a href="{{ route('admin.activity-logs.index') }}" class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'is-active' : '' }}">Log Aktivitas</a>
                            @endif

                            @if ($user->isStudent())
                                <a href="{{ route('student.profile.show') }}" class="user-pill user-pill-rich {{ request()->routeIs('student.profile.*') ? 'is-active' : '' }}">
                                    @if ($user->profile_photo_url)
                                        <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="profile-avatar">
                                    @else
                                        <span class="profile-avatar profile-avatar-fallback">{{ $user->profile_initials }}</span>
                                    @endif
                                    <span>{{ $user->name }} - {{ ucfirst($user->role) }}</span>
                                </a>
                            @else
                                <span class="user-pill user-pill-rich">
                                    @if ($user->profile_photo_url)
                                        <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="profile-avatar">
                                    @else
                                        <span class="profile-avatar profile-avatar-fallback">{{ $user->profile_initials }}</span>
                                    @endif
                                    <span>{{ $user->name }} - {{ ucfirst($user->role) }}</span>
                                </span>
                            @endif

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="button button-secondary">Logout</button>
                            </form>
                        @endguest
                    </nav>
                </header>
            @endunless

            <main class="page-shell">
                @if (! $isAuthPage)
                    @hasSection('pageTitle')
                        <section class="page-heading" data-reveal>
                            <div>
                                <p class="eyebrow">@yield('pageEyebrow', 'Perpustakaan Sekolah')</p>
                                <h1>@yield('pageTitle')</h1>
                                @hasSection('pageSubtitle')
                                    <p class="page-subtitle">@yield('pageSubtitle')</p>
                                @endif
                            </div>

                            @hasSection('pageActions')
                                <div class="page-actions">
                                    @yield('pageActions')
                                </div>
                            @endif
                        </section>
                    @endif
                @endif

                @include('partials.flash')

                @yield('content')
            </main>

            @unless ($isAuthPage)
                <footer class="footer">
                    <p>Perpustakaan Digital Sekolah berjalan di localhost dan dirancang untuk admin serta siswa.</p>
                </footer>
            @endunless
        </div>
    </body>
</html>
