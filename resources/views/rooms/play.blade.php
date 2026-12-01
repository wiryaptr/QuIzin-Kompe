<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jawab Kuis - Room {{ $room->code }} | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/play.css') }}">
</head>

<body>
    @php
        $optionStyles = [
            ['bg' => '#DD6638', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
            ['bg' => '#2193AE', 'fg' => '#ffffff', 'rot' => '1.1deg'],
            ['bg' => '#74B01C', 'fg' => '#ffffff', 'rot' => '0.9deg'],
            ['bg' => '#954E7A', 'fg' => '#ffffff', 'rot' => '-1deg'],
            ['bg' => '#EC963F', 'fg' => '#ffffff', 'rot' => '-0.8deg'],
            ['bg' => '#466A9C', 'fg' => '#ffffff', 'rot' => '1.2deg'],
        ];
        $letters = range('A', 'Z');
        $isFinishedOrCompleted = ($totalQuestions > 0 && ! $currentQuestion) || ($room->status === 'finished');
    @endphp

    <div class="qik-play-header-wrap">
        <header class="qik-play-header">
            <div class="qik-quizin-tag">Quizin Kompe</div>

            <div class="qik-header-meta">
                <span class="qik-pill">ROOM: <strong>{{ $room->code }}</strong></span>
                @if ($participant)
                    <span class="qik-pill">PESERTA: <strong>{{ $participant->nickname }}</strong></span>
                    <span class="qik-pill qik-pill-score">{{ $participant->total_score }} PTS</span>
                @endif
            </div>
        </header>
    </div>

    <main class="qik-play-stage">
        <div class="qik-play-board">
            @if (session('success'))
                <div class="alert alert-success py-2 px-3 mb-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($totalQuestions === 0)
                <div class="qik-state-card">
                    <h2 class="h4 fw-bold mb-2">Belum ada soal pada kuis ini.</h2>
                    <p class="mb-0" style="color: rgba(247, 233, 213, 0.85);">
                        Silakan tunggu host memulai atau mengakhiri sesi.
                    </p>
                </div>
            @elseif ($isFinishedOrCompleted)
                <div class="qik-state-card">
                    <h2 class="h3 fw-bold mb-2">Semua soal sudah selesai dijawab!</h2>
                    <p class="mb-2">
                        Total soal terjawab: <strong>{{ $answeredCount }} / {{ $totalQuestions }}</strong>
                    </p>
                    <p class="mb-3" style="color: rgba(247, 233, 213, 0.85);">
                        Mengarahkan ke halaman leaderboard...
                    </p>
                    <a id="leaderboardRedirectLink"
                       href="{{ route('rooms.leaderboard', $room->code) }}"
                       class="qik-action-link">
                        Menuju Leaderboard →
                    </a>
                </div>

                <script>
                    (() => {
                        const targetUrl = document.getElementById('leaderboardRedirectLink')?.href;
                        if (!targetUrl) return;
                        setTimeout(() => {
                            window.location.replace(targetUrl);
                        }, 600);
                    })();
                </script>
            @else
                @php
                    $questionText = is_array($currentQuestion)
                        ? ($currentQuestion['question_text'] ?? $currentQuestion['prompt'] ?? $currentQuestion['text'] ?? 'Soal tanpa teks')
                        : ($currentQuestion->question_text ?? $currentQuestion->prompt ?? $currentQuestion->text ?? 'Soal tanpa teks');

                    $questionId = is_array($currentQuestion) ? $currentQuestion['id'] : $currentQuestion->id;
                    $options = is_array($currentQuestion) ? ($currentQuestion['options'] ?? []) : ($currentQuestion->options ?? []);
                    $currentNumber = min($answeredCount + 1, $totalQuestions);
                    $progressPercent = $totalQuestions > 0 ? round(($answeredCount / $totalQuestions) * 100) : 0;
                @endphp

                <div class="qik-top-strip">
                    <div class="qik-quiz-title-box">
                        <h1 class="qik-quiz-title">{{ $room->quiz?->title ?? 'Kuis' }}</h1>
                    </div>

                    <div class="qik-progress-wrap">
                        <div class="qik-progress-meta">
                            <span>SOAL {{ $currentNumber }} / {{ $totalQuestions }}</span>
                            <span>TERJAWAB: {{ $answeredCount }}</span>
                        </div>
                        <div class="qik-progress-track">
                            <div class="qik-progress-fill" style="--qik-progress: {{ $progressPercent }}%;"></div>
                        </div>
                    </div>
                </div>

                <section class="qik-question-card">
                    <span class="qik-question-badge">Pertanyaan #{{ $currentNumber }}</span>
                    <h2 class="qik-question-text">{{ $questionText }}</h2>
                </section>

                <form id="answerForm" method="POST" action="{{ route('rooms.answers.submit', $room->code) }}">
                    @csrf
                    <input type="hidden" name="question_id" value="{{ $questionId }}">
                    <input type="hidden" name="response_time_ms" id="responseTimeMs" value="0">

                    <div class="qik-options-grid">
                        @foreach ($options as $index => $option)
                            @php
                                $optionId = is_array($option)
                                    ? ($option['id'] ?? $option['option_id'] ?? '')
                                    : ($option->id ?? $option->option_id ?? '');

                                $optionText = is_array($option)
                                    ? ($option['option_text'] ?? $option['text'] ?? $option['label'] ?? 'Opsi')
                                    : ($option->option_text ?? $option->text ?? $option->label ?? 'Opsi');

                                $style = $optionStyles[$index % count($optionStyles)];
                                $keyLabel = $letters[$index] ?? ($index + 1);
                            @endphp

                            <label class="qik-option-card"
                                   style="--opt-bg: {{ $style['bg'] }}; --opt-fg: {{ $style['fg'] }}; --opt-rot: {{ $style['rot'] }};">
                                <input type="radio"
                                       name="option_id"
                                       value="{{ $optionId }}"
                                       class="qik-option-radio option-choice">
                                <span class="qik-option-key">{{ $keyLabel }}</span>
                                <span class="qik-option-label">{{ $optionText }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div id="submittingBanner" class="qik-submitting-banner">
                        Mengirim jawaban...
                    </div>
                </form>

                <script>
                    (() => {
                        const questionShownAt = performance.now();
                        const form = document.getElementById('answerForm');
                        const responseTimeInput = document.getElementById('responseTimeMs');
                        const banner = document.getElementById('submittingBanner');
                        const radios = document.querySelectorAll('.option-choice');
                        let isSubmitting = false;

                        radios.forEach((radio) => {
                            radio.addEventListener('change', () => {
                                if (isSubmitting || !radio.value) return;
                                isSubmitting = true;

                                document.querySelectorAll('.qik-option-card').forEach((card) => {
                                    card.classList.remove('is-selected');
                                });
                                const parentCard = radio.closest('.qik-option-card');
                                if (parentCard) {
                                    parentCard.classList.add('is-selected');
                                }

                                if (banner) {
                                    banner.classList.add('is-visible');
                                }

                                responseTimeInput.value = Math.max(0, Math.round(performance.now() - questionShownAt));
                                form.submit();
                            });
                        });
                    })();
                </script>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>