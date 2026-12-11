<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\GeminiQuizGenerator;
use App\Models\Quiz;
use RuntimeException;

class QuizAIGenerateController extends Controller
{
    public function __invoke(Request $request, Quiz $quiz, GeminiQuizGenerator $generator)
    {
        abort_if($quiz->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'topic'      => ['required', 'string', 'min:3', 'max:200'],
            'count'      => ['required', 'integer', 'min:1', 'max:10'],
            'time_limit' => ['nullable', 'integer', 'min:5', 'max:300'],
        ]);

        try {
            $items = $generator->generate($data['topic'], $data['count']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['topic' => $e->getMessage()]);
        }

        $timeLimit = $data['time_limit'] ?? 20;

        DB::transaction(function () use ($quiz, $items, $timeLimit) {
            foreach ($items as $item) {
                $question = $quiz->questions()->create([
                    'question_text' => $item['question'],
                    'time_limit'    => $timeLimit,
                ]);

                foreach ($item['options'] as $i => $text) {
                    $question->options()->create([
                        'option_text' => $text,
                        'is_correct'  => $i === $item['correct_index'],
                    ]);
                }
            }
        });

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', count($items) . ' soal dibuat dengan AI. Periksa dulu sebelum dipakai.');
    }
}
