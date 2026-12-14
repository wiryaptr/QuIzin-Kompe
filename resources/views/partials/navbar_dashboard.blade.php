@php
if (!function_exists('aria_current')) {
function aria_current(string $current, ?string $active): string
{
return $current === $active ? ' aria-current="page"' : '';
}
}

if (!function_exists('nav_active')) {
function nav_active(string $key, string $current): string
{
return $key === $current ? ' active' : '';
}
}

$appName = config('app.name', 'QuIzin Kompe');
$pageTitle = $pageTitle ?? $appName;
$activeNav = $activeNav ?? '';

$navUser = auth()->user();
$navAvatarUrl = ($navUser && !empty($navUser->avatar))
? \Illuminate\Support\Facades\Storage::url($navUser->avatar) . '?v=' . ($navUser->updated_at?->timestamp ?? time())
: null;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }} | {{ $appName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar_dashboard.css') }}">
    @stack('styles')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/navbar_search.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const drawer = document.getElementById('qikProfileDrawer');
            const toggleBtn = document.getElementById('qikProfileToggle');

            if (drawer && toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = drawer.classList.toggle('is-open');
                    toggleBtn.setAttribute('aria-expanded', isOpen);
                });

                document.addEventListener('click', function(e) {
                    if (!drawer.contains(e.target) && drawer.classList.contains('is-open')) {
                        drawer.classList.remove('is-open');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            // Fallback jika Bootstrap JS gagal dimuat (offline/blocked)
            const navToggler = document.getElementById('qikDashboardToggler');
            const navCollapse = document.getElementById('dashboardNav');
            if (navToggler && navCollapse) {
                navToggler.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (window.bootstrap && window.bootstrap.Collapse) {
                        const bsCollapse = window.bootstrap.Collapse.getOrCreateInstance(navCollapse, { toggle: false });
                        bsCollapse.toggle();
                    } else {
                        const expanded = navCollapse.classList.toggle('show');
                        navToggler.setAttribute('aria-expanded', expanded);
                    }
                });

                navCollapse.addEventListener('shown.bs.collapse', function() {
                    navToggler.setAttribute('aria-expanded', 'true');
                });

                navCollapse.addEventListener('hidden.bs.collapse', function() {
                    navToggler.setAttribute('aria-expanded', 'false');
                });
            }
        });
    </script>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark qik-navbar sticky-top">
        <div class="container">
            <a class="qik-brand-link" href="{{ url('/') }}">
                <span class="qik-brand-sheet qik-brand-sheet--back" aria-hidden="true"></span>
                <span class="qik-brand-sheet qik-brand-sheet--front" aria-hidden="true"></span>
                <span class="qik-brand-face">
                    <span class="qik-brand-shape" aria-hidden="true"></span>
                    <span class="qik-brand-text">{{ $appName }}</span>
                </span>
            </a>

           <button class="navbar-toggler qik-toggler" id="qikDashboardToggler" type="button"
                aria-controls="dashboardNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="dashboardNav">
                {{-- ZONA KIRI: Navigasi Kreator --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <span class="qik-paper-link qik-paper-link--weapon{{ nav_active('create-quiz', $activeNav) }}">
                            <span class="qik-link-shape"></span>
                            <a class="qik-link-text" {!! aria_current('create-quiz', $activeNav) !!} href="{{ url('/quizzes/create') }}">Bikin Quizz</a>
                        </span>
                    </li>
                    <li class="nav-item">
                        <span class="qik-paper-link qik-paper-link--vitality{{ nav_active('input-roomcode', $activeNav) }}">
                            <span class="qik-link-shape"></span>
                            <a class="qik-link-text" {!! aria_current('input-roomcode', $activeNav) !!} href="{{ url('/rooms/join-code') }}">Join Room</a>
                        </span>
                    </li>
                </ul>

                {{-- ZONA TENGAH: Search Quizz --}}
                <div class="qik-search-wrapper position-relative" id="qikSearchWrapper">
                    <form action="{{ url('/dashboard') }}" method="GET" class="qik-search-box" id="qikSearchForm">
                        <input
                            type="text"
                            name="q"
                            id="qikSearchInput"
                            value="{{ request('q') }}"
                            class="qik-search-input"
                            placeholder="Cari judul quizz..."
                            autocomplete="off"
                            aria-label="Search quizz"
                            data-search-url="{{ url('/search/quizzes') }}">

                        @if(request('q'))
                            <a href="{{ url('/dashboard') }}" class="qik-search-clear" title="Reset pencarian" aria-label="Reset pencarian">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif

                        <button type="submit" class="qik-search-btn" title="Cari">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>

                    {{-- Dropdown Live Search --}}
                    <div class="qik-search-dropdown" id="qikSearchDropdown" role="listbox" hidden></div>
                </div>
            </div>
        </div>
    </nav>

    {{-- FLOATING SLIDE-OUT PROFILE DRAWER --}}
    @auth
    <aside class="qik-profile-drawer" id="qikProfileDrawer" aria-label="Menu Profil">
        <div class="qik-profile-panel">
            <span class="qik-profile-sheet-back" aria-hidden="true"></span>

            <button type="button" class="qik-profile-tab" id="qikProfileToggle" aria-expanded="false" title="Profil Akun">
                <span class="qik-profile-tab-circle" style="overflow: hidden;">
                    @if ($navAvatarUrl)
                    <img src="{{ $navAvatarUrl }}"
                        alt="Foto profil {{ $navUser->name }}"
                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block;"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                    <i class="fa-solid fa-user" style="display: none;"></i>
                    @else
                    <i class="fa-solid fa-user"></i>
                    @endif
                </span>
            </button>

            <div class="qik-profile-card">
                <div class="qik-profile-meta">
                    <div class="qik-profile-name" title="{{ $navUser->name }}">
                        {{ Str::limit($navUser->name, 16) }}
                    </div>
                    <div class="qik-profile-username">
                        {{ Str::limit($navUser->email, 18) }}
                    </div>
                </div>

                <hr class="qik-profile-divider">

                <nav class="qik-profile-menu">
                    <a{!! aria_current('profile', $activeNav) !!} href="{{ route('profile.edit') }}" class="qik-profile-link">Profil</a>
                        <a{!! aria_current('quizzes', $activeNav) !!} href="{{ url('/quizzes') }}" class="qik-profile-link">Quizzku</a>
                            <a{!! aria_current('reports', $activeNav) !!} href="{{ url('/reports') }}" class="qik-profile-link">Riwayat &amp; Skor</a>
                </nav>

                <hr class="qik-profile-divider">

                <form method="POST" action="{{ route('logout') }}" class="mt-2 mb-0 text-end">
                    @csrf
                    <button type="submit" class="qik-profile-logout">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    @endauth

    <main class="flex-grow-1">