@php
    $resolvedQuiz = $quiz ?? $question->quiz ?? \App\Models\Quiz::findOrFail($question->quiz_id);
@endphp

@include('quizzes.show', [
    'quiz' => $resolvedQuiz,
    'autoOpenModal' => 'edit',
    'editQuestion' => $question,
])