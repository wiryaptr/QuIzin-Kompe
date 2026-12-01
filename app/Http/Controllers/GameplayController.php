<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Participant;
use App\Models\Question;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class GameplayController extends Controller
{
    public function questions(Request $request, string $code)
    {
        $room = Room::with(['quiz.questions.options'])
            ->where('code', strtoupper(trim($code)))
            ->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Room tidak ditemukan.');
        }

        if ($room->status === 'waiting') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Permainan belum dimulai.',
                ], 422);
            }

            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Permainan belum dimulai oleh host.');
        }

        if ($room->status === 'finished') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Permainan sudah berakhir.',
                ], 422);
            }

            $pidQuery = $request->query('pid');
            return redirect()->route(
                'rooms.leaderboard',
                $pidQuery ? ['code' => $room->code, 'pid' => $pidQuery] : ['code' => $room->code]
            );
        }

        $participantId = $request->query('pid') ?? $request->session()->get('participant_id');
        $participant = $participantId
            ? Participant::where('id', (int) $participantId)->where('room_id', $room->id)->first()
            : null;

        $questions = ($room->quiz?->questions ?? collect())->sortBy('id')->values();
        $participantSeed = crc32($room->code . ':participant:' . ($participant?->id ?? 0));

        // Acak urutan soal secara deterministik per peserta (tidak berubah saat reload)
        $shuffledQuestions = $this->seededShuffle($questions, $participantSeed);

        $formattedQuestions = $shuffledQuestions->map(function ($question, $qIndex) use ($participantSeed) {
            $options = $question->options->sortBy('id')->values();
            $optSeed = crc32($participantSeed . ':q:' . (int) $question->id . ':' . $qIndex);
            $shuffledOptions = $this->seededShuffle($options, $optSeed);

            $mappedOptions = $shuffledOptions->map(function ($option) {
                return [
                    'id' => $option->id,
                    'option_text' => $option->option_text ?? $option->text ?? $option->label ?? null,
                ];
            });

            return [
                'id' => $question->id,
                'question_text' => $question->question_text ?? $question->prompt ?? $question->text ?? null,
                'time_limit' => $question->time_limit ?? 30,
                'base_points' => $question->points ?? 100,
                'options' => $mappedOptions,
            ];
        })->values();

        if ($request->wantsJson()) {
            $answeredIdsJson = $participant
                ? Answer::where('participant_id', $participant->id)->pluck('question_id')->map(fn($id) => (int) $id)->toArray()
                : [];

            $remainingJson = $formattedQuestions->reject(function ($q) use ($answeredIdsJson) {
                return in_array((int) $q['id'], $answeredIdsJson, true);
            })->values();

            $totalCount = $formattedQuestions->count();
            $answeredCountJson = count($answeredIdsJson);
            $nextQuestion = $remainingJson->first();
            $isCompleted = $participant && $totalCount > 0 && ! $nextQuestion;

            return response()->json([
                'data' => [
                    'room_code' => $room->code,
                    'status' => $room->status,
                    'participant' => $participant ? [
                        'id' => $participant->id,
                        'nickname' => $participant->nickname,
                        'total_score' => (int) $participant->total_score,
                    ] : null,
                    'total_questions' => $totalCount,
                    'answered_count' => $answeredCountJson,
                    'is_completed' => $isCompleted,
                    'leaderboard_url' => $participant
                        ? route('rooms.leaderboard', ['code' => $room->code, 'pid' => $participant->id])
                        : route('rooms.leaderboard', ['code' => $room->code]),
                    'current_question' => $nextQuestion,
                    'questions' => $formattedQuestions,
                ],
            ]);
        }

        $answeredQuestionIds = $participant
            ? Answer::where('participant_id', $participant->id)->pluck('question_id')->toArray()
            : [];

        $remainingQuestions = $formattedQuestions->reject(function ($q) use ($answeredQuestionIds) {
            return in_array($q['id'], $answeredQuestionIds, true);
        })->values();

        $currentQuestion = $remainingQuestions->first();
        $totalQuestions = $formattedQuestions->count();
        $answeredCount = count($answeredQuestionIds);

        if ($participant && $totalQuestions > 0 && ! $currentQuestion) {
            return redirect()->route('rooms.leaderboard', [
                'code' => $room->code,
                'pid' => $participant->id,
            ]);
        }

        return view('rooms.play', [
            'room' => $room,
            'currentQuestion' => $currentQuestion,
            'totalQuestions' => $totalQuestions,
            'answeredCount' => $answeredCount,
            'participant' => $participant,
        ]);
    }

    /**
     * Memeriksa jawaban, menghitung skor di server, menyimpan ke answers,
     * dan memperbarui total_score peserta.
     */
    public function submitAnswer(Request $request, string $code)
    {
        $participantIdInput = $request->input('participant_id') ?? $request->session()->get('participant_id');
        $request->merge(['participant_id' => $participantIdInput]);

        $validated = $request->validate([
            'participant_id' => ['required', 'integer', 'exists:participants,id'],
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'option_id' => ['required', 'integer', 'exists:options,id'],
            'response_time_ms' => ['nullable', 'integer', 'min:0', 'max:600000'],
        ]);

        $room = Room::where('code', strtoupper(trim($code)))->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Room tidak ditemukan.');
        }

        if ($room->status !== 'active') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak dalam status aktif.',
                ], 422);
            }

            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Room tidak dalam status aktif.');
        }

        $participant = Participant::where('id', (int) $validated['participant_id'])
            ->where('room_id', $room->id)
            ->first();

        if (! $participant) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Peserta tidak terdaftar di room ini.',
                ], 404);
            }

            return back()->with('error', 'Peserta tidak terdaftar di room ini.');
        }

        $question = Question::with('options')->find($validated['question_id']);

        if (! $question || ($room->quiz_id && (int) $question->quiz_id !== (int) $room->quiz_id)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Soal tidak ditemukan atau tidak sesuai dengan kuis room ini.',
                ], 404);
            }

            return back()->with('error', 'Soal tidak ditemukan pada kuis ini.');
        }

        $alreadyAnswered = Answer::where('participant_id', $participant->id)
            ->where('question_id', $question->id)
            ->exists();

        if ($alreadyAnswered) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Soal ini sudah pernah dijawab oleh peserta.',
                ], 422);
            }

            return redirect()->route('rooms.questions', [
                'code' => $room->code,
                'pid' => $participant->id,
            ])->with('error', 'Soal ini sudah pernah dijawab.');
        }

        $selectedOption = $question->options->firstWhere('id', $validated['option_id']);

        if (! $selectedOption) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Opsi jawaban tidak sesuai dengan soal yang dipilih.',
                ], 422);
            }

            return back()->with('error', 'Opsi jawaban tidak sesuai dengan soal.');
        }

        $isCorrect = (bool) ($selectedOption->is_correct ?? false);
        $responseTimeMs = (int) ($validated['response_time_ms'] ?? 0);
        $timeLimitMs = (int) (($question->time_limit ?? 30) * 1000);
        $basePoints = (int) ($question->points ?? 100);

        $earnedPoints = 0;
        if ($isCorrect) {
            $clampedTimeMs = min(max($responseTimeMs, 0), max($timeLimitMs, 1));
            $speedRatio = max(0, 1 - ($clampedTimeMs / max($timeLimitMs, 1)));
            $bonusPoints = (int) round($basePoints * 0.5 * $speedRatio);
            $earnedPoints = $basePoints + $bonusPoints;
        }

        $result = DB::transaction(function () use (
            $participant,
            $question,
            $selectedOption,
            $isCorrect,
            $earnedPoints,
            $responseTimeMs
        ) {
            $answer = Answer::create([
                'participant_id' => $participant->id,
                'question_id' => $question->id,
                'option_id' => $selectedOption->id,
                'is_correct' => $isCorrect,
                'points' => $earnedPoints,
                'response_time_ms' => $responseTimeMs,
            ]);

            if ($earnedPoints > 0) {
                $participant->increment('total_score', $earnedPoints);
            }

            return [
                'answer' => $answer,
                'participant' => $participant->fresh(),
            ];
        });

        $feedbackMessage = $isCorrect
            ? "Jawaban benar! +{$earnedPoints} poin."
            : 'Jawaban kurang tepat. (0 poin)';

        if ($request->wantsJson()) {
            $totalQuestions = $room->quiz?->questions()->count() ?? 0;
            $answeredCount = Answer::where('participant_id', $participant->id)->count();
            $isCompleted = $totalQuestions > 0 && $answeredCount >= $totalQuestions;

            return response()->json([
                'message' => $feedbackMessage,
                'data' => [
                    'is_correct' => $isCorrect,
                    'points_earned' => $earnedPoints,
                    'total_score' => (int) $result['participant']->total_score,
                    'answered_count' => $answeredCount,
                    'total_questions' => $totalQuestions,
                    'is_completed' => $isCompleted,
                    'leaderboard_url' => route('rooms.leaderboard', [
                        'code' => $room->code,
                        'pid' => $participant->id,
                    ]),
                    'answer' => $result['answer'],
                ],
            ], 201);
        }

        return redirect()->route('rooms.questions', [
            'code' => $room->code,
            'pid' => $participant->id,
        ])->with($isCorrect ? 'success' : 'error', $feedbackMessage);
    }

    /**
     * Mengacak koleksi secara deterministik menggunakan seed integer (Fisher-Yates).
     */

    private function seededShuffle(Collection $collection, int $seed): Collection
    {
        $items = $collection->values()->all();
        $count = count($items);
        $state = ($seed & 0x7fffffff) ?: 1;

        for ($i = $count - 1; $i > 0; $i--) {
            $state = (1103515245 * $state + 12345) & 0x7fffffff;
            $j = $state % ($i + 1);
            $tmp = $items[$i];
            $items[$i] = $items[$j];
            $items[$j] = $tmp;
        }

        return collect($items)->values();
    }
}
