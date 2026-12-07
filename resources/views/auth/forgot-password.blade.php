@php
    $pageTitle = 'Lupa Kata Sandi';
    $activeNav = 'login';
    $pageStyles = ['css/login.css'];
@endphp

@include('partials.navbar_auth')

<section class="qik-auth qik-auth--login">
    <div class="container">
        <div class="qik-auth-stack">
            <div class="qik-stack qik-stack--backdrop" aria-hidden="true">
                <span class="qik-stack-sheet qik-stack-sheet--back"></span>
                <span class="qik-stack-sheet qik-stack-sheet--front"></span>
                <div class="qik-stack-face"><div class="qik-stack-card"></div></div>
            </div>
            <div class="qik-glass">
                <h1 class="qik-form-title">Lupa kata sandi</h1>
                <p class="qik-form-hint">Masukkan email akunmu, nanti kami kirim link untuk membuat kata sandi baru.</p>

                @if (session('status'))
                    <div class="alert alert-success mt-3" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mt-3" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="qik-field">
                        <label for="email" class="qik-field-tag qik-field-tag--email">Email</label>
                        <input type="email" class="qik-input" id="email" name="email"
                            value="{{ old('email') }}" maxlength="255" autocomplete="email" required autofocus>
                    </div>

                    <button type="submit" class="btn btn-ink btn-lg">Kirim link reset</button>
                </form>

                <p class="qik-form-note text-center mt-4 mb-0">
                    Ingat kata sandimu? <a href="{{ route('login') }}">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')