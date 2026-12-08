@php
    $pageTitle = 'Reset Kata Sandi';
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
                <h1 class="qik-form-title">Kata sandi baru</h1>
                <p class="qik-form-hint">Buat kata sandi baru untuk akunmu.</p>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="qik-field">
                        <label for="email" class="qik-field-tag qik-field-tag--email">Email</label>
                        <input type="email" class="qik-input" id="email" name="email"
                            value="{{ old('email', $email) }}" maxlength="255" autocomplete="email" required>
                    </div>

                    <div class="qik-field">
                        <label for="password" class="qik-field-tag qik-field-tag--password">Kata sandi baru</label>
                        <input type="password" class="qik-input" id="password" name="password"
                            minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>

                    <div class="qik-field">
                        <label for="password_confirmation" class="qik-field-tag qik-field-tag--confirm-password">Ulangi sandi</label>
                        <input type="password" class="qik-input" id="password_confirmation" name="password_confirmation"
                            minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-ink btn-lg">Simpan kata sandi</button>
                </form>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')