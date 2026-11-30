<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lobby Room - {{ $room->code }}</title>
</head>

<body>
    @php
        $isHost = auth()->check() && auth()->id() === $room->host_id;
    @endphp

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <h1>Lobby Room</h1>
    <p>Kode Room: <strong>{{ $room->code }}</strong></p>
    <p>Status: <strong>{{ $room->status }}</strong></p>

    @if ($room->quiz)
        <p>Kuis: <strong>{{ $room->quiz->title }}</strong></p>
        @if ($room->quiz->description)
            <p>{{ $room->quiz->description }}</p>
        @endif
    @endif

    <h2>
        {{ $room->status === 'waiting' ? 'Peserta' : 'Leaderboard' }} ({{ $participants->count() }})
    </h2>

    @if ($participants->isEmpty())
        <p>Belum ada peserta yang bergabung.</p>
    @elseif ($room->status === 'waiting')
        <ul>
            @foreach ($participants as $participant)
                <li>{{ $participant->nickname }}</li>
            @endforeach
        </ul>
    @else
        <ol>
            @foreach ($participants as $participant)
                <li>
                    <strong>{{ $participant->nickname }}</strong> — Skor: {{ $participant->total_score }}
                </li>
            @endforeach
        </ol>
    @endif

    @if ($isHost)
        <div>
            @if ($room->status === 'waiting')
                <form method="POST" action="{{ route('rooms.start', $room->code) }}" style="display:inline;">
                    @csrf
                    <button type="submit">Mulai Permainan</button>
                </form>
            @endif

            @if ($room->status !== 'finished')
                <form method="POST" action="{{ route('rooms.finish', $room->code) }}" style="display:inline;" onsubmit="return confirm('Akhiri permainan ini?')">
                    @csrf
                    <button type="submit">Akhiri Permainan</button>
                </form>
            @endif
        </div>

        <p>
            <a href="{{ route('quizzes.show', $room->quiz_id) }}">Kembali ke detail kuis</a>
        </p>

        @if ($room->status === 'active')
            <script>
                setInterval(() => {
                    window.location.reload();
                }, 3000);
            </script>
        @endif
    @else
        @if ($room->status === 'waiting')
            <p>Menunggu host memulai permainan...</p>

            <div id="lobbyConfig"
                data-lobby-url="{{ route('rooms.lobby', $room->code) }}"
                data-play-url="{{ route('rooms.questions', $room->code) }}"
                data-leaderboard-url="{{ route('rooms.leaderboard', $room->code) }}">
            </div>

            <script>
                const lobbyConfig = document.getElementById('lobbyConfig').dataset;
                const lobbyUrl = lobbyConfig.lobbyUrl;
                const playUrl = lobbyConfig.playUrl;
                const leaderboardUrl = lobbyConfig.leaderboardUrl;

                const pollStatus = setInterval(async () => {
                    try {
                        const response = await fetch(lobbyUrl, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        if (!response.ok) return;

                        const payload = await response.json();
                        const currentStatus = payload?.data?.room?.status;

                        if (currentStatus === 'active') {
                            clearInterval(pollStatus);
                            window.location.href = playUrl;
                        } else if (currentStatus === 'finished') {
                            clearInterval(pollStatus);
                            window.location.href = leaderboardUrl;
                        }
                    } catch (err) {
                        // Abaikan error jaringan sementara agar polling terus berjalan
                    }
                }, 2500);
            </script>
        @elseif ($room->status === 'active')
            <p>Permainan sedang berlangsung! Mengarahkan ke halaman kuis...</p>
            <div id="redirectConfig" data-target-url="{{ route('rooms.questions', $room->code) }}"></div>
            <script>
                window.location.href = document.getElementById('redirectConfig').dataset.targetUrl;
            </script>
        @else
            <p>Permainan telah selesai. Mengarahkan ke leaderboard...</p>
            <div id="redirectConfig" data-target-url="{{ route('rooms.leaderboard', $room->code) }}"></div>
            <script>
                window.location.href = document.getElementById('redirectConfig').dataset.targetUrl;
            </script>
        @endif

        <p>
            <a href="{{ url('/') }}">Kembali ke beranda</a>
        </p>
    @endif
</body>

</html>