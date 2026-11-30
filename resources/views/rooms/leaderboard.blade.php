<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Leaderboard - Room {{ $room->code }}</title>
</head>

<body>
    <h1>Leaderboard — {{ $room->quiz?->title ?? 'Kuis' }}</h1>
    <p>Kode Room: <strong>{{ $room->code }}</strong> | Status: <strong>{{ $room->status }}</strong></p>

    @if ($leaderboard->isEmpty())
        <p>Belum ada data skor peserta.</p>
    @else
        <ol>
            @foreach ($leaderboard as $row)
                <li>
                    <strong>{{ $row['nickname'] }}</strong>
                    @if ($currentParticipantId && (int) $currentParticipantId === (int) $row['participant_id'])
                        <em>(Kamu)</em>
                    @endif
                    — Skor: <strong>{{ $row['total_score'] }}</strong>
                    ({{ $row['correct_answers'] }}/{{ $row['answered_questions'] }} benar)
                </li>
            @endforeach
        </ol>
    @endif

    <p>
        <a href="{{ url('/') }}">Kembali ke beranda</a>
    </p>
</body>

</html>