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
    $pageStyles = $pageStyles ?? [];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }} | {{ $appName }}</title>
    
    <meta name="google-site-verification" content="i9lOJ9Yt8A5KndIXaO2emnmptp0R2Wq4oInipxhWIyI" />
    <meta name="description" content="QuIzin Kompe adalah aplikasi kuis interaktif multiplayer real-time dengan generator soal otomatis berbasis AI.">

    <link rel="preload" href="{{ asset('assets/fonts/VALVEOracle/VALVEOracle-Medium.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/Jost/Jost-400-Book.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" as="image" href="{{ asset('assets/img/navbar-bg.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @foreach ((array) $pageStyles as $stylePath)
        <link rel="stylesheet" href="{{ asset($stylePath) }}">
    @endforeach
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

        <div class="qik-navbar-actions">
            <span class="qik-actions-sheet" aria-hidden="true"></span>
            @auth
                <span class="qik-btn-warp qik-btn-warp-left">
                    <span class="qik-btn-shape"></span>
                    <a class="qik-btn-text" href="{{ url('/dashboard') }}">Dashboard</a>
                </span>
                <span class="qik-btn-warp qik-btn-warp-right">
                    <span class="qik-btn-shape"></span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 d-inline">
                        @csrf
                        <button type="submit" class="qik-btn-text border-0 bg-transparent">Keluar</button>
                    </form>
                </span>
            @else
                <span class="qik-btn-warp qik-btn-warp-left">
                    <span class="qik-btn-shape"></span>
                    <a class="qik-btn-text"{!! aria_current('login', $activeNav) !!} href="{{ url('/login') }}">Masuk</a>
                </span>
                <span class="qik-btn-warp qik-btn-warp-right">
                    <span class="qik-btn-shape"></span>
                    <a class="qik-btn-text"{!! aria_current('register', $activeNav) !!} href="{{ url('/register') }}">Daftar</a>
                </span>
            @endauth
        </div>
    </div>
</nav>

<main class="flex-grow-1">