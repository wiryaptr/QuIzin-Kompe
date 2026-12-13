@php
    $pageTitle = 'Buat Kuis Baru';
    $activeNav = 'create-quiz';
@endphp

@include('partials.navbar_dashboard')
<link rel="stylesheet" href="{{ asset('css/quizzes.css') }}">

<section class="qik-quizpage-wrapper">
    <div class="qik-lobby-panel qik-lobby-panel--form">
        <h1 class="qik-lobby-title">Buat kuis baru</h1>
        <p class="qik-lobby-sub">Isi judul dan deskripsi singkat sebelum menambahkan soal.</p>

        @if ($errors->any())
            <ul class="qik-form-errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('quizzes.store') }}">
            @csrf

            <div class="qik-field">
                <label for="quizTitle" class="qik-field-tag qik-field-tag--nama">Judul Kuis *</label>
                <input type="text" id="quizTitle" name="title" class="qik-input" value="{{ old('title') }}"
                    placeholder="Contoh: Kuis Jaringan Komputer Dasar" required autofocus>
            </div>

            <div class="qik-field mt-4">
                <label for="quizDescription" class="qik-field-tag qik-field-tag--desc">Deskripsi (Opsional)</label>
                <textarea id="quizDescription" name="description" class="qik-textarea"
                    placeholder="Tambahkan catatan atau topik singkat mengenai kuis ini...">{{ old('description') }}</textarea>
            </div>

            <div class="qik-create-actions">
                <a href="{{ route('quizzes.index') }}" class="qik-cancel-link">&larr; Batal &amp; kembali</a>
                <button type="submit" class="btn">Simpan &amp; lanjut &rarr;</button>
            </div>
        </form>
    </div>
</section>

</main>
@include('partials.footer')
</body>

</html>