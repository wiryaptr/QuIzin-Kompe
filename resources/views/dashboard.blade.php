<?php
    $pageTitle = 'Kuis interaktif untuk kelas dan komunitas';
    $activeNav = 'home';
?>      
@include('partials.navbar_dashboard')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | QuizHoodie</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }}</p>

    @forelse ($quizzes as $quiz)
        <div>
            <strong>{{ $quiz->title }}</strong>
            <span>{{ $quiz->questions_count }} Soal</span>
            <span>{{ $quiz->created_at->translatedFormat('j F Y') }}</span>
            <span>Oleh {{ $quiz->user->name }}</span>
        </div>
    @empty
        <p>Belum ada kuis yang dibuat.</p>
    @endforelse

    {{ $quizzes->links() }}
</body>
</html>