<?php
    $pageTitle = 'Kuis interaktif untuk kelas dan komunitas';
    $activeNav = 'home';
?>      
@include('partials.navbar_dashboard');

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | QuizHoodie</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }}</p>
</body>
</html>