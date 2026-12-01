<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Nama - Room {{ $room->code }} | Quizin Kompe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nickname.css') }}">
    <style>
        :root {
            --dl-orange: #DD6638;
            --dl-broadway: #60CDE3;
            --dl-york: #FFE14D;
            --dl-black: #070707;
            --dl-ivory: #F7E9D5;
            --dl-paradox: #8A396B;
            --dl-paper: #D4B47E;
            --dl-paper-2: #B88756;
            --dl-paper-w: #E6E9F0;
            --qik-card-brown: #5C3104;
            --font-jost: 'Jost', 'DM Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --font-valve-oracle: 'Valve Oracle', 'Bricolage Grotesque', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --font-valve-pulp: 'Valve Pulp', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            margin: 0;
            background-color: var(--dl-paper);
            font-family: var(--font-jost);
            color: var(--dl-ivory);
            overflow-x: clip;
        }

        /* Background panggung kertas hangat selaras dengan .qik-paper / .qik-paper-2 di app.css */
        .qk-stage {
            position: relative;
            min-height: calc(100vh - 90px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
            background:
                radial-gradient(circle at 18% 22%, rgba(247, 233, 213, 0.34), transparent 45%),
                radial-gradient(circle at 82% 78%, rgba(184, 135, 86, 0.32), transparent 48%),
                repeating-linear-gradient(
                    -35deg,
                    rgba(255, 255, 255, 0.03) 0px,
                    rgba(255, 255, 255, 0.03) 2px,
                    transparent 2px,
                    transparent 10px
                ),
                var(--dl-paper);
            overflow-x: clip;
        }

        /* Aksentuasi potongan kertas dekoratif halus di sudut latar */
        .qk-stage::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            top: 2.5rem;
            left: -4rem;
            background: var(--dl-paper-2);
            opacity: 0.45;
            transform: rotate(-14deg);
            box-shadow: 6px 8px 0 rgba(0, 0, 0, 0.12);
            pointer-events: none;
        }

        .qk-stage::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 190px;
            bottom: 2rem;
            right: -4.5rem;
            background: var(--dl-paper-w);
            opacity: 0.42;
            transform: rotate(9deg);
            box-shadow: -6px 8px 0 rgba(0, 0, 0, 0.12);
            pointer-events: none;
        }

        .qk-card-scene {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 660px;
            margin: 0 auto;
            padding: 1.5rem 1rem 2rem;
        }

        .qk-paper-back {
            position: absolute;
            inset: 0.6rem 1.2rem 1.4rem 0.6rem;
            background: var(--dl-paper-2);
            transform: rotate(-5.5deg) translate(-18px, 6px);
            box-shadow: 8px 10px 0 rgba(0, 0, 0, 0.22);
            z-index: 1;
            pointer-events: none;
        }

        .qk-paper-mid {
            position: absolute;
            inset: 0.4rem 0.4rem 1.1rem 1.2rem;
            background: #E8CA9B;
            transform: rotate(3.2deg) translate(12px, -6px);
            box-shadow: 6px 8px 0 rgba(0, 0, 0, 0.18);
            z-index: 2;
            pointer-events: none;
        }

        .qk-brown-card {
            position: relative;
            z-index: 3;
            background:
                radial-gradient(circle at 20% 25%, rgba(255, 210, 140, 0.06), transparent 45%),
                var(--qik-card-brown);
            padding: 2.3rem 3.4rem 2.5rem;
            transform: rotate(1.5deg);
            box-shadow: 10px 12px 0 rgba(0, 0, 0, 0.28);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .qk-card-scene:focus-within .qk-brown-card {
            transform: rotate(0.3deg) translateY(-2px);
        }

        .qk-card-title {
            margin: 0;
            font-family: var(--font-jost);
            font-weight: 700;
            font-size: 1.55rem;
            color: var(--dl-ivory);
            line-height: 1.2;
        }

        .qk-card-sub {
            margin: 0.2rem 0 1.35rem;
            font-family: var(--font-jost);
            font-size: 0.85rem;
            color: rgba(247, 233, 213, 0.82);
        }

        .qk-input-group {
            position: relative;
            margin-top: 0.6rem;
        }

        .qk-tag-label {
            position: relative;
            z-index: 2;
            display: inline-block;
            background: var(--dl-paradox);
            color: #fff;
            font-family: var(--font-jost);
            font-weight: 700;
            font-size: 0.86rem;
            padding: 0.22rem 0.75rem;
            transform: rotate(-3.5deg) translate(-12px, 10px);
            box-shadow: 3px 4px 0 rgba(0, 0, 0, 0.35);
            cursor: pointer;
        }

        .qk-name-input {
            display: block;
            width: 100%;
            height: 4.5rem;
            padding: 0.75rem 1rem 0.45rem;
            border: 0;
            border-radius: 0;
            background: var(--dl-paper-w);
            color: var(--dl-black);
            font-family: var(--font-jost);
            font-size: 1.2rem;
            font-weight: 600;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.12);
            transition: box-shadow 0.18s ease, transform 0.18s ease;
        }

        .qk-name-input:focus {
            outline: 3px solid var(--dl-york);
            outline-offset: 2px;
            transform: translateY(-1px);
        }

        .qk-btn-stack {
            position: relative;
            margin-top: 1.75rem;
        }

        .qk-btn-back-sheet {
            position: absolute;
            inset: -4px 10px 4px 10px;
            background: #EAD2AC;
            transform: rotate(-2.5deg);
            z-index: 1;
            pointer-events: none;
        }

        .qk-submit-orange {
            position: relative;
            z-index: 2;
            display: block;
            width: 100%;
            padding: 0.85rem 1.5rem;
            background: var(--dl-orange);
            color: var(--dl-ivory);
            border: 0;
            border-radius: 0;
            font-family: var(--font-valve-pulp);
            font-weight: 700;
            font-size: 1.65rem;
            line-height: 1.1;
            letter-spacing: 0.02em;
            cursor: pointer;
            box-shadow: 4px 5px 0 rgba(0, 0, 0, 0.32);
            transition: transform 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .qk-submit-orange:hover {
            background: var(--dl-ivory);
            color: var(--dl-orange);
            transform: translateY(-2px);
        }

        .qk-submit-orange:active {
            transform: translateY(1px);
        }

        @media (max-width: 767.98px) {
            .qk-stage::before,
            .qk-stage::after {
                width: 150px;
                height: 150px;
            }

            .qk-brown-card {
                padding: 1.8rem 1.35rem 2rem;
                transform: rotate(0.6deg);
            }

            .qk-tag-label {
                transform: rotate(-2.5deg) translate(-4px, 8px);
            }

            .qk-name-input {
                height: 3.8rem;
                font-size: 1.05rem;
            }
        }
    </style>
</head>

<body>
    @include('partials.header')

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