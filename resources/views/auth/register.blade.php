@php
    $pageTitle = 'Daftar';
    $activeNav = 'register';
    $pageStyles = ['css/register.css'];
@endphp

@include('partials.navbar_auth')

<section class="qik-auth qik-auth--register">
    <div class="container">
        <div class="qik-auth-stack">
            <div class="qik-stack qik-stack--backdrop" aria-hidden="true">
                <span class="qik-stack-sheet qik-stack-sheet--back"></span>
                <span class="qik-stack-sheet qik-stack-sheet--front"></span>  
                <div class="qik-stack-face"><div class="qik-stack-card"></div></div>
            </div>
            <div class="qik-glass">
                <h1 class="qik-form-title">Buat akun</h1>
                <p class="qik-form-hint">Akun dibutuhkan untuk membuat kuis dan menjadi host. Untuk bermain, cukup kode room.</p>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3 mb-0" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf

                    <div class="qik-field">
                        <label for="name" class="qik-field-tag qik-field-tag--nama">Nama</label>
                        <input type="text" class="qik-input" id="name" name="name"
                               value="{{ old('name') }}" maxlength="255" autocomplete="name" required>
                    </div>

                    <div class="qik-field">
                        <label for="email" class="qik-field-tag qik-field-tag--email">Email</label>
                        <input type="email" class="qik-input" id="email" name="email"
                               value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                    </div>

                    <div class="qik-field">
                        <label for="password" class="qik-field-tag qik-field-tag--password">Kata Sandi</label>
                        <input type="password" class="qik-input" id="password" name="password"
                               minlength="8" maxlength="72" autocomplete="new-password" aria-describedby="passwordHelp" required>
                    </div>
                    <div id="passwordHelp" class="form-text text-light opacity-75 mb-2">Minimal 8 karakter.</div>

                    <div class="qik-field">
                        <label for="password_confirmation" class="qik-field-tag qik-field-tag--confirm-password">Ulangi Sandi</label>
                        <input type="password" class="qik-input" id="password_confirmation" name="password_confirmation"
                               maxlength="72" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-ink btn-lg">Daftar</button>
                </form>

                <div class="text-center my-3 qik-form-note small">atau</div>

                <form method="GET" action="{{ route('auth.google.redirect') }}">
                    <button type="submit" class="btn btn-ink btn-lg">
                        <span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;margin-right:10px;background:#fff;border-radius:50%;vertical-align:middle;">
                            <svg width="16" height="16" viewBox="0 0 48 48" aria-hidden="true">
                                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                            </svg>
                        </span>
                        Daftar dengan Google
                    </button>
                </form>

                <p class="qik-form-note text-center mt-4 mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')