<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Isi Username - Room {{ $room->code }}</title>
</head>

<body>
    <h1>Isi Username</h1>
    <p>Kode Room: <strong>{{ $room->code }}</strong></p>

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

    <form method="POST" action="{{ route('rooms.nickname.store', $room->code) }}">
        @csrf
        <div>
            <label for="nickname">Username</label>
            <input type="text" id="nickname" name="nickname"
                value="{{ old('nickname', $defaultNickname) }}"
                minlength="2" maxlength="30" required autofocus>
        </div>

        <button type="submit">Lanjut ke Lobby</button>
    </form>
</body>

</html>