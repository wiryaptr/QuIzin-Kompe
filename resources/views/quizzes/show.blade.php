<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $quiz->title }}</title>
</head>

<body>
    <h1>{{ $quiz->title }}</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <p>{{ $quiz->description }}</p>

    <div>
        <a href="{{ route('quizzes.edit', $quiz) }}">Edit</a>

        <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}" style="display:inline;" onsubmit="return confirm('Hapus kuis ini?')">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </div>

    <hr>

    @if ($quiz->questions->isNotEmpty())
        @if ($activeRoom)
            <p>
                Room aktif saat ini: <strong>{{ $activeRoom->code }}</strong>
                (Status: <strong>{{ $activeRoom->status }}</strong>)
            </p>

            <a href="{{ route('rooms.lobby', $activeRoom->code) }}">Masuk Lobby Room Sekarang</a>

            <form method="POST" action="{{ route('rooms.store') }}" style="display:inline;">
                @csrf
                <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                <button type="submit">Buat Kode Baru</button>
            </form>
        @else
            <form method="POST" action="{{ route('rooms.store') }}">
                @csrf
                <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                <button type="submit">Buat Room & Generate Kode</button>
            </form>
        @endif
    @else
        <p>Tambahkan minimal 1 soal terlebih dahulu untuk membuat room dan generate kode.</p>
    @endif

    <h2>Soal ({{ $quiz->questions->count() }})</h2>

    <div>
        <a href="{{ route('quizzes.questions.create', $quiz) }}">+ Tambah Soal</a>
        <a href="{{ route('quizzes.questions.index', $quiz) }}">Kelola Daftar Soal</a>
    </div>

    @if ($quiz->questions->isEmpty())
        <p>Belum ada soal pada kuis ini.</p>
    @else
        <ol>
            @foreach ($quiz->questions as $question)
                <li>
                    <strong>{{ $question->question_text }}</strong>
                    @if ($question->time_limit)
                        <span>({{ $question->time_limit }} detik)</span>
                    @endif

                    @if ($question->relationLoaded('options') && $question->options->isNotEmpty())
                        <ul>
                            @foreach ($question->options as $option)
                                <li>
                                    {{ $option->option_text }}
                                    @if ($option->is_correct)
                                        <strong>[Benar]</strong>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div>
                        <a href="{{ route('questions.edit', $question) }}">Edit</a>
                        <form method="POST" action="{{ route('questions.destroy', $question) }}" style="display:inline;" onsubmit="return confirm('Hapus soal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif

    <p>
        <a href="{{ route('quizzes.index') }}">Kembali ke daftar</a>
    </p>
</body>

</html>