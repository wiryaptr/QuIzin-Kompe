<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Soal</title>
</head>
<body>
    <h2>Tambah Soal - {{ $quiz->title }}</h2>

    <form method="POST" action="{{ route('quizzes.questions.store', $quiz) }}">
        @csrf
        @include('questions._form')
        <br>
        <a href="{{ route('quizzes.questions.index', $quiz) }}">Batal</a>
        <button type="submit">Simpan</button>
    </form>

    @if (config('services.gemini.key'))
        <hr>
        <h3>Buat soal dengan AI</h3>
        <p>Isi topik dan jumlah soal, lalu AI akan membuat soal pilihan ganda (4 pilihan) dan langsung menyimpannya ke kuis ini. Periksa hasilnya setelah dibuat, karena AI bisa salah.</p>

        @if ($errors->has('topic') || $errors->has('count') || $errors->has('time_limit'))
            <ul>
                @foreach ($errors->get('topic') as $error) <li>{{ $error }}</li> @endforeach
                @foreach ($errors->get('count') as $error) <li>{{ $error }}</li> @endforeach
                @foreach ($errors->get('time_limit') as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('quizzes.questions.generate', $quiz) }}"
                onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').textContent = 'Membuat soal...';">
            @csrf

            <div>
                <label for="ai-topic">Topik soal</label><br>
                <input type="text" id="ai-topic" name="topic" value="{{ old('topic') }}"
                    placeholder="Contoh: Jaringan komputer" maxlength="200" required>
                <small>Semakin spesifik, semakin tepat soalnya.</small>
            </div>

            <div>
                <label for="ai-count">Jumlah soal</label><br>
                <input type="number" id="ai-count" name="count" value="{{ old('count', 5) }}" min="1" max="10" required>
                <small>Maksimal 10 soal sekali buat.</small>
            </div>

            <div>
                <label for="ai-time">Waktu per soal (detik)</label><br>
                <input type="number" id="ai-time" name="time_limit" value="{{ old('time_limit', 20) }}" min="5" max="300">
                <small>Batas waktu peserta menjawab tiap soal. Antara 5 sampai 300 detik.</small>
            </div>

            <button type="submit">Generate dengan AI</button>
        </form>
    @endif
</body>
</html>