@php
    $pageTitle = 'Kuis Saya';
    $activeNav = 'quizzes';

    $cardThemes = [
        ['bg' => '#D4BC43', 'back' => '#8E7D28', 'rot' => '-1.1deg', 'backRot' => '1.4deg'],
        ['bg' => '#8FA9B8', 'back' => '#5C707B', 'rot' => '0.8deg', 'backRot' => '-1.2deg'],
        ['bg' => '#1A8DA8', 'back' => '#105B6D', 'rot' => '-0.7deg', 'backRot' => '1.1deg'],
        ['bg' => '#914B75', 'back' => '#5E2E4B', 'rot' => '1.0deg', 'backRot' => '-1.3deg'],
    ];
@endphp

@include('partials.navbar_dashboard')
<link rel="stylesheet" href="{{ asset('css/quizzes.css') }}">

<section class="qik-quizpage-wrapper">
    <div class="qik-quizpage-container">
        <div class="qik-lobby-panel">
            <h1 class="qik-lobby-title">
                Kuis Saya <span class="qik-lobby-name">{{ auth()->user()->name }}</span>
            </h1>
            <p class="qik-lobby-sub">Kelola kuis yang sudah kamu buat, lihat statistik, atau buat kuis baru.</p>
            <div class="qik-lobby-chips">
                <span class="qik-chip">Total kuis: {{ $quizzes->total() }}</span>
                <a href="{{ route('dashboard') }}" class="qik-chip">&larr; Dashboard</a>
                <a href="{{ route('quizzes.create') }}" class="qik-chip qik-chip--action">+ Buat kuis baru</a>
            </div>
        </div>

        @if (session('success'))
            <div class="qik-alert-paper" role="alert">
                <span><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</span>
            </div>
        @endif

        @if ($quizzes->count())
            <div class="qik-paper-stack">
                @foreach ($quizzes->chunk(4) as $rowIndex => $quizRow)
                    <div class="qik-paper-row qik-anim-row"
                        style="z-index: {{ $loop->iteration }}; --row-delay: {{ $rowIndex * 0.12 }}s;">
                        <div class="qik-quiz-grid">
                            @foreach ($quizRow as $quiz)
                                @php
                                    $globalIndex = ($rowIndex * 4) + $loop->index;
                                    $theme = $cardThemes[$globalIndex % count($cardThemes)];
                                    $cardDelay = ($rowIndex * 0.12) + ($loop->index * 0.06);
                                @endphp
                                <div class="qik-myquiz-card qik-anim-card"
                                    style="--card-bg: {{ $theme['bg'] }}; --card-back: {{ $theme['back'] }}; --card-rot: {{ $theme['rot'] }}; --back-rot: {{ $theme['backRot'] }}; --card-delay: {{ $cardDelay }}s;">
                                    <a href="{{ route('quizzes.show', $quiz) }}" class="qik-myquiz-link">
                                        <div class="qik-quiz-top-wrap">
                                            <span class="qik-quiz-sheet-back" aria-hidden="true"></span>
                                            <div class="qik-quiz-sheet-front">
                                                <h2 class="qik-quiz-title" title="{{ $quiz->title }}">
                                                    {{ $quiz->title }}
                                                </h2>
                                            </div>
                                        </div>
                                    </a>

                                    <div class="qik-quiz-footer">
                                        <div class="qik-quiz-meta-row">
                                            <span>{{ $quiz->questions_count }} Soal</span>
                                            <span>{{ $quiz->created_at->translatedFormat('d M Y, H:i') }}</span>
                                        </div>

                                        <div class="qik-card-actions">
                                            <a href="{{ route('quizzes.edit', $quiz) }}"
                                                class="qik-action-chip qik-action-chip--edit" title="Edit Kuis">
                                                <i class="fa-solid fa-pen"></i> Edit
                                            </a>
                                            <a href="{{ route('quizzes.stats', $quiz) }}"
                                                class="qik-action-chip qik-action-chip--stats" title="Lihat Statistik">
                                                <i class="fa-solid fa-chart-column"></i> Statistik
                                            </a>
                                            <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST"
                                                class="d-inline ms-auto"
                                                onsubmit="return confirm('Hapus kuis ini beserta semua soalnya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="qik-action-chip qik-action-chip--delete"
                                                    title="Hapus Kuis">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($quizzes->hasPages())
                <div class="qik-dash-pagination">
                    {{ $quizzes->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="qik-paper-row qik-anim-row">
                <div class="qik-dash-empty">
                    <h3>Belum ada kuis yang kamu buat</h3>
                    <p class="mb-3">Klik tombol di bawah untuk mulai merancang kuis pertamamu.</p>
                    <a href="{{ route('quizzes.create') }}" class="btn">+ Buat Kuis Pertama</a>
                </div>
            </div>
        @endif
    </div>
</section>

</main>
@include('partials.footer')
</body>

</html>