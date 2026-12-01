<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukkan Kode Room | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nickname.css') }}">
</head>

<body>
    <main class="qk-stage">
        <div class="qk-card-scene">
            <div class="qk-paper-back" aria-hidden="true"></div>
            <div class="qk-paper-mid" aria-hidden="true"></div>

            <section class="qk-brown-card" aria-labelledby="joinCodeTitle">
                <h1 id="joinCodeTitle" class="qk-card-title">Gabung ke Room</h1>
                <p class="qk-card-sub">Masukkan kode room yang dibagikan oleh host untuk masuk ke lobby.</p>

                @if (session('error'))
                    <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ $formAction ?? url('/rooms/join') }}" autocomplete="off">
                    @csrf

                    <div class="qk-input-group">
                        <label for="roomCodeInput" class="qk-tag-label">Kode Room</label>
                        <input
                            id="roomCodeInput"
                            type="text"
                            name="code"
                            value="{{ old('code') }}"
                            class="qk-name-input text-uppercase"
                            placeholder="Contoh: MSU05U"
                            maxlength="12"
                            required
                            autofocus
                        >
                    </div>

                    <div class="qk-btn-stack">
                        <div class="qk-btn-back-sheet" aria-hidden="true"></div>
                        <button type="submit" class="qk-submit-orange">Masuk</button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>