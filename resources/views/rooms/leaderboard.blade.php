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
        $leaderboardCollection = collect($leaderboard ?? []);
        $podiumOrder = [2, 1, 3];
        $podiumByRank = $leaderboardCollection->keyBy('rank');
        $podiumThemes = [
            1 => ['bg' => '#2193AE', 'fg' => '#ffffff', 'rot' => '-0.7deg'],
            2 => ['bg' => '#EC963F', 'fg' => '#ffffff', 'rot' => '-1.3deg'],
            3 => ['bg' => '#74B01C', 'fg' => '#ffffff', 'rot' => '1.2deg'],
        ];
        $statusText = strtoupper((string) $room->status);
        $totalQ = (int) ($totalQuestions ?? 0);
        $meRow = $currentParticipantId
            ? $leaderboardCollection->firstWhere('participant_id', (int) $currentParticipantId)
            : null;
    @endphp

    <div class="qik-lb-header-wrap">
        <header class="qik-lb-header">
            <div class="qik-welcome-tag">WELCOME TO</div>
            <div class="qik-quizin-tag">Quizin Kompe</div>
        </header>
    </div>

    <main class="qik-lb-stage"
          data-room-code="{{ $room->code }}"
          data-initial-status="{{ $room->status }}"
          data-total-questions="{{ $totalQ }}"
          data-server-pid="{{ $currentParticipantId ?? '' }}"
          data-leaderboard-url="{{ route('rooms.leaderboard', $room->code) }}">
        <div class="qik-lb-board">
            <div class="qik-lb-title-wrap">
                <h1 class="qik-lb-title">LEADERBOARD</h1>
                <div class="qik-lb-subtitle">
                    <span class="qik-lb-pill">KUIS: <strong>{{ $room->quiz?->title ?? 'Kuis' }}</strong></span>
                    <span class="qik-lb-pill">KODE ROOM: <strong>{{ $room->code }}</strong></span>
                    <span id="roomStatusPill" class="qik-lb-pill">
                        STATUS: <strong id="roomStatusText">{{ $statusText }}</strong>
                    </span>
                </div>
            </div>

            <div class="qik-lb-grid">
                {{-- Kolom Kiri: Semua Peringkat --}}
                <aside class="qik-side-panel">
                    <div>
                        <h2 class="qik-side-heading">Semua Peringkat</h2>

                        <ul id="allRankList" class="qik-rank-list">
                            @forelse ($leaderboardCollection as $row)
                                @php
                                    $rowPid = (int) ($row['participant_id'] ?? 0);
                                    $isMe = $currentParticipantId && (int) $currentParticipantId === $rowPid;
                                @endphp
                                <li class="qik-rank-item {{ $isMe ? 'is-self' : '' }}" data-pid="{{ $rowPid }}">
                                    <div>
                                        <span class="qik-podium-rank">#{{ $row['rank'] }}</span>
                                        <span>{{ $row['nickname'] }}</span>
                                        <span class="qik-you-tag {{ $isMe ? '' : 'd-none' }}">KAMU</span>
                                    </div>
                                    <span>{{ $row['total_score'] }} pts</span>
                                </li>
                            @empty
                                <li class="qik-rank-item">Belum ada peserta di room ini.</li>
                            @endforelse
                        </ul>
                    </div>
                </aside>

                {{-- Kolom Tengah: Podium 3 Besar --}}
                <section aria-label="Podium 3 Besar">
                    @if ($leaderboardCollection->isEmpty())
                        <div id="podiumStage" class="qik-podium-stage">
                            <div class="qik-empty-podium">Belum ada peringkat untuk ditampilkan.</div>
                        </div>
                    @else
                        <div id="podiumStage" class="qik-podium-stage">
                            @foreach ($podiumOrder as $rankNum)
                                @php
                                    $entry = $podiumByRank->get($rankNum);
                                    $theme = $podiumThemes[$rankNum];
                                    $entryPid = (int) ($entry['participant_id'] ?? 0);
                                    $isMePodium = $entry && $currentParticipantId && (int) $currentParticipantId === $entryPid;
                                    $qDenom = (int) ($entry['total_questions'] ?? $totalQ);
                                @endphp
                                <div class="qik-podium-slot qik-podium-{{ $rankNum }}"
                                     style="--podium-bg: {{ $theme['bg'] }}; --podium-fg: {{ $theme['fg'] }}; --podium-rot: {{ $theme['rot'] }};">
                                    <div class="qik-podium-label">
                                        <span class="qik-podium-rank">#{{ $rankNum }}</span>
                                        <span>{{ $entry['nickname'] ?? '—' }}</span>
                                        <span class="qik-you-tag {{ $isMePodium ? '' : 'd-none' }}">KAMU</span>
                                    </div>
                                    <div class="qik-podium-bar">
                                        <span class="qik-podium-score">{{ isset($entry['total_score']) ? $entry['total_score'] . ' pts' : '0 pts' }}</span>
                                        <span class="qik-podium-sub">
                                            {{ $entry['correct_answers'] ?? 0 }}/{{ $qDenom }} benar
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Kolom Kanan: Ringkasan --}}
                <aside class="qik-side-panel">
                    <div>
                        <h2 class="qik-side-heading">Ringkasan</h2>

                        <div class="qik-stat-box">
                            <div class="text-muted small">Total Peserta</div>
                            <div id="summaryParticipantCount" class="fw-bold">
                                {{ $leaderboardCollection->count() }} orang
                            </div>
                        </div>

                        <div class="qik-stat-box">
                            <div id="summaryYouLabel" class="text-muted small">
                                Posisi Kamu{{ $meRow ? ' (' . $meRow['nickname'] . ')' : '' }}
                            </div>
                            @if ($meRow)
                                @php
                                    $meDenom = (int) ($meRow['total_questions'] ?? $totalQ);
                                @endphp
                                <div id="summaryYouRankScore" class="fw-bold">
                                    Peringkat #{{ $meRow['rank'] }} — {{ $meRow['total_score'] }} pts
                                </div>
                                <div id="summaryYouAcc" class="small text-muted">
                                    Akurasi: {{ $meRow['correct_answers'] }}/{{ $meDenom }} jawaban benar
                                </div>
                            @else
                                <div id="summaryYouRankScore" class="fw-bold">
                                    Belum terdaftar sebagai peserta
                                </div>
                                <div id="summaryYouAcc" class="small text-muted">
                                    Masuk lewat kode room untuk melihat posisi kamu.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-2 qik-lb-action-wrap">
                        <a id="backHomeBtn" href="{{ url('/') }}" class="qik-exit-btn">Kembali ke Beranda</a>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <script>
        (() => {
            const stageEl = document.querySelector('.qik-lb-stage[data-room-code]');
            const roomCode = stageEl?.dataset?.roomCode || '';
            const serverPid = Number(stageEl?.dataset?.serverPid || 0);
            const fallbackTotalQ = Number(stageEl?.dataset?.totalQuestions || 0);
            const leaderboardBaseUrl = stageEl?.dataset?.leaderboardUrl || window.location.pathname;
            const storageKey = `qik_room_${roomCode}`;

            const podiumThemes = {
                1: { bg: '#2193AE', fg: '#ffffff', rot: '-0.7deg' },
                2: { bg: '#EC963F', fg: '#ffffff', rot: '-1.3deg' },
                3: { bg: '#74B01C', fg: '#ffffff', rot: '1.2deg' },
            };

            let savedSession = null;
            try {
                savedSession = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
            } catch (e) {
                savedSession = null;
            }

            const tabPid = savedSession && savedSession.participantId ? Number(savedSession.participantId) : 0;
            const activePid = tabPid > 0 ? tabPid : serverPid;

            const statusTextEl = document.getElementById('roomStatusText');
            const allRankListEl = document.getElementById('allRankList');
            const podiumStageEl = document.getElementById('podiumStage');
            const totalCountEl = document.getElementById('summaryParticipantCount');
            const youLabelEl = document.getElementById('summaryYouLabel');
            const youRankScoreEl = document.getElementById('summaryYouRankScore');
            const youAccEl = document.getElementById('summaryYouAcc');
            const backHomeBtn = document.getElementById('backHomeBtn');

            if (backHomeBtn) {
                backHomeBtn.addEventListener('click', () => {
                    try {
                        sessionStorage.removeItem(storageKey);
                    } catch (e) {}
                });
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function syncRankPanelHeight() {
                const rankPanelEl = allRankListEl?.closest('.qik-side-panel');
                const summaryPanelEl = totalCountEl?.closest('.qik-side-panel');
                if (!rankPanelEl || !summaryPanelEl) return;

                if (window.innerWidth < 992) {
                    rankPanelEl.style.height = '';
                    if (allRankListEl) {
                        allRankListEl.style.maxHeight = '';
                    }
                    return;
                }

                rankPanelEl.style.height = 'auto';
                summaryPanelEl.style.height = 'auto';

                const targetH = summaryPanelEl.offsetHeight;
                rankPanelEl.style.height = `${targetH}px`;

                const headingH = rankPanelEl.querySelector('.qik-side-heading')?.offsetHeight || 36;
                if (allRankListEl) {
                    allRankListEl.style.maxHeight = `${Math.max(120, targetH - headingH - 60)}px`;
                }
            }

            function renderAll(payload) {
                const roomData = payload?.room || {};
                const rows = Array.isArray(payload?.leaderboard) ? payload.leaderboard : [];
                const totalQ = Number(payload?.total_questions ?? fallbackTotalQ);
                const statusLower = String(roomData.status || 'active').toLowerCase();

                if (statusTextEl) {
                    statusTextEl.textContent = statusLower.toUpperCase();
                }

                const meEntry = activePid > 0
                    ? rows.find((p) => Number(p.participant_id) === activePid) || null
                    : null;

                if (allRankListEl) {
                    if (rows.length === 0) {
                        allRankListEl.innerHTML = '<li class="qik-rank-item">Belum ada peserta di room ini.</li>';
                    } else {
                        allRankListEl.innerHTML = rows.map((row) => {
                            const rowPid = Number(row.participant_id);
                            const isMe = meEntry && Number(meEntry.participant_id) === rowPid;
                            return `
                                <li class="qik-rank-item ${isMe ? 'is-self' : ''}" data-pid="${rowPid}">
                                    <div>
                                        <span class="qik-podium-rank">#${escapeHtml(row.rank)}</span>
                                        <span>${escapeHtml(row.nickname)}</span>
                                        <span class="qik-you-tag ${isMe ? '' : 'd-none'}">KAMU</span>
                                    </div>
                                    <span>${escapeHtml(row.total_score)} pts</span>
                                </li>
                            `;
                        }).join('');
                    }
                }

                if (podiumStageEl) {
                    if (rows.length === 0) {
                        podiumStageEl.innerHTML = '<div class="qik-empty-podium">Belum ada peringkat untuk ditampilkan.</div>';
                    } else {
                        const podiumOrder = [2, 1, 3];
                        const byRank = new Map(rows.map((p) => [Number(p.rank), p]));

                        podiumStageEl.innerHTML = podiumOrder.map((rankNum) => {
                            const entry = byRank.get(rankNum) || null;
                            const theme = podiumThemes[rankNum];
                            const isMePod = entry && meEntry && Number(meEntry.participant_id) === Number(entry.participant_id);
                            const correctVal = entry ? Number(entry.correct_answers ?? 0) : 0;
                            const totalVal = entry ? Number(entry.total_questions ?? totalQ) : totalQ;

                            return `
                                <div class="qik-podium-slot qik-podium-${rankNum}"
                                     style="--podium-bg: ${theme.bg}; --podium-fg: ${theme.fg}; --podium-rot: ${theme.rot};">
                                    <div class="qik-podium-label">
                                        <span class="qik-podium-rank">#${rankNum}</span>
                                        <span>${entry ? escapeHtml(entry.nickname) : '—'}</span>
                                        <span class="qik-you-tag ${isMePod ? '' : 'd-none'}">KAMU</span>
                                    </div>
                                    <div class="qik-podium-bar">
                                        <span class="qik-podium-score">${entry ? `${escapeHtml(entry.total_score)} pts` : '0 pts'}</span>
                                        <span class="qik-podium-sub">${correctVal}/${totalVal} benar</span>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    }
                }

                if (totalCountEl) {
                    totalCountEl.textContent = `${rows.length} orang`;
                }

                if (meEntry) {
                    if (youLabelEl) {
                        youLabelEl.textContent = `Posisi Kamu (${meEntry.nickname})`;
                    }
                    if (youRankScoreEl) {
                        youRankScoreEl.textContent = `Peringkat #${meEntry.rank} — ${meEntry.total_score} pts`;
                    }
                    if (youAccEl) {
                        const qTotal = Number(meEntry.total_questions ?? totalQ);
                        youAccEl.textContent = `Akurasi: ${Number(meEntry.correct_answers ?? 0)}/${qTotal} jawaban benar`;
                    }
                } else {
                    const fallbackNick = savedSession?.nickname ? ` (${savedSession.nickname})` : '';
                    if (youLabelEl) {
                        youLabelEl.textContent = `Posisi Kamu${fallbackNick}`;
                    }
                    if (youRankScoreEl) {
                        youRankScoreEl.textContent = 'Belum terdaftar sebagai peserta';
                    }
                    if (youAccEl) {
                        youAccEl.textContent = 'Masuk lewat kode room untuk melihat posisi kamu.';
                    }
                }

                syncRankPanelHeight();
                return statusLower;
            }

            let pollTimer = null;
            let isFetching = false;

            async function pollLeaderboard() {
                if (isFetching || document.hidden) return;
                isFetching = true;

                try {
                    const url = new URL(leaderboardBaseUrl, window.location.origin);
                    if (activePid > 0) {
                        url.searchParams.set('pid', String(activePid));
                    }

                    const res = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!res.ok) return;
                    const json = await res.json();
                    const statusLower = renderAll(json?.data || {});

                    if (statusLower === 'finished' && pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                } catch (e) {
                } finally {
                    isFetching = false;
                }
            }

            if (tabPid > 0 && serverPid !== tabPid) {
                const currentUrl = new URL(window.location.href);
                if (currentUrl.searchParams.get('pid') !== String(tabPid)) {
                    currentUrl.searchParams.set('pid', String(tabPid));
                    window.history.replaceState({}, '', currentUrl.toString());
                }
            }

            syncRankPanelHeight();
            window.addEventListener('resize', syncRankPanelHeight);

            pollLeaderboard();
            pollTimer = setInterval(pollLeaderboard, 2500);
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>