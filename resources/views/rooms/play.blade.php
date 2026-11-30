<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Jawab Kuis - Room {{ $room->code }}</title>
</head>

<body>
    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
    <p>{{ session('error') }}</p>
    @endif

    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <h1>{{ $room->quiz?->title ?? 'Kuis' }}</h1>
    <p>Kode Room: <strong>{{ $room->code }}</strong> | Status: <strong>{{ $room->status }}</strong></p>

    @if ($participant)
    <p>
        Peserta: <strong>{{ $participant->nickname }}</strong> —
        Skor Saat Ini: <strong>{{ $participant->total_score }}</strong>
    </p>
    @endif

    @if ($totalQuestions === 0)
    <p>Belum ada soal pada kuis ini.</p>
    @elseif (! $currentQuestion)
    <h2>Semua soal sudah selesai dijawab!</h2>
    <p>Total soal terjawab: <strong>{{ $answeredCount }} / {{ $totalQuestions }}</strong></p>
    <p>Menunggu permainan berakhir atau melihat hasil akhir...</p>
    <p>
        <a href="{{ route('rooms.leaderboard', $room->code) }}">Lihat Leaderboard</a>
    </p>
    @else
    @php
    $questionText = is_array($currentQuestion)
    ? ($currentQuestion['question_text'] ?? $currentQuestion['prompt'] ?? $currentQuestion['text'] ?? 'Soal tanpa teks')
    : ($currentQuestion->question_text ?? $currentQuestion->prompt ?? $currentQuestion->text ?? 'Soal tanpa teks');

    $questionId = is_array($currentQuestion) ? $currentQuestion['id'] : $currentQuestion->id;
    $options = is_array($currentQuestion) ? ($currentQuestion['options'] ?? []) : ($currentQuestion->options ?? []);
    @endphp

    <div style="margin-bottom: 20px; padding: 16px; border: 1px solid #ccc;">
        <p>Soal <strong>{{ min($answeredCount + 1, $totalQuestions) }}</strong> dari <strong>{{ $totalQuestions }}</strong></p>
        <h3>{{ $questionText }}</h3>

        <form id="answerForm" method="POST" action="{{ route('rooms.answers.submit', $room->code) }}">
            @csrf
            <input type="hidden" name="question_id" value="{{ $questionId }}">
            <input type="hidden" name="response_time_ms" id="responseTimeMs" value="0">

            @foreach ($options as $option)
            @php
            $optionId = is_array($option)
            ? ($option['id'] ?? $option['option_id'] ?? '')
            : ($option->id ?? $option->option_id ?? '');

            $optionText = is_array($option)
            ? ($option['option_text'] ?? $option['text'] ?? $option['label'] ?? 'Opsi')
            : ($option->option_text ?? $option->text ?? $option->label ?? 'Opsi');
            @endphp

            <div style="margin: 8px 0;">
                <label style="cursor: pointer;">
                    <input type="radio" name="option_id" value="{{ $optionId }}" class="option-choice">
                    {{ $optionText }}
                </label>
            </div>
            @endforeach
        </form>
    </div>

    <script>
        const questionShownAt = performance.now();
        const form = document.getElementById('answerForm');
        const responseTimeInput = document.getElementById('responseTimeMs');
        const radios = document.querySelectorAll('.option-choice');
        let isSubmitting = false;

        radios.forEach((radio) => {
            radio.addEventListener('change', () => {
                if (isSubmitting || !radio.value) return;
                isSubmitting = true;

                responseTimeInput.value = Math.max(0, Math.round(performance.now() - questionShownAt));
                form.submit();
            });
        });
    </script>
    @endif

    <p>
        <a href="{{ route('rooms.lobby', $room->code) }}">Kembali ke Lobby</a>
    </p>
</body>

</html>