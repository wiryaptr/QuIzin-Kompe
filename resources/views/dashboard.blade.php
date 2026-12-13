@php
$pageTitle = 'Kuis interaktif untuk kelas dan komunitas';
$activeNav = 'home';

$cardThemes = [
['bg' => '#D4BC43', 'back' => '#8E7D28', 'rot' => '-1.1deg', 'backRot' => '1.4deg'],
['bg' => '#8FA9B8', 'back' => '#5C707B', 'rot' => '0.8deg', 'backRot' => '-1.2deg'],
['bg' => '#1A8DA8', 'back' => '#105B6D', 'rot' => '-0.7deg', 'backRot' => '1.1deg'],
['bg' => '#914B75', 'back' => '#5E2E4B', 'rot' => '1.0deg', 'backRot' => '-1.3deg'],
];

$totalShown = $quizzes->count();
$totalAll = method_exists($quizzes, 'total') ? $quizzes->total() : $totalShown;
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@include('partials.navbar_dashboard')

<section class="qik-dash-wrapper">
    <div class="qik-dash-container">
        {{-- Baris Info Sapaan & Ringkasan / Reset Pencarian --}}
        <div class="qik-dash-topbar qik-anim-fade">
            <div class="qik-greeting-badge">
                <span class="qik-paper-shape-back" aria-hidden="true"></span>
                <span class="qik-paper-shape" aria-hidden="true"></span>
                <p class="qik-dash-greeting">
                    Halo, <strong>{{ Str::limit(auth()->user()->name, 20) }}</strong>
                    @if(request('q'))
                        — Hasil pencarian: <em class="qik-search-query" title="{{ request('q') }}">"{{ Str::limit(request('q'), 25) }}"</em>
                    @endif
                </p>
            </div>

            <div class="qik-topbar-right">
                <span class="qik-public-tag">KUIS PUBLIK</span>
                @if($totalAll > 0)
                <span class="qik-count-pill">
                    {{ $totalAll }} Kuis Tersedia
                </span>
                @endif

                @if(request('q'))
                <a href="{{ url('/dashboard') }}" class="qik-dash-reset">Reset Pencarian</a>
                @endif
            </div>

        </div>

        {{-- Tumpukan Baris Kertas (4 Kartu per Baris, Saling Overlap) --}}
        @if($totalShown > 0)
        <div class="qik-paper-stack">
            @foreach ($quizzes->chunk(4) as $rowIndex => $quizRow)
            @php
            $isLastRow = $loop->last;
            $showAddSlot = $isLastRow && !request('q') && $quizRow->count() < 4;
                $addDelay=($rowIndex * 0.12) + ($quizRow->count() * 0.06);
                @endphp
                <div class="qik-paper-row qik-anim-row"
                    style="z-index: {{ $loop->iteration }}; --row-delay: {{ $rowIndex * 0.12 }}s;">
                    <div class="qik-quiz-grid">
                        @foreach ($quizRow as $quiz)
                        @php
                        $globalIndex = ($rowIndex * 4) + $loop->index;
                        $theme = $cardThemes[$globalIndex % count($cardThemes)];
                        $cardDelay = ($rowIndex * 0.12) + ($loop->index * 0.06);
                        @endphp
                        <a href="{{ url('/quizzes/' . $quiz->id) }}" class="qik-quiz-card qik-anim-card"
                            style="--card-bg: {{ $theme['bg'] }}; --card-back: {{ $theme['back'] }}; --card-rot: {{ $theme['rot'] }}; --back-rot: {{ $theme['backRot'] }}; --card-delay: {{ $cardDelay }}s;">
                            <div class="qik-quiz-top-wrap">
                                <span class="qik-quiz-sheet-back" aria-hidden="true"></span>
                                <div class="qik-quiz-sheet-front">
                                    <span class="qik-quiz-tag">KUIS</span>
                                    <h2 class="qik-quiz-title" title="{{ $quiz->title }}">
                                        {{ $quiz->title }}
                                    </h2>
                                </div>
                            </div>

                            <div class="qik-quiz-footer">
                                <div class="qik-quiz-meta-row">
                                    <span class="qik-quiz-soal-badge">{{ $quiz->questions_count ?? 0 }} Soal</span>
                                    <span>{{ $quiz->created_at->translatedFormat('j F Y') }}</span>
                                </div>
                                <div class="qik-quiz-footer-bottom">
                                    <span class="qik-quiz-author">Oleh {{ $quiz->user->name ?? 'Anonim' }}</span>
                                    <span class="qik-quiz-open-hint">Buka &rarr;</span>
                                </div>
                            </div>
                        </a>
                        @endforeach

                        @if($showAddSlot)
                        <a href="{{ url('/quizzes/create') }}"
                            class="qik-quiz-card qik-quiz-card--create qik-anim-card"
                            style="--card-delay: {{ $addDelay }}s;">
                            <div class="qik-create-slot-inner">
                                <span class="qik-create-plus">+</span>
                                <span class="qik-create-label">Bikin Quizz Baru</span>
                                <span class="qik-create-sub">Buat &amp; bagikan kuis publik</span>
                            </div>
                        </a>

                        @endif
                    </div>
                </div>
                @endforeach
        </div>

        {{-- Pagination Bootstrap 5 --}}
        @if ($quizzes->hasPages())
        <div class="qik-dash-pagination qik-anim-fade">
            {{ $quizzes->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif
        @else
        <div class="qik-paper-row qik-anim-row">
            <div class="qik-dash-empty">
                <h3>Belum ada kuis yang tersedia</h3>
                <p class="mb-3">Mulai buat kuis pertamamu atau coba kata kunci pencarian lain.</p>
                <a href="{{ url('/quizzes/create') }}" class="btn">Bikin Quizz Sekarang</a>
            </div>
        </div>
        @endif
    </div>
</section>

</main>
@include('partials.footer')
</body>

</html>