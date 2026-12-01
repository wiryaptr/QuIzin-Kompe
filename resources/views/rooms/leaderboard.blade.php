<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - Room {{ $room->code }} | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/leaderboard.css') }}">
</head>

<body>
    @php
        $rows = collect($leaderboard)->values();
        $first = $rows->get(0);
        $second = $rows->get(1);
        $third = $rows->get(2);
        $selfRow = $currentParticipantId
            ? $rows->first(fn ($item) => (int) ($item['participant_id'] ?? 0) === (int) $currentParticipantId)
            : null;
        $selfRank = $selfRow
            ? $rows->search(fn ($item) => (int) ($item['participant_id'] ?? 0) === (int) $currentParticipantId) + 1
            : null;
    @endphp

    <div class="qik-lb-header-wrap">
        <header class="qik-lb-header">
            <div class="qik-quizin-tag">Quizin Kompe</div>
            <a href="{{ url('/') }}" class="qik-exit-btn">Keluar</a>
        </header>
    </div>

    <main class="qik-lb-stage">
        <div class="qik-lb-board">
            <div class="qik-lb-title-wrap">
                <h1 class="qik-lb-title">Leaderboard</h1>
                <div class="qik-lb-subtitle">
                    <span class="qik-lb-pill">KUIS: <strong>{{ $room->quiz?->title ?? 'Kuis' }}</strong></span>
                    <span class="qik-lb-pill">KODE ROOM: <strong>{{ $room->code }}</strong></span>
                    <span class="qik-lb-pill">STATUS: <strong>{{ strtoupper($room->status) }}</strong></span>
                </div>
            </div>

            @if ($rows->isEmpty())
                <div class="qik-empty-podium">
                    <p class="mb-3 fw-bold">Belum ada data skor peserta.</p>
                    <a href="{{ url('/') }}" class="qik-exit-btn">Kembali ke beranda</a>
                </div>
            @else
                <div class="qik-lb-grid">
                    {{-- Panel Kiri: Peringkat Lengkap --}}
                    <aside class="qik-side-panel">
                        <div>
                            <h2 class="qik-side-heading">Semua Peringkat</h2>
                            <ol class="qik-rank-list">
                                @foreach ($rows as $idx => $row)
                                    @php
                                        $isSelf = $currentParticipantId && (int) $currentParticipantId === (int) ($row['participant_id'] ?? 0);
                                    @endphp
                                    <li class="qik-rank-item {{ $isSelf ? 'is-self' : '' }}">
                                        <span class="text-truncate">
                                            #{{ $idx + 1 }} {{ $row['nickname'] }}
                                            @if ($isSelf)
                                                <span class="qik-you-tag">Kamu</span>
                                            @endif
                                        </span>
                                        <span class="text-nowrap">{{ $row['total_score'] }} pts</span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </aside>

                    {{-- Tengah: Podium 3 Besar (#3 kiri, #1 tengah, #2 kanan) --}}
                    <section class="qik-podium-stage" aria-label="Podium 3 Besar">
                        @if ($third)
                            @php
                                $isSelf3 = $currentParticipantId && (int) $currentParticipantId === (int) ($third['participant_id'] ?? 0);
                            @endphp
                            <div class="qik-podium-slot qik-podium-3">
                                <div class="qik-podium-label">
                                    <span class="qik-podium-rank">#3</span>
                                    <span>{{ $third['nickname'] }}</span>
                                    @if ($isSelf3)
                                        <span class="qik-you-tag">Kamu</span>
                                    @endif
                                </div>
                                <div class="qik-podium-bar">
                                    <span class="qik-podium-score">{{ $third['total_score'] }} pts</span>
                                    <span class="qik-podium-sub">{{ $third['correct_answers'] }}/{{ $third['answered_questions'] }} benar</span>
                                </div>
                            </div>
                        @endif

                        @if ($first)
                            @php
                                $isSelf1 = $currentParticipantId && (int) $currentParticipantId === (int) ($first['participant_id'] ?? 0);
                            @endphp
                            <div class="qik-podium-slot qik-podium-1">
                                <div class="qik-podium-label">
                                    <span class="qik-podium-rank">#1</span>
                                    <span>{{ $first['nickname'] }}</span>
                                    @if ($isSelf1)
                                        <span class="qik-you-tag">Kamu</span>
                                    @endif
                                </div>
                                <div class="qik-podium-bar">
                                    <span class="qik-podium-score">{{ $first['total_score'] }} pts</span>
                                    <span class="qik-podium-sub">{{ $first['correct_answers'] }}/{{ $first['answered_questions'] }} benar</span>
                                </div>
                            </div>
                        @endif

                        @if ($second)
                            @php
                                $isSelf2 = $currentParticipantId && (int) $currentParticipantId === (int) ($second['participant_id'] ?? 0);
                            @endphp
                            <div class="qik-podium-slot qik-podium-2">
                                <div class="qik-podium-label">
                                    <span class="qik-podium-rank">#2</span>
                                    <span>{{ $second['nickname'] }}</span>
                                    @if ($isSelf2)
                                        <span class="qik-you-tag">Kamu</span>
                                    @endif
                                </div>
                                <div class="qik-podium-bar">
                                    <span class="qik-podium-score">{{ $second['total_score'] }} pts</span>
                                    <span class="qik-podium-sub">{{ $second['correct_answers'] }}/{{ $second['answered_questions'] }} benar</span>
                                </div>
                            </div>
                        @endif
                    </section>

                    {{-- Panel Kanan: Ringkasan Performa & Navigasi --}}
                    <aside class="qik-side-panel">
                        <div>
                            <h2 class="qik-side-heading">Ringkasan</h2>
                            <div class="qik-stat-box">
                                <div class="small text-muted">Total Peserta</div>
                                <div class="fw-bold fs-6">{{ $rows->count() }} orang</div>
                            </div>

                            @if ($selfRow && $selfRank)
                                <div class="qik-stat-box">
                                    <div class="small text-muted">Posisi Kamu ({{ $selfRow['nickname'] }})</div>
                                    <div class="fw-bold fs-6">
                                        Peringkat #{{ $selfRank }} — {{ $selfRow['total_score'] }} pts
                                    </div>
                                    <div class="small">
                                        Akurasi: {{ $selfRow['correct_answers'] }}/{{ $selfRow['answered_questions'] }} jawaban benar
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-2">
                            <a href="{{ url('/') }}" class="btn w-100 fw-bold" style="--btn-bg: var(--dl-orange); --btn-fg: #fff;">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>