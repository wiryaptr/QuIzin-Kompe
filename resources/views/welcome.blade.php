@php
    $pageTitle = 'Kuis interaktif untuk kelas dan komunitas';
    $activeNav = 'home';
@endphp

@include('partials.navbar_welcome')

    <!-- HERO: form masuk room adalah hal pertama yang dicari pemain -->
    <section class="qik-hero" id="beranda">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="display-4 qik-display">Punya kode room? Langsung main.</h1>
                    <p class="lead mt-3 mb-4 qik-lead">
                        Tidak perlu akun untuk ikut bermain. Mau bikin kuis sendiri dan jadi host?
                        Daftar dulu, kuis pertamamu siap dalam beberapa menit.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn" href="{{ url('/login') }}">Buat kuis</a>
                        <a class="btn" href="{{ url('/login') }}">Cari kuis</a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="qik-stack">
                        <span class="qik-stack-sheet qik-stack-sheet--back" aria-hidden="true"></span>
                        <span class="qik-stack-sheet qik-stack-sheet--front" aria-hidden="true"></span>
                        <div class="qik-stack-face">
                            <div class="qik-stack-card">
                                <h2 class="qik-form-title">Masuk ke room</h2>
                                <p class="qik-form-hint">Kode room dibagikan oleh host.</p>

                                @if (session('error'))
                                    <p class="qik-form-error">{{ session('error') }}</p>
                                @endif

                                @if ($errors->any())
                                    <ul class="qik-form-errors">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                <form action="{{ route('rooms.join') }}" method="POST" novalidate>
                                    @csrf
                                    <div class="qik-field">
                                        <label for="roomCode" class="qik-field-tag">Kode room</label>
                                        <input
                                            type="text"
                                            class="qik-input qik-code"
                                            id="roomCode"
                                            name="code"
                                            value="{{ old('code') }}"
                                            maxlength="6"
                                            autocomplete="off"
                                            autocapitalize="characters"
                                            placeholder="ABC123"
                                            required
                                        >
                                    </div>
                                    <button type="submit" class="btn w-100 mt-4">Masuk room</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA MAIN: langkah berurutan -->
    <section class="py-5 qik-section" id="cara-main">
        <div class="container">
            <h2 class="qik-h2 mb-2">Tiga langkah dari soal sampai papan skor</h2>
            <p class="text-body-secondary mb-5 qik-measure">
                Host menyiapkan kuis, pemain bergabung lewat kode, lalu skor langsung terhitung.
            </p>

            <ol class="qik-steps list-unstyled mb-0">
                <li>
                    <span class="qik-step-no">1</span>
                    <div>
                        <h3 class="h5">Buat kuis</h3>
                        <p class="mb-0">Tulis soal pilihan ganda dengan empat opsi dan atur batas waktu tiap soal.</p>
                    </div>
                </li>
                <li>
                    <span class="qik-step-no">2</span>
                    <div>
                        <h3 class="h5">Buka room</h3>
                        <p class="mb-0">Pilih kuis, buka room, lalu bagikan kode yang muncul ke pemain.</p>
                    </div>
                </li>
                <li>
                    <span class="qik-step-no">3</span>
                    <div>
                        <h3 class="h5">Mainkan dan lihat leaderboard</h3>
                        <p class="mb-0">Pemain menjawab satu soal per layar. Jawaban dicek di server dan peringkat diperbarui.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <!-- FITUR: dibagi per peran -->
    <section class="py-5 qik-section-alt" id="fitur">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6">
                    <h2 class="qik-h2">Untuk host</h2>
                    <ul class="qik-list mt-3">
                        <li>Buat, ubah, dan hapus kuis serta soalnya</li>
                        <li>Atur batas waktu untuk setiap soal</li>
                        <li>Soal dan opsi diacak supaya tiap pemain beda urutan</li>
                        <li>Lihat leaderboard dan riwayat kuis yang pernah dibuat</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h2 class="qik-h2">Untuk pemain</h2>
                    <ul class="qik-list mt-3">
                        <li>Masuk hanya dengan kode room dan nama panggilan</li>
                        <li>Satu soal per layar, nyaman di ponsel</li>
                        <li>Pantau posisimu di leaderboard room</li>
                        <li>Punya akun? Riwayat pengerjaanmu tersimpan</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA penutup -->
    <section class="py-5 qik-cta">
        <div class="qik-daftar container text-center">
            <h2 class="qik-h2 text-white mb-3">Siap bikin kuis pertamamu?</h2>
            <a class="btn" href="{{ url('/register') }}">Daftar gratis</a>
        </div>
    </section>

</main>

@include('partials.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#mainNav a[href*="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const url = new URL(link.href, window.location.origin);
            if (url.pathname !== window.location.pathname || !url.hash) return;

            const hash = url.hash;
            if (hash === '#beranda') {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                history.replaceState(null, '', hash);
                return;
            }

            const target = document.querySelector(hash);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.replaceState(null, '', hash);
            }
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>