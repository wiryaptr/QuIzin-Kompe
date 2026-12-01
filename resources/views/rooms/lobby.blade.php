@php
    if ($room->status === 'active') {
        $participants = $participants->sortByDesc('total_score')->values();
    }
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lobby Room - {{ $room->code }} | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lobby.css') }}">
</head>

<body>
    @php
        $isHost = auth()->check() && auth()->id() === $room->host_id;
        /** @var \Illuminate\Session\Store $session */
        $session = request()->session();
        $currentParticipantId = $session->get('participant_id');
        $currentParticipant = $currentParticipantId
            ? $participants->firstWhere('id', $currentParticipantId)
            : null;
        $displayName = $currentParticipant?->nickname
            ?? $session->get('nickname')
            ?? (auth()->check() ? auth()->user()->name : 'PESERTA');

        // Palet warna cerah & kontras tinggi (konsisten antar Lobby, Leaderboard & Podium 1-3)
        $palettes = [
            ['bg' => '#DD6638', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
            ['bg' => '#954E7A', 'fg' => '#ffffff', 'rot' => '1.2deg'],
            ['bg' => '#EC963F', 'fg' => '#070707', 'rot' => '-0.8deg'],
            ['bg' => '#2193AE', 'fg' => '#ffffff', 'rot' => '1.4deg'],
            ['bg' => '#60CDE3', 'fg' => '#070707', 'rot' => '1deg'],
            ['bg' => '#74B01C', 'fg' => '#ffffff', 'rot' => '-1.3deg'],
            ['bg' => '#088A5C', 'fg' => '#ffffff', 'rot' => '0.9deg'],
            ['bg' => '#FF472E', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
            ['bg' => '#FFE14D', 'fg' => '#070707', 'rot' => '1.1deg'],
            ['bg' => '#C288F0', 'fg' => '#070707', 'rot' => '-0.9deg'],
            ['bg' => '#466A9C', 'fg' => '#ffffff', 'rot' => '1.2deg'],
            ['bg' => '#97DA79', 'fg' => '#070707', 'rot' => '-1deg'],
            ['bg' => '#E04F8B', 'fg' => '#ffffff', 'rot' => '1.1deg'],
            ['bg' => '#2BB673', 'fg' => '#070707', 'rot' => '-1.2deg'],
            ['bg' => '#F2B84B', 'fg' => '#070707', 'rot' => '0.8deg'],
            ['bg' => '#5C5CE6', 'fg' => '#ffffff', 'rot' => '-1.3deg'],
            ['bg' => '#FF8A5B', 'fg' => '#070707', 'rot' => '1deg'],
            ['bg' => '#147D8C', 'fg' => '#ffffff', 'rot' => '-0.9deg'],
            ['bg' => '#B8D948', 'fg' => '#070707', 'rot' => '1.2deg'],
            ['bg' => '#A855F7', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
        ];

        $paletteCount = count($palettes);
        $roomSeed = crc32((string) $room->code);
        $sortedById = $participants->sortBy(fn ($p) => (int) ($p->id ?? 0))->values();
        $themeMapById = [];

        foreach ($sortedById as $idx => $p) {
            $pid = (int) ($p->id ?? 0);
            if ($pid > 0) {
                $paletteIdx = ($roomSeed + $idx) % $paletteCount;
                $themeMapById[$pid] = $palettes[$paletteIdx];
            }
        }

        $getTheme = function ($participant) use ($themeMapById, $palettes, $paletteCount) {
            $pid = (int) (is_array($participant) ? ($participant['id'] ?? 0) : ($participant->id ?? 0));
            if ($pid > 0 && isset($themeMapById[$pid])) {
                return $themeMapById[$pid];
            }
            $nick = (string) (is_array($participant) ? ($participant['nickname'] ?? '') : ($participant->nickname ?? ''));
            $fallbackIdx = crc32($nick !== '' ? $nick : (string) $pid) % $paletteCount;
            return $palettes[$fallbackIdx];
        };
    @endphp

    <div class="qik-lobby-header-wrap">
        <header class="qik-lobby-header">
            <div class="qik-welcome-tag">WELCOME TO</div>
            <div class="qik-quizin-tag">Quizin Kompe</div>
        </header>
    </div>

    <main class="qik-lobby-stage">
        <div class="qik-lobby-board">
            @if (session('success'))
                <div id="lobbySuccessAlert" class="alert alert-success py-2 px-3 mb-3 qik-auto-dismiss" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <section class="qik-greet-stack">
                <div class="qik-greet-panel">
                    @if ($isHost)
                        @if ($room->status === 'waiting')
                            <h1 class="qik-greet-heading">
                                MENUNGGU PESERTA BERGABUNG, <span class="qik-greet-name">{{ $displayName }}</span>!<br>
                                BAGIKAN KODE ROOM &amp; MULAI JIKA SUDAH SIAP!
                            </h1>
                        @elseif ($room->status === 'active')
                            <h1 class="qik-greet-heading">
                                SESI SEDANG BERLANGSUNG — PANTAU PESERTA, <span class="qik-greet-name">{{ $displayName }}</span>!
                            </h1>
                        @else
                            <h1 class="qik-greet-heading">
                                SESI TELAH BERAKHIR — PAPAN SKOR AKHIR
                            </h1>
                        @endif
                    @else
                        @if ($room->status === 'waiting')
                            <h1 class="qik-greet-heading">
                                HALO <span class="qik-greet-name">{{ $displayName }}</span> MOHON DITUNGGU YA KARENA HOST BELUM MEMULAI SESI<br>
                                SEMOGA SUKSES!
                            </h1>
                        @elseif ($room->status === 'active')
                            <h1 class="qik-greet-heading">
                                SESI SEDANG BERLANGSUNG, <span class="qik-greet-name">{{ $displayName }}</span>!
                            </h1>
                        @else
                            <h1 class="qik-greet-heading">
                                SESI TELAH BERAKHIR — PAPAN SKOR AKHIR
                            </h1>
                        @endif
                    @endif

                    <div class="qik-room-meta">
                        <span class="qik-meta-pill">KODE ROOM: <strong id="roomCodeText">{{ $room->code }}</strong></span>
                        <button type="button" id="copyCodeBtn" class="qik-copy-btn">SALIN KODE</button>
                        <span class="qik-meta-pill">STATUS: <strong id="roomStatusText">{{ strtoupper($room->status) }}</strong></span>
                        @if ($room->quiz)
                            <span class="qik-meta-pill">KUIS: <strong>{{ $room->quiz->title }}</strong></span>
                        @endif
                    </div>

                    @if ($room->quiz && $room->quiz->description)
                        <p class="mt-2 mb-0 small" style="color: rgba(247, 233, 213, 0.88);">
                            {{ $room->quiz->description }}
                        </p>
                    @endif
                </div>
            </section>

            <div class="qik-waiting-bar">
                <h2 class="qik-waiting-label">
                    {{ $room->status === 'waiting' ? 'Waiting List' : 'Leaderboard' }}:
                </h2>
                <span id="participantCountBadge" class="qik-count-pill">{{ $participants->count() }} Peserta</span>
            </div>

            @if ($room->status === 'waiting')
                <div id="emptyWaitingText"
                     class="text-center py-4 {{ $participants->isEmpty() ? '' : 'd-none' }}"
                     style="color: var(--dl-ivory); font-weight: 600;">
                    Belum ada peserta yang bergabung.
                </div>

                <div id="waitingParticipantGrid" class="qik-player-grid">
                    @foreach ($participants as $participant)
                        @php
                            $isSelf = $currentParticipantId && (int) $participant->id === (int) $currentParticipantId;
                            $theme = $getTheme($participant);
                        @endphp
                        <div class="qik-player-chip {{ $isSelf ? 'is-self' : '' }}"
                             data-participant-id="{{ $participant->id }}"
                             style="--chip-bg: {{ $theme['bg'] }}; --chip-fg: {{ $theme['fg'] }}; --chip-rot: {{ $theme['rot'] }};">
                            <span class="text-truncate">{{ $participant->nickname }}</span>
                            @if ($isSelf)
                                <span class="qik-self-badge">Kamu</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @elseif ($participants->isEmpty())
                <div class="text-center py-4" style="color: var(--dl-ivory); font-weight: 600;">
                    Belum ada peserta yang bergabung.
                </div>
            @else
                <div id="liveParticipantGrid" class="qik-player-grid">
                    @foreach ($participants as $index => $participant)
                        @php
                            $isSelf = $currentParticipantId && (int) $participant->id === (int) $currentParticipantId;
                            $theme = $getTheme($participant);
                        @endphp
                        <div class="qik-player-chip {{ $isSelf ? 'is-self' : '' }}"
                             data-participant-id="{{ $participant->id }}"
                             style="--chip-bg: {{ $theme['bg'] }}; --chip-fg: {{ $theme['fg'] }}; --chip-rot: {{ $theme['rot'] }};">
                            <span class="text-truncate">
                                <span class="qik-rank-label">#{{ $index + 1 }}</span> {{ $participant->nickname }}
                            </span>
                            <span class="qik-score-pill"><span class="qik-score-value">{{ $participant->total_score }}</span> pts</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="qik-footer-stack">
                <div class="qik-footer-back" aria-hidden="true"></div>
                <div class="qik-lobby-footer-card d-flex flex-wrap align-items-center justify-content-between gap-3">
                    @if ($isHost)
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if ($room->status === 'waiting')
                                <form method="POST" action="{{ route('rooms.start', $room->code) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn">Mulai Permainan</button>
                                </form>
                            @endif

                            @if ($room->status !== 'finished')
                                <form method="POST" action="{{ route('rooms.finish', $room->code) }}" class="d-inline" onsubmit="return confirm('Akhiri permainan ini?')">
                                    @csrf
                                    <button type="submit" class="btn" style="--btn-bg: var(--dl-infernus); --btn-fg: #fff;">
                                        Akhiri Permainan
                                    </button>
                                </form>
                            @endif
                        </div>

                        <a href="{{ route('quizzes.show', $room->quiz_id) }}"
                           class="text-decoration-none fw-bold ms-auto text-end"
                           style="color: var(--dl-york);">
                            ← Kembali ke detail kuis
                        </a>

                        @if ($room->status === 'waiting')
                            <div id="hostWaitingConfig"
                                data-lobby-url="{{ route('rooms.lobby', $room->code) }}"
                                data-room-code="{{ $room->code }}"
                                data-current-participant-id="{{ $currentParticipantId ?? '' }}"
                                data-palettes='@json($palettes)'>
                            </div>

                            <script>
                                (() => {
                                    const cfg = document.getElementById('hostWaitingConfig')?.dataset;
                                    const grid = document.getElementById('waitingParticipantGrid');
                                    const emptyText = document.getElementById('emptyWaitingText');
                                    const countBadge = document.getElementById('participantCountBadge');
                                    const statusText = document.getElementById('roomStatusText');
                                    if (!cfg || !grid) return;

                                    let palettes = [];
                                    try {
                                        palettes = JSON.parse(cfg.palettes || '[]');
                                    } catch (err) {
                                        palettes = [];
                                    }
                                    if (!Array.isArray(palettes) || palettes.length === 0) {
                                        palettes = [{ bg: '#DD6638', fg: '#ffffff', rot: '-1.1deg' }];
                                    }

                                    const roomSeed = (() => {
                                        const str = String(cfg.roomCode || '');
                                        let crc = 0xFFFFFFFF;
                                        for (let i = 0; i < str.length; i++) {
                                            crc ^= str.charCodeAt(i);
                                            for (let j = 0; j < 8; j++) {
                                                const mask = -(crc & 1);
                                                crc = (crc >>> 1) ^ (0xEDB88320 & mask);
                                            }
                                        }
                                        return (crc ^ 0xFFFFFFFF) >>> 0;
                                    })();

                                    const buildThemeMap = (list) => {
                                        const sorted = [...list].sort(
                                            (a, b) => Number(a.id || 0) - Number(b.id || 0)
                                        );
                                        const map = new Map();
                                        sorted.forEach((p, idx) => {
                                            const pid = Number(p.id || 0);
                                            if (pid > 0) {
                                                map.set(pid, palettes[(roomSeed + idx) % palettes.length]);
                                            }
                                        });
                                        return map;
                                    };

                                    const renderChip = (p, selfId, themeMap) => {
                                        const chip = document.createElement('div');
                                        const pid = Number(p.id || 0);
                                        const isSelf = selfId > 0 && pid === selfId;
                                        const theme = themeMap.get(pid) || palettes[0];

                                        chip.className = `qik-player-chip${isSelf ? ' is-self' : ''}`;
                                        chip.dataset.participantId = String(p.id);
                                        chip.style.setProperty('--chip-bg', theme.bg);
                                        chip.style.setProperty('--chip-fg', theme.fg);
                                        chip.style.setProperty('--chip-rot', theme.rot);

                                        const nameSpan = document.createElement('span');
                                        nameSpan.className = 'text-truncate';
                                        nameSpan.textContent = p.nickname ?? 'Peserta';
                                        chip.appendChild(nameSpan);

                                        if (isSelf) {
                                            const badge = document.createElement('span');
                                            badge.className = 'qik-self-badge';
                                            badge.textContent = 'Kamu';
                                            chip.appendChild(badge);
                                        }

                                        return chip;
                                    };

                                    const pollWaitingParticipants = setInterval(async () => {
                                        try {
                                            const res = await fetch(cfg.lobbyUrl, {
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'X-Requested-With': 'XMLHttpRequest',
                                                },
                                            });
                                            if (!res.ok) return;

                                            const payload = await res.json();
                                            const roomData = payload?.data?.room ?? payload?.room;
                                            const list = payload?.data?.participants ?? payload?.participants;

                                            if (roomData?.status && statusText) {
                                                statusText.textContent = String(roomData.status).toUpperCase();
                                            }

                                            if (roomData?.status && roomData.status !== 'waiting') {
                                                clearInterval(pollWaitingParticipants);
                                                window.location.reload();
                                                return;
                                            }

                                            if (!Array.isArray(list)) return;

                                            if (countBadge) {
                                                countBadge.textContent = `${list.length} Peserta`;
                                            }

                                            if (emptyText) {
                                                emptyText.classList.toggle('d-none', list.length > 0);
                                            }

                                            const selfId = Number(cfg.currentParticipantId || 0);
                                            const themeMap = buildThemeMap(list);

                                            const existingIds = new Set(
                                                Array.from(grid.querySelectorAll('[data-participant-id]'))
                                                    .map((el) => String(el.dataset.participantId))
                                            );

                                            list.forEach((p) => {
                                                const pid = String(p.id);
                                                if (!existingIds.has(pid)) {
                                                    grid.appendChild(renderChip(p, selfId, themeMap));
                                                    existingIds.add(pid);
                                                }
                                            });

                                            const activeIds = new Set(list.map((p) => String(p.id)));
                                            grid.querySelectorAll('[data-participant-id]').forEach((el) => {
                                                if (!activeIds.has(String(el.dataset.participantId))) {
                                                    el.remove();
                                                }
                                            });
                                        } catch (err) {
                                            // Abaikan error jaringan sementara agar polling terus berjalan
                                        }
                                    }, 2000);
                                })();
                            </script>
                        @elseif ($room->status === 'active')
                            <div id="hostLiveConfig"
                                data-lobby-url="{{ route('rooms.lobby', $room->code) }}"
                                data-leaderboard-url="{{ route('rooms.leaderboard', $room->code) }}">
                            </div>

                            <script>
                                (() => {
                                    const cfg = document.getElementById('hostLiveConfig')?.dataset;
                                    const grid = document.getElementById('liveParticipantGrid');
                                    const countBadge = document.getElementById('participantCountBadge');
                                    const statusText = document.getElementById('roomStatusText');
                                    if (!cfg || !grid) return;

                                    const pollHostBoard = setInterval(async () => {
                                        try {
                                            const res = await fetch(cfg.lobbyUrl, {
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'X-Requested-With': 'XMLHttpRequest',
                                                },
                                            });
                                            if (!res.ok) return;

                                            const payload = await res.json();
                                            const roomData = payload?.data?.room ?? payload?.room;
                                            const list = payload?.data?.participants ?? payload?.participants;

                                            if (roomData?.status && statusText) {
                                                statusText.textContent = String(roomData.status).toUpperCase();
                                            }

                                            if (roomData?.status === 'finished') {
                                                clearInterval(pollHostBoard);
                                                window.location.href = cfg.leaderboardUrl;
                                                return;
                                            }

                                            if (!Array.isArray(list)) return;

                                            if (countBadge) {
                                                countBadge.textContent = `${list.length} Peserta`;
                                            }

                                            const sorted = [...list].sort(
                                                (a, b) => Number(b.total_score ?? 0) - Number(a.total_score ?? 0)
                                            );

                                            sorted.forEach((p, idx) => {
                                                const chip = grid.querySelector(`[data-participant-id="${p.id}"]`);
                                                if (!chip) return;

                                                const rankEl = chip.querySelector('.qik-rank-label');
                                                const scoreEl = chip.querySelector('.qik-score-value');
                                                if (rankEl) rankEl.textContent = `#${idx + 1}`;
                                                if (scoreEl) scoreEl.textContent = Number(p.total_score ?? 0);

                                                grid.appendChild(chip);
                                            });
                                        } catch (err) {
                                            // Abaikan error jaringan sementara agar polling terus jalan
                                        }
                                    }, 2000);
                                })();
                            </script>
                        @elseif ($room->status === 'finished')
                            <div id="hostFinishedConfig" data-target-url="{{ route('rooms.leaderboard', $room->code) }}"></div>
                            <script>
                                const targetFinishedUrl = document.getElementById('hostFinishedConfig')?.dataset?.targetUrl;
                                if (targetFinishedUrl) {
                                    window.location.href = targetFinishedUrl;
                                }
                            </script>
                        @endif
                    @else
                        @if ($room->status === 'waiting')
                            <div class="d-flex align-items-center small fw-semibold" style="color: var(--dl-ivory);">
                                <span class="qik-pulse-dot" aria-hidden="true"></span>
                                <span>Menunggu host memulai permainan...</span>
                            </div>

                            <div id="lobbyConfig"
                                data-lobby-url="{{ route('rooms.lobby', $room->code) }}"
                                data-room-code="{{ $room->code }}"
                                data-play-url="{{ route('rooms.questions', $room->code) }}"
                                data-leaderboard-url="{{ route('rooms.leaderboard', $room->code) }}"
                                data-current-participant-id="{{ $currentParticipantId ?? '' }}"
                                data-display-name="{{ $displayName }}"
                                data-palettes='@json($palettes)'>
                            </div>

                            <script>
                                (() => {
                                    const lobbyConfig = document.getElementById('lobbyConfig')?.dataset;
                                    if (!lobbyConfig) return;

                                    const lobbyUrl = lobbyConfig.lobbyUrl;
                                    const playUrl = lobbyConfig.playUrl;
                                    const leaderboardUrl = lobbyConfig.leaderboardUrl;
                                    const storageKey = `qik_room_${lobbyConfig.roomCode || ''}`;

                                    let tabIdentity = {
                                        participantId: Number(lobbyConfig.currentParticipantId || 0) || null,
                                        nickname: lobbyConfig.displayName || 'PESERTA',
                                    };

                                    try {
                                        const rawSaved = sessionStorage.getItem(storageKey);
                                        if (rawSaved) {
                                            const parsed = JSON.parse(rawSaved);
                                            if (parsed && parsed.nickname) {
                                                tabIdentity = {
                                                    participantId: Number(parsed.participantId || 0) || null,
                                                    nickname: String(parsed.nickname),
                                                };
                                            }
                                        } else if (tabIdentity.nickname && tabIdentity.nickname !== 'PESERTA') {
                                            sessionStorage.setItem(storageKey, JSON.stringify(tabIdentity));
                                        }
                                    } catch (e) {}

                                    const selfId = Number(tabIdentity.participantId || 0);
                                    const greetNameEl = document.querySelector('.qik-greet-name');
                                    if (greetNameEl && tabIdentity.nickname && tabIdentity.nickname !== 'PESERTA') {
                                        greetNameEl.textContent = tabIdentity.nickname;
                                    }

                                    const grid = document.getElementById('waitingParticipantGrid');
                                    const emptyText = document.getElementById('emptyWaitingText');
                                    const countBadge = document.getElementById('participantCountBadge');
                                    const statusText = document.getElementById('roomStatusText');

                                    let palettes = [];
                                    try {
                                        palettes = JSON.parse(lobbyConfig.palettes || '[]');
                                    } catch (err) {
                                        palettes = [];
                                    }
                                    if (!Array.isArray(palettes) || palettes.length === 0) {
                                        palettes = [{ bg: '#DD6638', fg: '#ffffff', rot: '-1.1deg' }];
                                    }

                                    const roomSeed = (() => {
                                        const str = String(lobbyConfig.roomCode || '');
                                        let crc = 0xFFFFFFFF;
                                        for (let i = 0; i < str.length; i++) {
                                            crc ^= str.charCodeAt(i);
                                            for (let j = 0; j < 8; j++) {
                                                const mask = -(crc & 1);
                                                crc = (crc >>> 1) ^ (0xEDB88320 & mask);
                                            }
                                        }
                                        return (crc ^ 0xFFFFFFFF) >>> 0;
                                    })();

                                    const buildThemeMap = (list) => {
                                        const sorted = [...list].sort(
                                            (a, b) => Number(a.id || 0) - Number(b.id || 0)
                                        );
                                        const map = new Map();
                                        sorted.forEach((p, idx) => {
                                            const pid = Number(p.id || 0);
                                            if (pid > 0) {
                                                map.set(pid, palettes[(roomSeed + idx) % palettes.length]);
                                            }
                                        });
                                        return map;
                                    };

                                    const syncSelfMarker = () => {
                                        if (!grid || selfId <= 0) return;
                                        grid.querySelectorAll('[data-participant-id]').forEach((el) => {
                                            const isThisTab = Number(el.dataset.participantId) === selfId;
                                            el.classList.toggle('is-self', isThisTab);
                                            let badge = el.querySelector('.qik-self-badge');
                                            if (isThisTab && !badge) {
                                                badge = document.createElement('span');
                                                badge.className = 'qik-self-badge';
                                                badge.textContent = 'Kamu';
                                                el.appendChild(badge);
                                            } else if (!isThisTab && badge) {
                                                badge.remove();
                                            }
                                        });
                                    };

                                    syncSelfMarker();

                                    const renderChip = (p, themeMap) => {
                                        const chip = document.createElement('div');
                                        const pid = Number(p.id || 0);
                                        const isSelf = selfId > 0 && pid === selfId;
                                        const theme = themeMap.get(pid) || palettes[0];

                                        chip.className = `qik-player-chip${isSelf ? ' is-self' : ''}`;
                                        chip.dataset.participantId = String(p.id);
                                        chip.style.setProperty('--chip-bg', theme.bg);
                                        chip.style.setProperty('--chip-fg', theme.fg);
                                        chip.style.setProperty('--chip-rot', theme.rot);

                                        const nameSpan = document.createElement('span');
                                        nameSpan.className = 'text-truncate';
                                        nameSpan.textContent = p.nickname ?? 'Peserta';
                                        chip.appendChild(nameSpan);

                                        if (isSelf) {
                                            const badge = document.createElement('span');
                                            badge.className = 'qik-self-badge';
                                            badge.textContent = 'Kamu';
                                            chip.appendChild(badge);
                                        }

                                        return chip;
                                    };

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
                                            const roomData = payload?.data?.room ?? payload?.room;
                                            const currentStatus = roomData?.status;
                                            const list = payload?.data?.participants ?? payload?.participants;

                                            if (currentStatus && statusText) {
                                                statusText.textContent = String(currentStatus).toUpperCase();
                                            }

                                            if (currentStatus === 'active') {
                                                clearInterval(pollStatus);
                                                window.location.href = playUrl;
                                                return;
                                            }

                                            if (currentStatus === 'finished') {
                                                clearInterval(pollStatus);
                                                window.location.href = leaderboardUrl;
                                                return;
                                            }

                                            if (Array.isArray(list) && grid) {
                                                if (countBadge) {
                                                    countBadge.textContent = `${list.length} Peserta`;
                                                }

                                                if (emptyText) {
                                                    emptyText.classList.toggle('d-none', list.length > 0);
                                                }

                                                const themeMap = buildThemeMap(list);
                                                const existingIds = new Set(
                                                    Array.from(grid.querySelectorAll('[data-participant-id]'))
                                                        .map((el) => String(el.dataset.participantId))
                                                );

                                                list.forEach((p) => {
                                                    const pid = String(p.id);
                                                    if (!existingIds.has(pid)) {
                                                        grid.appendChild(renderChip(p, themeMap));
                                                        existingIds.add(pid);
                                                    }
                                                });

                                                const activeIds = new Set(list.map((p) => String(p.id)));
                                                grid.querySelectorAll('[data-participant-id]').forEach((el) => {
                                                    if (!activeIds.has(String(el.dataset.participantId))) {
                                                        el.remove();
                                                    }
                                                });

                                                syncSelfMarker();
                                            }
                                        } catch (err) {
                                            // Abaikan error jaringan sementara agar polling terus berjalan
                                        }
                                    }, 2500);
                                })();
                            </script>
                        @elseif ($room->status === 'active')
                            <div class="small fw-semibold" style="color: var(--dl-york);">
                                Permainan sedang berlangsung! Mengarahkan ke halaman kuis...
                            </div>
                            <div id="redirectConfig" data-target-url="{{ route('rooms.questions', $room->code) }}"></div>
                            <script>
                                window.location.href = document.getElementById('redirectConfig').dataset.targetUrl;
                            </script>
                        @else
                            <div class="small fw-semibold" style="color: var(--dl-york);">
                                Permainan telah selesai. Mengarahkan ke leaderboard...
                            </div>
                            <div id="redirectConfig" data-target-url="{{ route('rooms.leaderboard', $room->code) }}"></div>
                            <script>
                                window.location.href = document.getElementById('redirectConfig').dataset.targetUrl;
                            </script>
                        @endif

                        <form method="POST" action="{{ route('rooms.leave', $room->code) }}" class="m-0 ms-auto" onsubmit="return confirm('Yakin ingin keluar dari room?')">
                            @csrf
                            <button type="submit" class="btn" style="--btn-bg: var(--dl-infernus); --btn-fg: #fff;">
                                Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script>
        (() => {
            const alertEl = document.getElementById('lobbySuccessAlert');
            if (alertEl) {
                const dismissDelayMs = 3500;
                window.setTimeout(() => {
                    alertEl.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    alertEl.style.opacity = '0';
                    alertEl.style.transform = 'translateY(-6px)';
                    window.setTimeout(() => {
                        alertEl.remove();
                    }, 400);
                }, dismissDelayMs);
            }

            const copyBtn = document.getElementById('copyCodeBtn');
            const codeEl = document.getElementById('roomCodeText');
            if (!copyBtn || !codeEl) return;

            copyBtn.addEventListener('click', async () => {
                const code = codeEl.textContent.trim();
                try {
                    await navigator.clipboard.writeText(code);
                    const prev = copyBtn.textContent;
                    copyBtn.textContent = 'TERSALIN!';
                    setTimeout(() => {
                        copyBtn.textContent = prev;
                    }, 1500);
                } catch (err) {
                    // Fallback jika clipboard API diblokir konteks non-HTTPS
                }
            });
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>