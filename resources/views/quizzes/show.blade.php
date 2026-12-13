@php
    $editingQuestion = $editQuestion ?? ($question ?? null);
    $quiz = $quiz ?? ($editingQuestion?->quiz ?? ($editingQuestion ? \App\Models\Quiz::findOrFail($editingQuestion->quiz_id) : null));
    $pageTitle = 'Kelola Soal - ' . $quiz->title;
    $activeNav = 'quizzes';
    $questionsList = $questions ?? $quiz->questions;
    $totalDuration = $questionsList->sum('time_limit');
    $isOwner = auth()->id() === $quiz->user_id;

    $hasQuestionErrors = $errors->has('question_text')
        || $errors->has('time_limit')
        || $errors->has('correct')
        || $errors->has('options')
        || $errors->has('options.*');

    $initialModalMode = $isOwner ? ($autoOpenModal ?? ($hasQuestionErrors ? 'create' : '')) : '';

    $initialQuestionText = old('question_text', $editingQuestion?->question_text ?? '');
    $initialTimeLimit = old('time_limit', $editingQuestion?->time_limit ?? 30);
    $initialOptions = old('options', $editingQuestion
        ? $editingQuestion->options->map(fn ($o) => ['text' => $o->option_text])->values()->all()
        : array_fill(0, 4, ['text' => '']));
    $initialOptions = array_pad($initialOptions, 4, ['text' => '']);

    $initialCorrect = (int) old('correct', $editingQuestion
        ? ($editingQuestion->options->search(fn ($o) => $o->is_correct) ?: 0)
        : 0);

    $optionStyles = [
        ['key' => 'A', 'bg' => '#2193AE', 'rot' => '-0.8deg'],
        ['key' => 'B', 'bg' => '#088A5C', 'rot' => '0.7deg'],
        ['key' => 'C', 'bg' => '#D5903F', 'rot' => '0.6deg'],
        ['key' => 'D', 'bg' => '#954E7A', 'rot' => '-0.7deg'],
    ];
@endphp

@include('partials.navbar_dashboard')
<link rel="stylesheet" href="{{ asset('css/question-builder.css') }}">

<section class="qik-qb-wrapper">
    <div class="qik-qb-container">

        {{-- Top Bar: Kembali & Info Kuis --}}
        <div class="qik-qb-topbar">
            <div class="qik-qb-title-group">
                <a href="{{ route('quizzes.index') }}" class="qik-qb-back-btn" title="Kembali ke daftar kuis">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>

                <div class="qik-qb-title-badge">
                    <span class="qik-qb-title-bg" aria-hidden="true"></span>
                    <h1>{{ $quiz->title }}</h1>
                </div>
            </div>

            @if ($isOwner)
                <div class="qik-qb-quiz-actions">
                    <a href="{{ route('quizzes.edit', $quiz) }}" class="btn qik-btn-dark">
                        <i class="fa-solid fa-pen me-1"></i> Edit Kuis
                    </a>

                    <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}" class="m-0"
                        onsubmit="return confirm('Hapus kuis ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn qik-btn-danger">
                            <i class="fa-solid fa-trash me-1"></i> Hapus Kuis
                        </button>
                    </form>
                </div>
            @endif
        </div>

        @if ($quiz->description)
            <p class="qik-qb-description">{{ $quiz->description }}</p>
        @endif

        {{-- Notifikasi Flash --}}
        @if (session('success'))
            <div class="qik-qb-alert qik-qb-alert--success">
                <span><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="qik-qb-alert qik-qb-alert--error">
                <span><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Layout 2 Kolom ala Wayground: Kiri Daftar Soal, Kanan Panel Room & AI --}}
        <div class="qik-qb-layout">

            {{-- KOLOM KIRI: Daftar Pertanyaan --}}
            <div class="qik-qb-main">
                <div class="qik-qb-list-header">
                    <div class="qik-qb-stats">
                        <span><strong>{{ $questionsList->count() }}</strong> Soal</span>
                        <span class="qik-qb-dot">•</span>
                        <span><strong>{{ $totalDuration }}</strong> Detik Total</span>
                    </div>

                    @if ($isOwner)
                        <button type="button" class="btn" data-open-question-modal="create">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Soal
                        </button>
                    @endif
                </div>

                @if ($questionsList->isEmpty())
                    <div class="qik-qb-empty-card">
                        <h3>Belum ada soal pada kuis ini</h3>
                        @if ($isOwner)
                            <p>Tambahkan soal pilihan ganda pertama untuk mulai memainkan kuis ini.</p>
                            <button type="button" class="btn" data-open-question-modal="create">
                                <i class="fa-solid fa-plus me-1"></i> Buat Soal Pertama
                            </button>
                        @else
                            <p>Pemilik kuis belum menambahkan soal pada kuis ini.</p>
                        @endif
                    </div>
                @else
                    <div class="qik-qcard-list">
                        @foreach ($questionsList as $question)
                            @php
                                $qOptions = $question->relationLoaded('options')
                                    ? $question->options
                                    : $question->options()->get();
                                $correctIdx = $qOptions->search(fn ($o) => $o->is_correct);
                                $editPayload = [
                                    'updateUrl' => route('questions.update', $question),
                                    'question_text' => $question->question_text,
                                    'time_limit' => $question->time_limit ?? 30,
                                    'correct' => $correctIdx === false ? 0 : $correctIdx,
                                    'options' => $qOptions->pluck('option_text')->values()->all(),
                                ];
                            @endphp

                            <article class="qik-qcard">
                                {{-- Header Kartu Soal --}}
                                <div class="qik-qcard-head">
                                    <div class="qik-qcard-meta">
                                        <span class="qik-qcard-num">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="qik-qcard-type">PILIHAN GANDA</span>
                                        @if ($question->time_limit)
                                            <span class="qik-qcard-time">
                                                <i class="fa-regular fa-clock me-1"></i>{{ $question->time_limit }} detik
                                            </span>
                                        @endif
                                    </div>

                                    @if ($isOwner)
                                        <div class="qik-qcard-tools">
                                            <a href="{{ route('questions.edit', $question) }}"
                                                class="qik-qcard-tool-btn qik-qcard-tool-btn--edit"
                                                data-open-question-modal="edit"
                                                data-question='@json($editPayload)'>
                                                <i class="fa-solid fa-pen"></i>
                                                <span>Edit</span>
                                            </a>

                                            <form method="POST" action="{{ route('questions.destroy', $question) }}"
                                                class="m-0" onsubmit="return confirm('Hapus soal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="qik-qcard-tool-btn qik-qcard-tool-btn--delete"
                                                    title="Hapus soal">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>

                                {{-- Teks Pertanyaan --}}
                                <div class="qik-qcard-body">
                                    <p class="qik-qcard-question">{{ $question->question_text }}</p>

                                    {{-- Daftar Opsi 2 Kolom ala Wayground --}}
                                    @if ($qOptions->isNotEmpty())
                                        <div class="qik-qcard-options">
                                            @foreach ($qOptions as $option)
                                                <div class="qik-qcard-opt {{ $option->is_correct ? 'is-correct' : '' }}">
                                                    <span class="qik-qcard-opt-indicator" aria-hidden="true">
                                                        @if ($option->is_correct)
                                                            <i class="fa-solid fa-check"></i>
                                                        @endif
                                                    </span>
                                                    <span class="qik-qcard-opt-text">{{ $option->option_text }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Tombol Tambah Soal di Bawah Daftar (seperti "+ Add question" di Wayground) --}}
                    @if ($isOwner)
                        <button type="button" class="qik-qb-add-bar" data-open-question-modal="create">
                            <i class="fa-solid fa-plus me-2"></i> Tambah Soal
                        </button>
                    @endif
                @endif
            </div>

            {{-- KOLOM KANAN: Sidebar Kontrol Room & AI Generator --}}
            <aside class="qik-qb-sidebar">
                {{-- Panel Room --}}
                <div class="qik-side-card">
                    <div class="qik-side-card-head">
                        <span class="qik-side-badge">ROOM MAIN</span>
                    </div>

                    @if ($questionsList->isNotEmpty())
                        @if (!empty($activeRoom))
                            <div class="qik-room-status-box">
                                <span class="qik-room-label">Kode Room Aktif</span>
                                <div class="qik-room-code">{{ $activeRoom->code }}</div>
                                <span class="qik-room-state">Status: <strong>{{ $activeRoom->status }}</strong></span>
                            </div>

                            <a href="{{ route('rooms.lobby', $activeRoom->code) }}" class="btn w-100 text-center mb-2">
                                Masuk Lobby Room
                            </a>

                            <form method="POST" action="{{ route('rooms.store') }}" class="m-0">
                                @csrf
                                <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                                <button type="submit" class="btn qik-btn-dark w-100 text-center">
                                    Buat Kode Baru
                                </button>
                            </form>
                        @else
                            <p class="qik-side-text">Kuis sudah siap dimainkan. Buat room untuk mendapatkan kode masuk peserta.</p>
                            <form method="POST" action="{{ route('rooms.store') }}" class="m-0">
                                @csrf
                                <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                                <button type="submit" class="btn w-100 text-center">
                                    Buat Room & Kode
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="qik-side-text mb-0">
                            Tambahkan minimal <strong>1 soal</strong> terlebih dahulu untuk membuat room dan generate kode.
                        </p>
                    @endif
                </div>

                {{-- Panel Generate dengan AI (Hanya muncul untuk pemilik & jika GEMINI key terpasang) --}}
                @if ($isOwner && config('services.gemini.key'))
                    <div class="qik-side-card qik-side-card--ai">
                        <div class="qik-side-card-head">
                            <span class="qik-side-badge qik-side-badge--ai">
                                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> BUAT DENGAN AI
                            </span>
                        </div>

                        <p class="qik-side-text">
                            Isi topik dan jumlah soal, lalu AI akan membuat soal pilihan ganda (4 pilihan) dan langsung menyimpannya ke kuis ini. Periksa hasilnya setelah dibuat, karena AI bisa salah.
                        </p>

                        @if ($errors->has('topic') || $errors->has('count') || $errors->has('time_limit'))
                            <ul class="qik-form-errors mb-3">
                                @foreach ($errors->get('topic') as $error) <li>{{ $error }}</li> @endforeach
                                @foreach ($errors->get('count') as $error) <li>{{ $error }}</li> @endforeach
                                @foreach ($errors->get('time_limit') as $error) <li>{{ $error }}</li> @endforeach
                            </ul>
                        @endif

                        <form method="POST" action="{{ route('quizzes.questions.generate', $quiz) }}"
                            onsubmit="const b = this.querySelector('button[type=submit]'); b.disabled = true; b.textContent = 'Membuat soal...';">
                            @csrf

                            <div class="qik-ai-field">
                                <label for="ai-topic">Topik soal</label>
                                <input type="text" id="ai-topic" name="topic" value="{{ old('topic') }}"
                                    placeholder="Contoh: Jaringan komputer" maxlength="200" required>
                                <small>Semakin spesifik, semakin tepat soalnya.</small>
                            </div>

                            <div class="qik-ai-row">
                                <div class="qik-ai-field">
                                    <label for="ai-count">Jumlah soal</label>
                                    <input type="number" id="ai-count" name="count" value="{{ old('count', 5) }}"
                                        min="1" max="10" required>
                                    <small>Maks. 10 soal.</small>
                                </div>

                                <div class="qik-ai-field">
                                    <label for="ai-time">Waktu (detik)</label>
                                    <input type="number" id="ai-time" name="time_limit" value="{{ old('time_limit', 20) }}"
                                        min="5" max="300">
                                    <small>5–300 detik.</small>
                                </div>
                            </div>

                            <button type="submit" class="btn qik-btn-ai w-100 text-center mt-2">
                                Generate dengan AI
                            </button>
                        </form>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>

@if ($isOwner)
    {{-- =====================================================================
         FLOATING MODAL EDITOR (Tampilan ala Panggung Menjawab Soal play.css)
         ===================================================================== --}}
    <div class="qik-qmodal-backdrop {{ $initialModalMode !== '' ? 'is-open' : '' }}"
        id="qikQuestionModal"
        aria-hidden="{{ $initialModalMode !== '' ? 'false' : 'true' }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="qikModalTitle">

        <div class="qik-qmodal-dialog">
            <form method="POST"
                id="qikQuestionForm"
                action="{{ $initialModalMode === 'edit' && $editingQuestion ? route('questions.update', $editingQuestion) : route('quizzes.questions.store', $quiz) }}"
                data-store-url="{{ route('quizzes.questions.store', $quiz) }}">
                @csrf
                <input type="hidden" name="_method" id="qikQuestionMethod"
                    value="{{ $initialModalMode === 'edit' ? 'PUT' : 'POST' }}"
                    {{ $initialModalMode === 'edit' ? '' : 'disabled' }}>

                {{-- Header Modal Editor --}}
                <div class="qik-qmodal-header">
                    <div class="qik-qmodal-header-left">
                        <button type="button" class="qik-qmodal-close" id="qikCloseModalBtn">
                            <i class="fa-solid fa-xmark me-1"></i> Batal
                        </button>
                        <span class="qik-qmodal-mode-tag" id="qikModalTitle">
                            {{ $initialModalMode === 'edit' ? 'EDIT SOAL' : 'PILIHAN GANDA' }}
                        </span>
                    </div>

                    <div class="qik-qmodal-header-right">
                        <label class="qik-qmodal-timer-pill" for="qikModalTimeLimit">
                            <i class="fa-regular fa-clock"></i>
                            <span>Waktu</span>
                            <input type="number" id="qikModalTimeLimit" name="time_limit"
                                min="5" max="300" value="{{ $initialTimeLimit }}" required>
                            <span>detik</span>
                        </label>

                        <button type="submit" class="btn qik-qmodal-save-btn" id="qikModalSubmitBtn">
                            <i class="fa-solid fa-floppy-disk me-1"></i>
                            <span>{{ $initialModalMode === 'edit' ? 'Perbarui Soal' : 'Simpan Soal' }}</span>
                        </button>
                    </div>
                </div>

                {{-- Body Modal (Gaya panggung soal play.css) --}}
                <div class="qik-qmodal-stage">
                    @if ($hasQuestionErrors)
                        <div class="qik-qmodal-errors">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Kotak Pertanyaan Cokelat Gelap (seperti .qik-question-card di play.css) --}}
                    <div class="qik-editor-question-card">
                        <span class="qik-editor-question-badge">PERTANYAAN</span>
                        <textarea name="question_text"
                            id="qikModalQuestionText"
                            class="qik-editor-question-input"
                            rows="3"
                            placeholder="Ketik pertanyaan di sini..."
                            required>{{ $initialQuestionText }}</textarea>
                    </div>

                    <p class="qik-editor-hint">
                        Isi keempat opsi jawaban di bawah, lalu centang tanda <strong>Benar</strong> pada satu jawaban yang tepat.
                    </p>

                    {{-- Grid 4 Kartu Opsi Warna-Warni (seperti .qik-options-grid di play.css) --}}
                    <div class="qik-editor-options-grid">
                        @foreach ($optionStyles as $i => $style)
                            @php
                                $isChecked = $initialCorrect === $i;
                                $optValue = $initialOptions[$i]['text'] ?? '';
                            @endphp
                            <div class="qik-editor-option-card {{ $isChecked ? 'is-correct' : '' }}"
                                style="--opt-bg: {{ $style['bg'] }}; --opt-rot: {{ $style['rot'] }};">

                                <div class="qik-editor-option-top">
                                    <span class="qik-editor-option-key">{{ $style['key'] }}</span>

                                    <label class="qik-editor-correct-toggle" title="Tandai sebagai jawaban benar">
                                        <input type="radio"
                                            name="correct"
                                            value="{{ $i }}"
                                            class="qik-editor-correct-radio"
                                            {{ $isChecked ? 'checked' : '' }}
                                            required>
                                        <span class="qik-editor-correct-pill">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Benar</span>
                                        </span>
                                    </label>
                                </div>

                                <input type="text"
                                    name="options[{{ $i }}][text]"
                                    class="qik-editor-option-input"
                                    placeholder="Ketik opsi {{ $style['key'] }}..."
                                    value="{{ $optValue }}"
                                    required>
                            </div>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('qikQuestionModal');
        const form = document.getElementById('qikQuestionForm');
        const methodInput = document.getElementById('qikQuestionMethod');
        const titleTag = document.getElementById('qikModalTitle');
        const submitLabel = document.querySelector('#qikModalSubmitBtn span');
        const closeBtn = document.getElementById('qikCloseModalBtn');
        const questionInput = document.getElementById('qikModalQuestionText');
        const timeInput = document.getElementById('qikModalTimeLimit');
        const optionInputs = Array.from(form.querySelectorAll('.qik-editor-option-input'));
        const correctRadios = Array.from(form.querySelectorAll('.qik-editor-correct-radio'));

        if (!modal || !form) return;

        function syncCorrectCards() {
            correctRadios.forEach((radio) => {
                const card = radio.closest('.qik-editor-option-card');
                if (card) {
                    card.classList.toggle('is-correct', radio.checked);
                }
            });
        }

        function openCreateModal() {
            form.action = form.dataset.storeUrl;
            methodInput.value = 'POST';
            methodInput.disabled = true;
            titleTag.textContent = 'TAMBAH SOAL';
            submitLabel.textContent = 'Simpan Soal';

            questionInput.value = '';
            timeInput.value = 30;
            optionInputs.forEach((inp) => { inp.value = ''; });
            if (correctRadios[0]) {
                correctRadios[0].checked = true;
            }
            syncCorrectCards();

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            setTimeout(() => questionInput.focus(), 60);
        }

        function openEditModal(payload) {
            form.action = payload.updateUrl;
            methodInput.value = 'PUT';
            methodInput.disabled = false;
            titleTag.textContent = 'EDIT SOAL';
            submitLabel.textContent = 'Perbarui Soal';

            questionInput.value = payload.question_text || '';
            timeInput.value = payload.time_limit || 30;
            optionInputs.forEach((inp, idx) => {
                inp.value = (payload.options && payload.options[idx]) ? payload.options[idx] : '';
            });

            const correctIdx = Number(payload.correct ?? 0);
            if (correctRadios[correctIdx]) {
                correctRadios[correctIdx].checked = true;
            }
            syncCorrectCards();

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            setTimeout(() => questionInput.focus(), 60);
        }

        function closeModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-open-question-modal="create"]').forEach((btn) => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                openCreateModal();
            });
        });

        document.querySelectorAll('[data-open-question-modal="edit"]').forEach((btn) => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const payload = JSON.parse(this.dataset.question || '{}');
                openEditModal(payload);
            });
        });

        correctRadios.forEach((radio) => {
            radio.addEventListener('change', syncCorrectCards);
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        syncCorrectCards();
    });
    </script>
@endif

</main>
@include('partials.footer')
</body>
</html>