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
    $isFinishedOrCompleted = ($participant && $totalQuestions > 0 && ! $currentQuestion) || ($room->status === 'finished');
    @endphp

    <div class="qik-play-header-wrap">
        <header class="qik-play-header">
            <div class="qik-quizin-tag">Quizin Kompe</div>

            <div class="qik-header-meta">
                <span class="qik-pill">ROOM: <strong>{{ $room->code }}</strong></span>
                <span id="headerParticipantBadge" class="qik-pill {{ $participant ? '' : 'd-none' }}">
                    PESERTA: <strong id="headerParticipantNick">{{ $participant?->nickname ?? '' }}</strong>
                </span>
                <span id="headerScoreBadge" class="qik-pill qik-pill-score {{ $participant ? '' : 'd-none' }}">
                    <span id="headerParticipantScore">{{ $participant?->total_score ?? 0 }}</span> PTS
                </span>
            </div>
        </header>
    </div>

    <main class="qik-play-stage"
        data-room-code="{{ $room->code }}"
        data-server-pid="{{ $participant?->id ?? '' }}"
        data-play-url="{{ route('rooms.questions', $room->code) }}"
        data-questions-json-url="{{ route('rooms.questions', $room->code) }}"
        data-option-styles="{{ e(json_encode($optionStyles)) }}"
        data-letters="{{ e(json_encode($letters)) }}">
        <div class="qik-play-board">
            <div id="pointToastBanner" class="qik-point-toast d-none" role="status" aria-live="polite">
                <span id="pointToastText"></span>
            </div>

            @if ($totalQuestions === 0)
            <div class="qik-state-card">
                <h2 class="h4 fw-bold mb-2">Belum ada soal pada kuis ini.</h2>
                <p class="mb-0" style="color: rgba(247, 233, 213, 0.85);">
                    Silakan tunggu host memulai atau mengakhiri sesi.
                </p>
            </div>
            @elseif ($isFinishedOrCompleted)
            @php
            $leaderboardUrl = $participant
            ? route('rooms.leaderboard', ['code' => $room->code, 'pid' => $participant->id])
            : route('rooms.leaderboard', ['code' => $room->code]);
            @endphp
            <div class="qik-state-card">
                <h2 class="h3 fw-bold mb-2">Semua soal sudah selesai dijawab!</h2>
                <p class="mb-2">
                    Total soal terjawab: <strong>{{ $answeredCount }} / {{ $totalQuestions }}</strong>
                </p>
                <p class="mb-3" style="color: rgba(247, 233, 213, 0.85);">
                    Mengarahkan ke halaman leaderboard...
                </p>
                <a id="leaderboardRedirectLink"
                    href="{{ $leaderboardUrl }}"
                    class="qik-action-link">
                    Menuju Leaderboard →
                </a>
            </div>

            <script>
                (() => {
                    const stageEl = document.querySelector('.qik-play-stage[data-room-code]');
                    const roomCode = stageEl?.dataset?.roomCode || '';
                    const linkEl = document.getElementById('leaderboardRedirectLink');
                    if (!linkEl) return;

                    let targetUrl = linkEl.href;
                    try {
                        const saved = JSON.parse(sessionStorage.getItem(`qik_room_${roomCode}`) || 'null');
                        if (saved && saved.participantId) {
                            const urlObj = new URL(targetUrl, window.location.origin);
                            urlObj.searchParams.set('pid', String(saved.participantId));
                            targetUrl = urlObj.toString();
                            linkEl.href = targetUrl;
                        }
                    } catch (e) {}

                    setTimeout(() => {
                        window.location.replace(targetUrl);
                    }, 650);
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
            $progressPercent = $totalQuestions > 0 ? (int) round(($answeredCount / $totalQuestions) * 100) : 0;
            @endphp

            <div id="activePlayContainer">
                <div class="qik-top-strip">
                    <div class="qik-quiz-title-box">
                        <h1 class="qik-quiz-title">{{ $room->quiz?->title ?? 'Kuis' }}</h1>
                    </div>

                    <div class="qik-progress-wrap">
                        <div class="qik-progress-meta">
                            <span id="progressStepLabel">SOAL {{ $currentNumber }} / {{ $totalQuestions }}</span>
                            <span id="progressAnsweredLabel">TERJAWAB: {{ $answeredCount }} ({{ $progressPercent }}%)</span>
                        </div>
                        <div class="qik-progress-track">
                            <div id="progressFillBar" class="qik-progress-fill" data-initial-progress="{{ $progressPercent }}"></div>
                        </div>
                    </div>
                </div>

                <section class="qik-question-card">
                    <span id="questionBadge" class="qik-question-badge">Pertanyaan #{{ $currentNumber }}</span>
                    <h2 id="questionTextHeading" class="qik-question-text">{{ $questionText }}</h2>
                </section>

                <form id="answerForm" method="POST" action="{{ route('rooms.answers.submit', $room->code) }}">
                    @csrf
                    <input type="hidden" name="participant_id" id="participantIdInput" value="{{ $participant?->id ?? '' }}">
                    <input type="hidden" name="question_id" id="questionIdInput" value="{{ $questionId }}">
                    <input type="hidden" name="response_time_ms" id="responseTimeMs" value="0">

                    <div id="optionsGrid" class="qik-options-grid">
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
            </div>

            <script>
                (() => {
                    const stageEl = document.querySelector('.qik-play-stage[data-room-code]');
                    const roomCode = stageEl?.dataset?.roomCode || '';
                    const serverPid = Number(stageEl?.dataset?.serverPid || 0);
                    const playUrl = stageEl?.dataset?.playUrl || '';
                    const questionsJsonUrl = stageEl?.dataset?.questionsJsonUrl || '';
                    const storageKey = `qik_room_${roomCode}`;
                    const orderStorageKey = `qik_q_order_${roomCode}`;

                    let optionStyles = [];
                    let letters = [];
                    try {
                        optionStyles = JSON.parse(stageEl?.dataset?.optionStyles || '[]');
                    } catch (e) {
                        optionStyles = [];
                    }
                    try {
                        letters = JSON.parse(stageEl?.dataset?.letters || '[]');
                    } catch (e) {
                        letters = [];
                    }

                    if (!Array.isArray(optionStyles) || optionStyles.length === 0) {
                        optionStyles = [{
                                bg: '#DD6638',
                                fg: '#ffffff',
                                rot: '-1.1deg'
                            },
                            {
                                bg: '#2193AE',
                                fg: '#ffffff',
                                rot: '1.1deg'
                            },
                            {
                                bg: '#74B01C',
                                fg: '#ffffff',
                                rot: '0.9deg'
                            },
                            {
                                bg: '#954E7A',
                                fg: '#ffffff',
                                rot: '-1deg'
                            },
                        ];
                    }
                    if (!Array.isArray(letters) || letters.length === 0) {
                        letters = ['A', 'B', 'C', 'D', 'E', 'F'];
                    }

                    let saved = null;
                    try {
                        saved = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
                    } catch (e) {
                        saved = null;
                    }

                    const tabPid = saved && saved.participantId ? Number(saved.participantId) : 0;
                    const effectivePid = tabPid > 0 ? tabPid : serverPid;
                    const pidInput = document.getElementById('participantIdInput');

                    if (tabPid > 0) {
                        if (pidInput) pidInput.value = String(tabPid);

                        const nickBadge = document.getElementById('headerParticipantBadge');
                        const nickEl = document.getElementById('headerParticipantNick');
                        if (saved.nickname && nickBadge && nickEl) {
                            nickEl.textContent = String(saved.nickname);
                            nickBadge.classList.remove('d-none');
                        }

                        const currentUrl = new URL(window.location.href);
                        if (serverPid !== tabPid && currentUrl.searchParams.get('pid') !== String(tabPid) && playUrl) {
                            const targetUrl = new URL(playUrl, window.location.origin);
                            targetUrl.searchParams.set('pid', String(tabPid));
                            window.location.replace(targetUrl.toString());
                            return;
                        }
                    }

                    function getLockedQuestionOrder(questions) {
                        if (!Array.isArray(questions) || questions.length === 0) return [];
                        const perKey = `${orderStorageKey}_${effectivePid || 'guest'}`;
                        let lockedIds = null;
                        try {
                            lockedIds = JSON.parse(sessionStorage.getItem(perKey) || 'null');
                        } catch (e) {
                            lockedIds = null;
                        }

                        if (Array.isArray(lockedIds) && lockedIds.length === questions.length) {
                            const mapById = new Map(questions.map((q) => [Number(q.id), q]));
                            const ordered = lockedIds.map((id) => mapById.get(Number(id))).filter(Boolean);
                            if (ordered.length === questions.length) {
                                return ordered;
                            }
                        }

                        const ids = questions.map((q) => Number(q.id));
                        try {
                            sessionStorage.setItem(perKey, JSON.stringify(ids));
                        } catch (e) {}
                        return questions;
                    }

                    let questionShownAt = performance.now();
                    let isSubmitting = false;

                    const form = document.getElementById('answerForm');
                    const questionIdInput = document.getElementById('questionIdInput');
                    const responseTimeInput = document.getElementById('responseTimeMs');
                    const banner = document.getElementById('submittingBanner');
                    const optionsGrid = document.getElementById('optionsGrid');
                    const toastBanner = document.getElementById('pointToastBanner');
                    const toastText = document.getElementById('pointToastText');
                    const scoreEl = document.getElementById('headerParticipantScore');
                    const scoreBadge = document.getElementById('headerScoreBadge');
                    const stepLabel = document.getElementById('progressStepLabel');
                    const answeredLabel = document.getElementById('progressAnsweredLabel');
                    const progressBar = document.getElementById('progressFillBar');
                    if (progressBar) {
                        const initPct = Math.max(0, Math.min(100, Number(progressBar.dataset.initialProgress || 0)));
                        progressBar.style.width = `${initPct}%`;
                    }
                    const questionBadge = document.getElementById('questionBadge');
                    const questionHeading = document.getElementById('questionTextHeading');

                    function showPointToast(message, isCorrect) {
                        if (!toastBanner || !toastText) return;
                        toastText.textContent = message;
                        toastBanner.classList.remove('d-none', 'is-hiding', 'is-correct', 'is-wrong');
                        toastBanner.classList.add(isCorrect ? 'is-correct' : 'is-wrong');
                    }

                    function hidePointToast() {
                        if (!toastBanner || toastBanner.classList.contains('d-none')) return;
                        toastBanner.classList.add('is-hiding');
                        setTimeout(() => {
                            toastBanner.classList.add('d-none');
                            toastBanner.classList.remove('is-hiding', 'is-correct', 'is-wrong');
                        }, 250);
                    }

                    function updateProgressUI(answeredCount, totalQuestions, hasNextQuestion) {
                        const safeTotal = Math.max(Number(totalQuestions || 0), 1);
                        const safeAnswered = Math.max(Number(answeredCount || 0), 0);
                        const percent = Math.min(100, Math.round((safeAnswered / safeTotal) * 100));
                        const currentNumber = hasNextQuestion ?
                            Math.min(safeAnswered + 1, totalQuestions) :
                            totalQuestions;

                        if (stepLabel) {
                            stepLabel.textContent = `SOAL ${currentNumber} / ${totalQuestions}`;
                        }
                        if (answeredLabel) {
                            answeredLabel.textContent = `TERJAWAB: ${safeAnswered} (${percent}%)`;
                        }
                        if (progressBar) {
                            progressBar.style.width = `${percent}%`;
                        }
                        if (questionBadge) {
                            questionBadge.textContent = `Pertanyaan #${currentNumber}`;
                        }
                    }

                    function renderQuestion(questionObj) {
                        if (!questionObj) return;
                        if (questionIdInput) questionIdInput.value = String(questionObj.id);
                        if (questionHeading) {
                            questionHeading.textContent = questionObj.question_text || 'Soal tanpa teks';
                        }

                        const opts = Array.isArray(questionObj.options) ? questionObj.options : [];
                        optionsGrid.innerHTML = opts.map((opt, idx) => {
                            const st = optionStyles[idx % optionStyles.length] || {
                                bg: '#DD6638',
                                fg: '#ffffff',
                                rot: '-1deg',
                            };
                            const keyLbl = letters[idx] ?? (idx + 1);
                            const safeText = String(opt.option_text ?? 'Opsi')
                                .replace(/&/g, '&amp;')
                                .replace(/</g, '&lt;')
                                .replace(/>/g, '&gt;')
                                .replace(/"/g, '&quot;');

                            return `
                                    <label class="qik-option-card"
                                           style="--opt-bg: ${st.bg}; --opt-fg: ${st.fg}; --opt-rot: ${st.rot};">
                                        <input type="radio"
                                               name="option_id"
                                               value="${opt.id}"
                                               class="qik-option-radio option-choice">
                                        <span class="qik-option-key">${keyLbl}</span>
                                        <span class="qik-option-label">${safeText}</span>
                                    </label>
                                `;
                        }).join('');

                        bindOptionListeners();
                        questionShownAt = performance.now();
                    }

                    async function fetchAndAdvanceNextQuestion(postData) {
                        if (postData?.is_completed && postData?.leaderboard_url) {
                            window.location.replace(postData.leaderboard_url);
                            return;
                        }

                        try {
                            const url = new URL(questionsJsonUrl, window.location.origin);
                            if (effectivePid > 0) {
                                url.searchParams.set('pid', String(effectivePid));
                            }

                            const res = await fetch(url.toString(), {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });
                            const json = await res.json();
                            const payload = json?.data || {};
                            const allQuestions = getLockedQuestionOrder(payload.questions || []);
                            const totalQ = Number(payload.total_questions ?? allQuestions.length);
                            const answeredC = Number(payload.answered_count ?? postData?.answered_count ?? 0);

                            if (payload.is_completed && payload.leaderboard_url) {
                                window.location.replace(payload.leaderboard_url);
                                return;
                            }

                            const nextQ = payload.current_question || allQuestions[answeredC] || null;
                            if (!nextQ) {
                                if (payload.leaderboard_url) {
                                    window.location.replace(payload.leaderboard_url);
                                } else {
                                    window.location.reload();
                                }
                                return;
                            }

                            updateProgressUI(answeredC, totalQ, true);
                            renderQuestion(nextQ);
                            isSubmitting = false;
                            if (banner) banner.classList.remove('is-visible');
                        } catch (err) {
                            window.location.reload();
                        }
                    }

                    function bindOptionListeners() {
                        const radios = optionsGrid.querySelectorAll('.option-choice');
                        radios.forEach((radio) => {
                            radio.addEventListener('change', async () => {
                                if (isSubmitting || !radio.value) return;
                                isSubmitting = true;

                                if (tabPid > 0 && pidInput) {
                                    pidInput.value = String(tabPid);
                                }

                                optionsGrid.querySelectorAll('.qik-option-card').forEach((card) => {
                                    card.classList.remove('is-selected');
                                });
                                const parentCard = radio.closest('.qik-option-card');
                                if (parentCard) {
                                    parentCard.classList.add('is-selected');
                                }

                                const elapsed = Math.max(0, Math.round(performance.now() - questionShownAt));
                                if (responseTimeInput) {
                                    responseTimeInput.value = String(elapsed);
                                }

                                if (banner) {
                                    banner.classList.add('is-visible');
                                }

                                try {
                                    const formData = new FormData(form);
                                    const res = await fetch(form.action, {
                                        method: 'POST',
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-Requested-With': 'XMLHttpRequest',
                                        },
                                        body: formData,
                                    });

                                    const resultJson = await res.json();
                                    if (!res.ok) {
                                        if (banner) banner.classList.remove('is-visible');
                                        showPointToast(resultJson?.message || 'Gagal mengirim jawaban.', false);
                                        setTimeout(() => {
                                            hidePointToast();
                                            isSubmitting = false;
                                        }, 1100);
                                        return;
                                    }

                                    const data = resultJson?.data || {};
                                    if (scoreEl && typeof data.total_score !== 'undefined') {
                                        scoreEl.textContent = String(data.total_score);
                                        if (scoreBadge) scoreBadge.classList.remove('d-none');
                                    }

                                    if (banner) banner.classList.remove('is-visible');
                                    showPointToast(
                                        resultJson?.message || (data.is_correct ? `Jawaban benar! +${data.points_earned ?? 0} poin.` : 'Jawaban kurang tepat. (0 poin)'),
                                        Boolean(data.is_correct)
                                    );

                                    setTimeout(() => {
                                        hidePointToast();
                                        setTimeout(() => {
                                            fetchAndAdvanceNextQuestion(data);
                                        }, 220);
                                    }, 1100);
                                } catch (e) {
                                    form.submit();
                                }
                            });
                        });
                    }

                    try {
                        const perKey = `${orderStorageKey}_${effectivePid || 'guest'}`;
                        const existingLocked = JSON.parse(sessionStorage.getItem(perKey) || 'null');
                        if (!Array.isArray(existingLocked) || existingLocked.length === 0) {
                            const initialIds = [Number(questionIdInput?.value || 0)].filter(Boolean);
                            if (initialIds.length > 0) {
                                sessionStorage.setItem(perKey, JSON.stringify(initialIds));
                            }
                        }
                    } catch (e) {}

                    bindOptionListeners();
                })();
            </script>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>