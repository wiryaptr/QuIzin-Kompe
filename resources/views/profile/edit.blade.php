@php
$pageTitle = 'Profil Akun';
$activeNav = 'profile';

$nameParts = preg_split('/\s+/', trim($user->name ?? 'User')) ?: ['U'];
$initials = strtoupper(
mb_substr($nameParts[0], 0, 1) .
(count($nameParts) > 1 ? mb_substr(end($nameParts), 0, 1) : '')
);
$avatarUrl = !empty($user->avatar) ? \Illuminate\Support\Facades\Storage::url($user->avatar) : null;
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@include('partials.navbar_dashboard')

<section class="qik-dash-wrapper qik-prof-wrapper">
    <div class="qik-dash-container">
        <div class="qik-dash-topbar qik-anim-fade">
            <div class="qik-greeting-badge">
                <span class="qik-paper-shape-back" aria-hidden="true"></span>
                <span class="qik-paper-shape" aria-hidden="true"></span>
                <h1 class="qik-dash-greeting qik-prof-heading">PROFIL AKUN</h1>
            </div>

            <div class="qik-topbar-right qik-prof-topbar-right">
                <a href="{{ url('/dashboard') }}" class="qik-prof-back-link">← Kembali ke Kuis Publik</a>
            </div>
        </div>


        @if (session('success'))
        <div id="profileSuccessAlert" class="qik-prof-alert is-success qik-anim-fade" role="alert">
            {{ session('success') }}
        </div>
        @endif


        @if ($errors->any())
        <div class="qik-prof-alert is-error qik-anim-fade" role="alert">
            {{ $errors->first() }}
        </div>
        @endif

        <div class="qik-prof-grid qik-anim-row">
            {{-- Kolom Kiri: Kartu Identitas & Pintasan --}}
            <aside class="qik-prof-card qik-prof-identity-card">
                <div class="qik-prof-identity-head">
                    <div class="qik-prof-avatar" aria-hidden="true">
                        @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto profil {{ $user->name }}" class="qik-prof-avatar-img">
                        @else
                        <span>{{ $initials }}</span>
                        @endif
                    </div>
                    <div class="qik-prof-identity-meta">
                        <h2 class="qik-prof-name">{{ $user->name }}</h2>
                        <p class="qik-prof-email">{{ $user->email }}</p>
                    </div>

                </div>

                <div class="qik-prof-info-list">
                    <div class="qik-prof-info-row">
                        <span class="qik-prof-info-label">Bergabung</span>
                        <strong class="qik-prof-info-val">
                            {{ $user->created_at ? $user->created_at->translatedFormat('j F Y') : '-' }}
                        </strong>
                    </div>
                </div>

                <div class="qik-prof-mini-stats">
                    <div class="qik-prof-mini-box">
                        <span class="qik-prof-mini-num">{{ $totalCreatedQuizzes }}</span>
                        <span class="qik-prof-mini-lbl">Kuis Dibuat</span>
                    </div>
                    <div class="qik-prof-mini-box">
                        <span class="qik-prof-mini-num">{{ $totalPlayedGames }}</span>
                        <span class="qik-prof-mini-lbl">Kuis Main</span>
                    </div>
                    <div class="qik-prof-mini-box">
                        <span class="qik-prof-mini-num">{{ number_format($totalScore) }}</span>
                        <span class="qik-prof-mini-lbl">Total Poin</span>
                    </div>
                </div>

                <div class="qik-prof-shortcuts">
                    <a href="{{ url('/quizzes') }}" class="qik-prof-shortcut-btn">Quizzku</a>
                    <a href="{{ url('/reports') }}" class="qik-prof-shortcut-btn is-alt">Riwayat &amp; Skor</a>
                </div>
            </aside>

            {{-- Kolom Kanan: Form Edit Profil --}}
            <div class="qik-prof-card qik-prof-form-card">
                <div class="qik-prof-card-header">
                    <h2 class="qik-prof-card-title">Edit Informasi Profil</h2>
                    <p class="qik-prof-card-desc">
                        Perbarui nama tampilan dan foto profil akunmu.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="qik-prof-form">
                    @csrf
                    @method('PATCH')

                    <div class="qik-prof-field">
                        <label for="profileName" class="qik-prof-label">Nama Tampilan</label>
                        <input id="profileName"
                            name="name"
                            type="text"
                            class="qik-prof-input"
                            value="{{ old('name', $user->name) }}"
                            required
                            maxlength="120"
                            placeholder="Masukkan nama tampilan">
                    </div>

                    <div class="qik-prof-field">
                        <label for="profileEmail" class="qik-prof-label">Email Akun</label>
                        <input id="profileEmail"
                            type="email"
                            class="qik-prof-input is-readonly"
                            value="{{ $user->email }}"
                            readonly
                            disabled>
                        <small class="qik-prof-hint">Email dipakai untuk masuk ke akun dan tidak diubah dari halaman ini.</small>
                    </div>

                    <div class="qik-prof-field">
                        <label for="profileAvatar" class="qik-prof-label">Foto Profil</label>
                        <div class="qik-prof-avatar-upload-row">
                            <div id="avatarPreviewBox" class="qik-prof-avatar-preview"
                                data-has-image="{{ $avatarUrl ? '1' : '0' }}">
                                @if ($avatarUrl)
                                <img id="avatarPreviewImg" src="{{ $avatarUrl }}" alt="Preview foto profil" class="qik-prof-avatar-img">
                                <span id="avatarPreviewInitials" class="d-none">{{ $initials }}</span>
                                @else
                                <img id="avatarPreviewImg" src="" alt="Preview foto profil" class="qik-prof-avatar-img d-none">
                                <span id="avatarPreviewInitials">{{ $initials }}</span>
                                @endif
                            </div>

                            <div class="qik-prof-upload-controls">
                                <input id="profileAvatar"
                                    name="avatar"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="qik-prof-file-input">
                                <small class="qik-prof-hint">JPG, JPEG, PNG, atau WEBP — maksimal 2 MB.</small>

                                @if ($avatarUrl)
                                <label class="qik-prof-remove-check">
                                    <input type="checkbox" name="remove_avatar" value="1">
                                    <span>Hapus foto profil saat ini</span>
                                </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="qik-prof-actions">
                        <button type="submit" class="qik-prof-save-btn">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    (() => {
        const alertEl = document.getElementById('profileSuccessAlert');
        if (alertEl) {
            window.setTimeout(() => {
                alertEl.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                alertEl.style.opacity = '0';
                alertEl.style.transform = 'translateY(-6px)';
                window.setTimeout(() => {
                    alertEl.remove();
                }, 360);
            }, 3500);
        }

        const fileInput = document.getElementById('profileAvatar');
        const previewImg = document.getElementById('avatarPreviewImg');
        const previewInitials = document.getElementById('avatarPreviewInitials');
        let currentObjectUrl = null;

        if (!fileInput || !previewImg || !previewInitials) return;

        fileInput.addEventListener('change', () => {
            const file = fileInput.files && fileInput.files[0];
            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
                currentObjectUrl = null;
            }

            if (!file) {
                if (!previewImg.getAttribute('src')) {
                    previewImg.classList.add('d-none');
                    previewInitials.classList.remove('d-none');
                }
                return;
            }

            currentObjectUrl = URL.createObjectURL(file);
            previewImg.src = currentObjectUrl;
            previewImg.classList.remove('d-none');
            previewInitials.classList.add('d-none');
        });
    })();
</script>


</main>
@include('partials.footer')
</body>

</html>