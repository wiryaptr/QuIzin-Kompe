<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Nama - Room {{ $room->code }} | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nickname.css') }}">
</head>

<body>
    @include('partials.navbar_welcome')

    <main class="qk-stage">
        <div class="qk-card-scene">
            <div class="qk-paper-back" aria-hidden="true"></div>
            <div class="qk-paper-mid" aria-hidden="true"></div>

            <div class="qk-brown-card">
                <h1 class="qk-card-title">Buat Nama</h1>
                <p class="qk-card-sub">Buat nama sesuai yang kamu inginkan (Room {{ $room->code }})</p>

                @if (session('error'))
                    <div class="alert alert-danger py-2 px-3 mb-3 small" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 mb-3 small" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('rooms.nickname.store', $room->code) }}" autocomplete="off">
                    @csrf

                    <div class="qk-input-group">
                        <label for="nickname" class="qk-tag-label">Nama Kamu</label>
                        <input
                            type="text"
                            id="nickname"
                            name="nickname"
                            value="{{ old('nickname', $defaultNickname ?? '') }}"
                            minlength="2"
                            maxlength="30"
                            class="qk-name-input"
                            placeholder="Masukkan nama..."
                            required
                            autofocus
                        >
                    </div>

                    <div class="qk-btn-stack">
                        <div class="qk-btn-back-sheet" aria-hidden="true"></div>
                        <button type="submit" class="qk-submit-orange">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>