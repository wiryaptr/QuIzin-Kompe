</main>

<footer class="qik-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="qik-brand-link qik-brand-link--footer" href="{{ url('/') }}">
                    <span class="qik-brand-sheet qik-brand-sheet--back" aria-hidden="true"></span>
                    <span class="qik-brand-sheet qik-brand-sheet--front" aria-hidden="true"></span>
                    <span class="qik-brand-face">
                        <span class="qik-brand-shape" aria-hidden="true"></span>
                        <span class="qik-brand-text">{{ config('app.name', 'QuIzin Kompe') }}</span>
                    </span>
                </a>
                <p class="mt-3 mb-0 qik-footer-muted">
                    Aplikasi kuis interaktif. Buat kuis, buka room, dan bagikan kodenya.
                    Pemain cukup memasukkan kode dan nama panggilan.
                </p>
            </div>

            <div class="col-6 col-lg-3 offset-lg-1">
                <h2 class="h6 text-white">Jelajahi</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/#cara-main') }}">Cara main</a></li>
                    <li><a href="{{ url('/#fitur') }}">Fitur</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="h6 text-white">Akun</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ url('/login') }}">Masuk</a></li>
                    <li><a href="{{ url('/register') }}">Daftar</a></li>
                </ul>
            </div>
        </div>

        <hr class="qik-footer-rule my-4">

        <p class="mb-0 small qik-footer-muted">
            &copy; {{ date('Y') }} Quizin Kompe. Proyek akhir Pemrograman Berbasis Platform.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mainNav = document.getElementById('mainNav');

        document.querySelectorAll('#mainNav a[href*="#"]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const url = new URL(link.href, window.location.origin);
                if (url.pathname !== window.location.pathname || !url.hash) return;

                const hash = url.hash;
                if (mainNav && mainNav.classList.contains('show') && window.bootstrap) {
                    const collapseInstance = bootstrap.Collapse.getOrCreateInstance(mainNav);
                    collapseInstance.hide();
                }

                if (hash === '#beranda') {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    history.replaceState(null, '', hash);
                    return;
                }

                const target = document.querySelector(hash);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    history.replaceState(null, '', hash);
                }
            });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const items = document.querySelectorAll('.qik-reveal');
        if (!items.length) return;

        if (!('IntersectionObserver' in window)) {
            items.forEach(function(el) {
                el.classList.add('is-visible');
            });
            return;
        }

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -24px 0px'
        });

        items.forEach(function(el) {
            observer.observe(el);
        });
    });
</script>
</body>

</html>