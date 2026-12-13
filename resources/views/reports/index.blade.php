@php
    $pageTitle = 'Riwayat & Skor';
    $activeNav = 'reports';

    $rowAccents = [
        ['accent' => '#D4BC43', 'badgeBg' => '#070707', 'badgeFg' => '#FFE14D', 'rot' => '-0.7deg'],
        ['accent' => '#2193AE', 'badgeBg' => '#070707', 'badgeFg' => '#60CDE3', 'rot' => '0.6deg'],
        ['accent' => '#DD6638', 'badgeBg' => '#070707', 'badgeFg' => '#F7E9D5', 'rot' => '-0.5deg'],
        ['accent' => '#74B01C', 'badgeBg' => '#070707', 'badgeFg' => '#97DA79', 'rot' => '0.7deg'],
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endpush

@include('partials.navbar_dashboard')

<section class="qik-dash-wrapper qik-rep-wrapper">
    <div class="qik-dash-container">
        <div class="qik-dash-topbar qik-anim-fade">
            <div class="qik-greeting-badge">
                <span class="qik-paper-shape-back" aria-hidden="true"></span>
                <span class="qik-paper-shape" aria-hidden="true"></span>
                <h1 class="qik-dash-greeting qik-rep-heading">RIWAYAT &amp; SKOR</h1>
            </div>

            <div class="qik-topbar-right">
                <span class="qik-public-tag">{{ auth()->user()->name }}</span>
                <span class="qik-count-pill">{{ $totalGames }} Kuis Dikerjakan</span>
            </div>
        </div>

        {{-- Ringkasan Statistik --}}
        <div class="qik-rep-stats-grid qik-anim-fade">
            <div class="qik-rep-stat-card">
                <span class="qik-rep-stat-label">Total Kuis</span>
                <strong class="qik-rep-stat-value">{{ $totalGames }}</strong>
                <span class="qik-rep-stat-sub">Sesi permainan tercatat</span>
            </div>

            <div class="qik-rep-stat-card">
                <span class="qik-rep-stat-label">Total Poin</span>
                <strong class="qik-rep-stat-value">{{ number_format($totalScore) }} pts</strong>
                <span class="qik-rep-stat-sub">Akumulasi seluruh kuis</span>
            </div>

            <div class="qik-rep-stat-card">
                <span class="qik-rep-stat-label">Akurasi Jawaban</span>
                <strong class="qik-rep-stat-value">{{ $accuracyPct }}%</strong>
                <span class="qik-rep-stat-sub">{{ $totalCorrect }}/{{ $totalAnswered }} benar</span>
            </div>
        </div>

        {{-- Daftar Riwayat Kuis --}}
        @if ($histories->isNotEmpty())
            <div class="qik-rep-sheet qik-anim-row">
                <div class="qik-rep-sheet-head">
                    <h2 class="qik-rep-sheet-title">Kuis yang Sudah Dikerjakan</h2>
                    <a href="{{ url('/dashboard') }}" class="qik-rep-back-btn">← Kembali ke Kuis Publik</a>
                </div>

                <div class="qik-rep-list">
                    @foreach ($histories as $item)
                        @php
                            $theme = $rowAccents[$loop->index % count($rowAccents)];
                            $quizTitle = $item->room?->quiz?->title ?? 'Kuis Tanpa Judul';
                            $roomCode = $item->room?->code;
                            $roomStatus = strtolower((string) ($item->room?->status ?? ''));
                            $correctCount = (int) ($item->correct_answers_count ?? 0);
                            $answeredCount = (int) ($item->answered_questions_count ?? 0);
                            $scoreVal = (int) ($item->total_score ?? 0);
                            $playedDate = $item->created_at ? $item->created_at->translatedFormat('j F Y, H:i') : '-';
                        @endphp
                        <article class="qik-rep-item"
                            style="--rep-accent: {{ $theme['accent'] }}; --rep-badge-bg: {{ $theme['badgeBg'] }}; --rep-badge-fg: {{ $theme['badgeFg'] }}; --rep-rot: {{ $theme['rot'] }};">
                            <div class="qik-rep-item-main">
                                <div class="qik-rep-item-top">
                                    <span class="qik-rep-quiz-chip">KUIS</span>
                                    @if ($roomCode)
                                        <span class="qik-rep-room-code">ROOM: {{ $roomCode }}</span>
                                    @endif
                                    @if ($roomStatus !== '')
                                        <span class="qik-rep-status">{{ strtoupper($roomStatus) }}</span>
                                    @endif
                                </div>

                                <h3 class="qik-rep-quiz-title">{{ $quizTitle }}</h3>

                                <div class="qik-rep-submeta">
                                    <span>Nickname: <strong>{{ $item->nickname }}</strong></span>
                                    <span>•</span>
                                    <span>{{ $playedDate }}</span>
                                    <span>•</span>
                                    <span>{{ $correctCount }}/{{ $answeredCount }} jawaban benar</span>
                                </div>
                            </div>

                            <div class="qik-rep-item-side">
                                <div class="qik-rep-score-box">
                                    <span class="qik-rep-score-num">{{ $scoreVal }}</span>
                                    <span class="qik-rep-score-unit">PTS</span>
                                </div>

                                @if ($roomCode && $roomStatus === 'finished')
                                    <a href="{{ route('rooms.leaderboard', $roomCode) }}?pid={{ $item->id }}" class="qik-rep-detail-link">
                                        Lihat Leaderboard →
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="qik-paper-row qik-anim-row">
                <div class="qik-dash-empty">
                    <h3>Belum ada riwayat kuis</h3>
                    <p class="mb-3">Kamu belum menyelesaikan atau bergabung di sesi kuis mana pun.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ url('/dashboard') }}" class="btn">Jelajahi Kuis Publik</a>
                        <a href="{{ url('/rooms/join') }}" class="btn" style="--btn-bg: var(--dl-vitality); --btn-fg: #fff; --btn-hover-bg: var(--dl-ivory); --btn-hover-fg: var(--dl-vitality);">Join Room</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

</main>
@include('partials.footer')
</body>

</html>
