@php
    $pageTitle = 'Edit Kuis - ' . $quiz->title;
    $activeNav = 'quizzes';
@endphp

@include('partials.navbar_dashboard')
<link rel="stylesheet" href="{{ asset('css/quizzes.css') }}">

<section class="qik-quizpage-wrapper">
    <div class="qik-create-wrap">
        <div class="qik-stack qik-create-stack">
            <span class="qik-stack-sheet qik-stack-sheet--back" aria-hidden="true"></span>
            <span class="qik-stack-sheet qik-stack-sheet--front" aria-hidden="true"></span>

            <div class="qik-stack-face">
                <div class="qik-stack-card qik-create-card">
                    <h1 class="qik-form-title">Edit Kuis</h1>
                    <p class="qik-form-hint">Perbarui judul atau deskripsi kuis ini.</p>

                    @if ($errors->any())
                        <ul class="qik-form-errors">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <form method="POST" action="{{ route('quizzes.update', $quiz) }}">
                        @csrf
                        @method('PUT')

                        <div class="qik-field">
                            <span class="qik-field-tag">Judul Kuis</span>
                            <input type="text" name="title" class="qik-input"
                                placeholder="Contoh: Kuis Sejarah Indonesia"
                                value="{{ old('title', $quiz->title) }}" required>
                        </div>

                        <div class="qik-field">
                            <span class="qik-field-tag qik-field-tag--desc">Deskripsi</span>
                            <textarea name="description" class="qik-textarea"
                                placeholder="Deskripsi singkat tentang kuis ini (opsional)">{{ old('description', $quiz->description) }}</textarea>
                        </div>

                        <div class="qik-create-actions">
                            <a href="{{ route('quizzes.show', $quiz) }}" class="qik-cancel-link">Batal</a>
                            <button type="submit" class="btn">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

</main>
@include('partials.footer')
</body>
</html>