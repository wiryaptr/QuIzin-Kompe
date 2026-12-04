<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - Room {{ $room->code }} | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/leaderboard.css') }}?v={{ filemtime(public_path('css/leaderboard.css')) }}">
    <link rel="preload" href="{{ asset('assets/fonts/VALVEOracle/VALVEOracle-Medium.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/Jost/Jost-400-Book.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" as="image" href="{{ asset('assets/img/navbar-bg.png') }}">
</head>

<body>
    @php
        $leaderboardCollection = collect($leaderboard ?? []);
        $podiumOrder = [2, 1, 3];
        $podiumByRank = $leaderboardCollection->keyBy('rank');
        $statusLower = strtolower((string) ($room->status ?? 'active'));
        $statusText = strtoupper($statusLower);
        $totalQ = (int) ($totalQuestions ?? 0);
        $meRow = $currentParticipantId
            ? $leaderboardCollection->firstWhere('participant_id', (int) $currentParticipantId)
            : null;

        $analyticsCollection = collect($questionAnalytics ?? []);
        $historyCollection = collect($participantHistory ?? []);
        $showHostAnalytics = (bool) ($isHost ?? false);
        $showParticipantHistory = ! $showHostAnalytics && ($currentParticipantId || $historyCollection->isNotEmpty());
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
        <div class="qik-side-ornament qik-side-ornament--left" aria-hidden="true">
            <span class="qik-scrap-card"></span>
            <span class="qik-scrap-star">★</span>
        </div>
        <div class="qik-side-ornament qik-side-ornament--right" aria-hidden="true">
            <span class="qik-scrap-card"></span>
            <span class="qik-scrap-star">✦</span>
        </div>

        {{-- Kotak Cokelat 1: Leaderboard --}}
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
                {{-- Kolom Kiri (Desktop) / Urutan 2 (Mobile): Semua Peringkat --}}
                <aside class="qik-side-panel qik-col-ranks">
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

                {{-- Kolom Tengah (Desktop) / Urutan 1 (Mobile): Podium 3 Besar --}}
                <section class="qik-col-podium" aria-label="Podium 3 Besar">
                    @if ($leaderboardCollection->isEmpty())
                        <div id="podiumStage" class="qik-podium-stage">
                            <div class="qik-empty-podium">Belum ada peringkat untuk ditampilkan.</div>
                        </div>
                    @else
                        <div id="podiumStage" class="qik-podium-stage">
                            @foreach ($podiumOrder as $rankNum)
                                @php
                                    $entry = $podiumByRank->get($rankNum);
                                    $entryPid = (int) ($entry['participant_id'] ?? 0);
                                    $isMePodium = $entry && $currentParticipantId && (int) $currentParticipantId === $entryPid;
                                    $qDenom = (int) ($entry['total_questions'] ?? $totalQ);
                                    $podBg = $entry['color_bg'] ?? '';
                                    $podFg = $entry['color_fg'] ?? '';
                                    $podRot = $entry['color_rot'] ?? '';
                                @endphp
                                <div class="qik-podium-slot qik-podium-{{ $rankNum }}"
                                     data-podium-bg="{{ $podBg }}"
                                     data-podium-fg="{{ $podFg }}"
                                     data-podium-rot="{{ $podRot }}">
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

                {{-- Kolom Kanan (Desktop) / Urutan 3 (Mobile): Ringkasan --}}
                <aside class="qik-side-panel qik-col-summary">
                    <div>
                        <h2 class="qik-side-heading">Ringkasan</h2>

                        <div class="qik-stat-box">
                            <div class="text-muted small">Total Peserta</div>
                            <div id="summaryParticipantCount" class="fw-bold">
                                {{ $leaderboardCollection->count() }} orang
                            </div>
                        </div>

                        <div class="qik-stat-box">
                            @if ($meRow)
                                @php
                                    $meDenom = (int) ($meRow['total_questions'] ?? $totalQ);
                                @endphp
                                <div id="summaryYouLabel" class="text-muted small">
                                    Posisi Kamu ({{ $meRow['nickname'] }})
                                </div>
                                <div id="summaryYouRankScore" class="fw-bold">
                                    Peringkat #{{ $meRow['rank'] }} — {{ $meRow['total_score'] }} pts
                                </div>
                                <div id="summaryYouAcc" class="small text-muted">
                                    Akurasi: {{ $meRow['correct_answers'] }}/{{ $meDenom }} jawaban benar
                                </div>
                            @else
                                <div id="summaryYouLabel" class="text-muted small">
                                    Status Sesi
                                </div>
                                <div id="summaryYouRankScore" class="fw-bold">
                                    @if ($leaderboardCollection->isEmpty())
                                        Menunggu Peserta
                                    @elseif ($statusLower === 'finished')
                                        Sesi Telah Selesai
                                    @else
                                        Sesi Sedang Berjalan
                                    @endif
                                </div>
                                <div id="summaryYouAcc" class="small text-muted">
                                    @if ($leaderboardCollection->isEmpty())
                                        Belum ada peserta yang masuk room.
                                    @elseif ($statusLower === 'finished')
                                        Hasil akhir klasemen telah tercatat.
                                    @else
                                        Peringkat &amp; skor diperbarui otomatis.
                                    @endif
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

        {{-- Kotak Cokelat 2 (Host): Analisis Soal --}}
        @if ($showHostAnalytics)
            <section id="hostAnalyticsSection" class="qik-lb-board qik-review-board" aria-label="Analisis Soal">
                <div class="qik-review-header">
                    <h2 class="qik-review-heading">Analisis Soal</h2>
                    <span class="qik-review-badge">{{ $analyticsCollection->count() }} Soal</span>
                </div>

                <div id="hostAnalyticsList" class="qik-review-list">
                    @forelse ($analyticsCollection as $qItem)
                        <article class="qik-review-card">
                            <div class="qik-review-card-top">
                                <div class="qik-review-q-title">
                                    <span class="qik-q-num">Soal #{{ $qItem['number'] }}</span>
                                    <span>{{ $qItem['question_text'] }}</span>
                                </div>
                            </div>

                            <div class="qik-review-summary-line">
                                <div class="qik-tally-group">
                                    <span class="qik-tally-ok">Benar: {{ $qItem['correct_count'] }}</span>
                                    <span class="qik-tally-bad">Salah: {{ $qItem['wrong_count'] }}</span>
                                </div>
                                <span class="qik-tally-rate">{{ $qItem['accuracy_pct'] }}% Tepat</span>
                            </div>

                            <div class="qik-option-list">
                                @foreach (($qItem['options'] ?? []) as $opt)
                                    @php
                                        $isKeyOpt = !empty($opt['is_correct']);
                                        $pickedCount = (int) ($opt['picked_count'] ?? 0);
                                        $pickedPct = (int) ($opt['picked_pct'] ?? 0);
                                    @endphp
                                    <div class="qik-option-item {{ $isKeyOpt ? 'is-key-option' : '' }}">
                                        <div class="qik-option-main">
                                            <span><strong>{{ $opt['letter'] }}.</strong> {{ $opt['text'] }}</span>
                                            @if ($isKeyOpt)
                                                <span class="qik-key-tag">KUNCI</span>
                                            @endif
                                        </div>
                                        <span class="qik-option-count">{{ $pickedCount }} ({{ $pickedPct }}%)</span>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @empty
                        <div class="qik-review-empty">Belum ada data analisis soal untuk ditampilkan.</div>
                    @endforelse
                </div>
            </section>
        @endif

        {{-- Kotak Cokelat 2 (Peserta): Riwayat Pengerjaan --}}
        @if ($showParticipantHistory)
            <section id="participantHistorySection" class="qik-lb-board qik-review-board" aria-label="Riwayat Pengerjaan">
                <div class="qik-review-header">
                    <h2 class="qik-review-heading">Riwayat Pengerjaan</h2>
                    <span class="qik-review-badge">{{ $historyCollection->count() }} Soal</span>
                </div>

                <div id="participantHistoryList" class="qik-review-list">
                    @forelse ($historyCollection as $hItem)
                        @php $isRight = (bool) ($hItem['is_correct'] ?? false); @endphp
                        <article class="qik-review-card {{ $isRight ? 'is-right-card' : 'is-wrong-card' }}">
                            <div class="qik-review-card-top">
                                <div class="qik-review-q-title">
                                    <span class="qik-q-num">Soal #{{ $hItem['number'] }}</span>
                                    <span>{{ $hItem['question_text'] }}</span>
                                </div>
                                <span class="qik-result-pill {{ $isRight ? 'is-correct' : 'is-wrong' }}">
                                    {{ $isRight ? 'BENAR' : 'SALAH' }}
                                </span>
                            </div>

                            <div class="qik-history-answers">
                                <div class="qik-answer-line">
                                    <span class="qik-answer-label">Jawaban Kamu:</span>
                                    <strong>{{ $hItem['chosen_answer'] }}</strong>
                                </div>

                                @if (! $isRight && !empty($hItem['correct_answer']))
                                    <div class="qik-answer-line is-correction">
                                        <span class="qik-answer-label">Jawaban Benar:</span>
                                        <strong>{{ $hItem['correct_answer'] }}</strong>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="qik-review-empty">Belum ada riwayat jawaban tercatat.</div>
                    @endforelse
                </div>
            </section>
        @endif
    </main>

    <script>
        (() => {
            const stageEl = document.querySelector('.qik-lb-stage[data-room-code]');
            const roomCode = stageEl?.dataset?.roomCode || '';
            const serverPid = Number(stageEl?.dataset?.serverPid || 0);
            const fallbackTotalQ = Number(stageEl?.dataset?.totalQuestions || 0);
            const leaderboardBaseUrl = stageEl?.dataset?.leaderboardUrl || window.location.pathname;
            const storageKey = `qik_room_${roomCode}`;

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
            const hostAnalyticsListEl = document.getElementById('hostAnalyticsList');
            const participantHistoryListEl = document.getElementById('participantHistoryList');

            let prevScoreMap = new Map();
            let hasRenderedOnce = false;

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

            function applyPodiumColors() {
                document.querySelectorAll('.qik-podium-slot[data-podium-bg], .qik-podium-slot[data-podium-fg], .qik-podium-slot[data-podium-rot]').forEach((slot) => {
                    const bg = (slot.dataset.podiumBg || '').trim();
                    const fg = (slot.dataset.podiumFg || '').trim();
                    const rot = (slot.dataset.podiumRot || '').trim();

                    if (bg) {
                        slot.style.setProperty('--podium-bg', bg);
                    } else {
                        slot.style.removeProperty('--podium-bg');
                    }

                    if (fg) {
                        slot.style.setProperty('--podium-fg', fg);
                    } else {
                        slot.style.removeProperty('--podium-fg');
                    }

                    if (rot) {
                        slot.style.setProperty('--podium-rot', rot);
                    } else {
                        slot.style.removeProperty('--podium-rot');
                    }
                });
            }

            function renderAll(payload) {
                applyPodiumColors();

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

                const nextScoreMap = new Map();

                if (allRankListEl) {
                    if (rows.length === 0) {
                        allRankListEl.innerHTML = '<li class="qik-rank-item">Belum ada peserta di room ini.</li>';
                    } else {
                        allRankListEl.innerHTML = rows.map((row) => {
                            const rowPid = Number(row.participant_id);
                            const rowScore = Number(row.total_score ?? 0);
                            const rowRank = Number(row.rank ?? 0);
                            const isMe = meEntry && Number(meEntry.participant_id) === rowPid;

                            const prevRow = prevScoreMap.get(rowPid);
                            const isUpdated = hasRenderedOnce && prevRow && (
                                Number(prevRow.total_score) !== rowScore ||
                                Number(prevRow.rank) !== rowRank
                            );

                            nextScoreMap.set(rowPid, { total_score: rowScore, rank: rowRank });

                            return `
                                <li class="qik-rank-item ${isMe ? 'is-self' : ''} ${isUpdated ? 'is-updated' : ''}" data-pid="${rowPid}">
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

                prevScoreMap = nextScoreMap;
                hasRenderedOnce = true;

                if (podiumStageEl) {
                    if (rows.length === 0) {
                        podiumStageEl.innerHTML = '<div class="qik-empty-podium">Belum ada peringkat untuk ditampilkan.</div>';
                    } else {
                        const podiumOrder = [2, 1, 3];
                        const byRank = new Map(rows.map((p) => [Number(p.rank), p]));

                        podiumStageEl.innerHTML = podiumOrder.map((rankNum) => {
                            const entry = byRank.get(rankNum) || null;
                            const isMePod = entry && meEntry && Number(meEntry.participant_id) === Number(entry.participant_id);
                            const correctVal = entry ? Number(entry.correct_answers ?? 0) : 0;
                            const totalVal = entry ? Number(entry.total_questions ?? totalQ) : totalQ;
                            const podBg = entry && entry.color_bg ? String(entry.color_bg) : '';
                            const podFg = entry && entry.color_fg ? String(entry.color_fg) : '';
                            const podRot = entry && entry.color_rot ? String(entry.color_rot) : '';

                            return `
                                <div class="qik-podium-slot qik-podium-${rankNum}"
                                     data-podium-bg="${escapeHtml(podBg)}"
                                     data-podium-fg="${escapeHtml(podFg)}"
                                     data-podium-rot="${escapeHtml(podRot)}">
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
                    if (youLabelEl) {
                        youLabelEl.textContent = 'Status Sesi';
                    }
                    if (youRankScoreEl) {
                        if (rows.length === 0) {
                            youRankScoreEl.textContent = 'Menunggu Peserta';
                        } else if (statusLower === 'finished') {
                            youRankScoreEl.textContent = 'Sesi Telah Selesai';
                        } else {
                            youRankScoreEl.textContent = 'Sesi Sedang Berjalan';
                        }
                    }
                    if (youAccEl) {
                        if (rows.length === 0) {
                            youAccEl.textContent = 'Belum ada peserta yang masuk room.';
                        } else if (statusLower === 'finished') {
                            youAccEl.textContent = 'Hasil akhir klasemen telah tercatat.';
                        } else {
                            youAccEl.textContent = 'Peringkat & skor diperbarui otomatis.';
                        }
                    }
                }

                if (hostAnalyticsListEl && Array.isArray(payload?.question_analytics)) {
                    const qList = payload.question_analytics;
                    if (qList.length === 0) {
                        hostAnalyticsListEl.innerHTML = '<div class="qik-review-empty">Belum ada data analisis soal untuk ditampilkan.</div>';
                    } else {
                        hostAnalyticsListEl.innerHTML = qList.map((qItem) => {
                            const opts = Array.isArray(qItem.options) ? qItem.options : [];
                            const optsHtml = opts.map((opt) => {
                                const isKey = Boolean(opt.is_correct);
                                const pickedCount = Number(opt.picked_count ?? 0);
                                const pickedPct = Number(opt.picked_pct ?? 0);
                                return `
                                    <div class="qik-option-item ${isKey ? 'is-key-option' : ''}">
                                        <div class="qik-option-main">
                                            <span><strong>${escapeHtml(opt.letter)}.</strong> ${escapeHtml(opt.text)}</span>
                                            ${isKey ? '<span class="qik-key-tag">KUNCI</span>' : ''}
                                        </div>
                                        <span class="qik-option-count">${escapeHtml(pickedCount)} (${escapeHtml(pickedPct)}%)</span>
                                    </div>
                                `;
                            }).join('');

                            return `
                                <article class="qik-review-card">
                                    <div class="qik-review-card-top">
                                        <div class="qik-review-q-title">
                                            <span class="qik-q-num">Soal #${escapeHtml(qItem.number)}</span>
                                            <span>${escapeHtml(qItem.question_text)}</span>
                                        </div>
                                    </div>
                                    <div class="qik-review-summary-line">
                                        <div class="qik-tally-group">
                                            <span class="qik-tally-ok">Benar: ${escapeHtml(qItem.correct_count ?? 0)}</span>
                                            <span class="qik-tally-bad">Salah: ${escapeHtml(qItem.wrong_count ?? 0)}</span>
                                        </div>
                                        <span class="qik-tally-rate">${escapeHtml(qItem.accuracy_pct ?? 0)}% Tepat</span>
                                    </div>
                                    <div class="qik-option-list">${optsHtml}</div>
                                </article>
                            `;
                        }).join('');
                    }
                }

                if (participantHistoryListEl && Array.isArray(payload?.participant_history)) {
                    const hList = payload.participant_history;
                    if (hList.length === 0) {
                        participantHistoryListEl.innerHTML = '<div class="qik-review-empty">Belum ada riwayat jawaban tercatat.</div>';
                    } else {
                        participantHistoryListEl.innerHTML = hList.map((hItem) => {
                            const isRight = Boolean(hItem.is_correct);
                            const correctionHtml = (!isRight && hItem.correct_answer)
                                ? `<div class="qik-answer-line is-correction"><span class="qik-answer-label">Jawaban Benar:</span> <strong>${escapeHtml(hItem.correct_answer)}</strong></div>`
                                : '';

                            return `
                                <article class="qik-review-card ${isRight ? 'is-right-card' : 'is-wrong-card'}">
                                    <div class="qik-review-card-top">
                                        <div class="qik-review-q-title">
                                            <span class="qik-q-num">Soal #${escapeHtml(hItem.number)}</span>
                                            <span>${escapeHtml(hItem.question_text)}</span>
                                        </div>
                                        <span class="qik-result-pill ${isRight ? 'is-correct' : 'is-wrong'}">
                                            ${isRight ? 'BENAR' : 'SALAH'}
                                        </span>
                                    </div>
                                    <div class="qik-history-answers">
                                        <div class="qik-answer-line">
                                            <span class="qik-answer-label">Jawaban Kamu:</span>
                                            <strong>${escapeHtml(hItem.chosen_answer || '—')}</strong>
                                        </div>
                                        ${correctionHtml}
                                    </div>
                                </article>
                            `;
                        }).join('');
                    }
                }

                applyPodiumColors();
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
                } catch (e) {} finally {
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

            applyPodiumColors();
            pollLeaderboard();
            pollTimer = setInterval(pollLeaderboard, 2500);
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>