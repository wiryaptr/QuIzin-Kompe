<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaderboardController extends Controller
{
    private function participantPalettes(): array
    {
        return [
            ['bg' => '#DD6638', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
            ['bg' => '#954E7A', 'fg' => '#ffffff', 'rot' => '1.2deg'],
            ['bg' => '#EC963F', 'fg' => '#070707', 'rot' => '-0.8deg'],
            ['bg' => '#2193AE', 'fg' => '#ffffff', 'rot' => '1.4deg'],
            ['bg' => '#60CDE3', 'fg' => '#070707', 'rot' => '1deg'],
            ['bg' => '#74B01C', 'fg' => '#ffffff', 'rot' => '-1.3deg'],
            ['bg' => '#088A5C', 'fg' => '#ffffff', 'rot' => '0.9deg'],
            ['bg' => '#FF472E', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
            ['bg' => '#FFE14D', 'fg' => '#070707', 'rot' => '1.1deg'],
            ['bg' => '#C288F0', 'fg' => '#070707', 'rot' => '-0.9deg'],
            ['bg' => '#466A9C', 'fg' => '#ffffff', 'rot' => '1.2deg'],
            ['bg' => '#97DA79', 'fg' => '#070707', 'rot' => '-1deg'],
            ['bg' => '#E04F8B', 'fg' => '#ffffff', 'rot' => '1.1deg'],
            ['bg' => '#2BB673', 'fg' => '#070707', 'rot' => '-1.2deg'],
            ['bg' => '#F2B84B', 'fg' => '#070707', 'rot' => '0.8deg'],
            ['bg' => '#5C5CE6', 'fg' => '#ffffff', 'rot' => '-1.3deg'],
            ['bg' => '#FF8A5B', 'fg' => '#070707', 'rot' => '1deg'],
            ['bg' => '#147D8C', 'fg' => '#ffffff', 'rot' => '-0.9deg'],
            ['bg' => '#B8D948', 'fg' => '#070707', 'rot' => '1.2deg'],
            ['bg' => '#A855F7', 'fg' => '#ffffff', 'rot' => '-1.1deg'],
        ];
    }

    private function buildParticipantThemeMap(string $roomCode, $participants): array
    {
        $palettes = $this->participantPalettes();
        $paletteCount = count($palettes);
        $roomSeed = sprintf('%u', crc32((string) $roomCode));
        $seedInt = (int) $roomSeed;

        $sortedById = collect($participants)
            ->sortBy(fn($p) => (int) data_get($p, 'id', 0))
            ->values();

        $map = [];
        foreach ($sortedById as $idx => $p) {
            $pid = (int) data_get($p, 'id', 0);
            if ($pid > 0) {
                $paletteIdx = ($seedInt + $idx) % $paletteCount;
                $map[$pid] = $palettes[$paletteIdx];
            }
        }

        return $map;
    }

    private function resolveParticipantTheme($participant, array $themeMap): array
    {
        $palettes = $this->participantPalettes();
        $paletteCount = count($palettes);
        $pid = (int) data_get($participant, 'id', 0);

        if ($pid > 0 && isset($themeMap[$pid])) {
            return $themeMap[$pid];
        }

        $nick = (string) data_get($participant, 'nickname', '');
        $seedKey = $nick !== '' ? $nick : (string) $pid;
        $fallbackIdx = ((int) sprintf('%u', crc32($seedKey))) % $paletteCount;

        return $palettes[$fallbackIdx];
    }

    public function roomLeaderboard(Request $request, string $code)
    {
        $room = Room::with([
            'quiz:id,title',
            'quiz.questions' => function ($q) {
                $q->with('options');
            },
            'participants.answers',
        ])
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

        if ($room->status === 'waiting' && ! $request->wantsJson()) {
            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Permainan belum dimulai.');
        }

        $questions = $room->quiz?->questions?->values() ?? collect();
        $totalQuestions = $questions->count();

        $allRoomAnswers = $room->participants
            ? $room->participants->flatMap(fn($p) => $p->answers ?? collect())
            : collect();

        $themeMap = $this->buildParticipantThemeMap($room->code, $room->participants ?? collect());

        $leaderboard = Participant::where('room_id', $room->id)
            ->withSum('answers as total_response_time_ms', 'response_time_ms')
            ->withCount([
                'answers as correct_answers_count' => function ($query) {
                    $query->where('is_correct', true);
                },
                'answers as answered_questions_count',
            ])
            ->orderByDesc('total_score')
            ->orderBy('total_response_time_ms')
            ->orderBy('created_at')
            ->get()
            ->values()
            ->map(function ($participant, $index) use ($totalQuestions, $themeMap) {
                $theme = $this->resolveParticipantTheme($participant, $themeMap);

                return [
                    'rank' => $index + 1,
                    'participant_id' => (int) $participant->id,
                    'user_id' => $participant->user_id,
                    'nickname' => $participant->nickname,
                    'total_score' => (int) $participant->total_score,
                    'correct_answers' => (int) ($participant->correct_answers_count ?? 0),
                    'answered_questions' => (int) ($participant->answered_questions_count ?? 0),
                    'total_questions' => $totalQuestions,
                    'total_response_time_ms' => (int) ($participant->total_response_time_ms ?? 0),
                    'color_bg' => $theme['bg'],
                    'color_fg' => $theme['fg'],
                    'color_rot' => $theme['rot'],
                ];
            });

        $requestedPid = $request->query('pid') ?? $request->session()->get('participant_id');
        $currentParticipantId = $requestedPid ? (int) $requestedPid : null;

        $isHost = Auth::check() && (int) Auth::id() === (int) $room->host_id;

        $extractOptionText = function ($opt): string {
            if (! $opt) return 'Opsi';
            foreach (['option_text', 'text', 'label', 'title', 'content'] as $attr) {
                $val = data_get($opt, $attr);
                if (is_string($val) && trim($val) !== '') {
                    return $val;
                }
            }
            return 'Opsi #' . data_get($opt, 'id', '');
        };

        $isOptionCorrect = function ($opt): bool {
            if (! $opt) return false;
            foreach (['is_correct', 'correct', 'is_answer', 'is_right'] as $attr) {
                $val = data_get($opt, $attr);
                if (! is_null($val)) {
                    return (bool) $val;
                }
            }
            return false;
        };

        $questionAnalytics = $isHost
            ? $questions->map(function ($question, $qIdx) use ($allRoomAnswers, $extractOptionText, $isOptionCorrect) {
                $qId = (int) data_get($question, 'id', 0);
                $qText = (string) (
                    data_get($question, 'question_text')
                    ?? data_get($question, 'prompt')
                    ?? data_get($question, 'text')
                    ?? 'Soal tanpa teks'
                );

                $qAnswers = $allRoomAnswers->filter(fn($ans) => (int) data_get($ans, 'question_id', 0) === $qId);
                $correctCount = $qAnswers->filter(fn($ans) => (bool) data_get($ans, 'is_correct', false))->count();
                $totalAnswered = $qAnswers->count();
                $wrongCount = max(0, $totalAnswered - $correctCount);
                $accuracyPct = $totalAnswered > 0 ? (int) round(($correctCount / $totalAnswered) * 100) : 0;

                $options = collect(data_get($question, 'options', []))->values();
                $correctOptionLabels = [];

                $optionBreakdown = $options->map(function ($opt, $oIdx) use ($qAnswers, $totalAnswered, $extractOptionText, $isOptionCorrect, &$correctOptionLabels) {
                    $optId = (int) data_get($opt, 'id', 0);
                    $letter = chr(65 + ($oIdx % 26));
                    $labelText = $extractOptionText($opt);
                    $isCorrectOpt = $isOptionCorrect($opt);

                    if ($isCorrectOpt) {
                        $correctOptionLabels[] = $letter . '. ' . $labelText;
                    }

                    $pickedCount = $qAnswers->filter(function ($ans) use ($optId) {
                        $ansOptId = (int) (
                            data_get($ans, 'option_id')
                            ?? data_get($ans, 'question_option_id')
                            ?? data_get($ans, 'answer_option_id')
                            ?? 0
                        );
                        return $ansOptId > 0 && $ansOptId === $optId;
                    })->count();

                    $pickedPct = $totalAnswered > 0 ? (int) round(($pickedCount / $totalAnswered) * 100) : 0;

                    return [
                        'option_id' => $optId,
                        'letter' => $letter,
                        'text' => $labelText,
                        'is_correct' => $isCorrectOpt,
                        'picked_count' => $pickedCount,
                        'picked_pct' => $pickedPct,
                    ];
                })->values();

                return [
                    'question_id' => $qId,
                    'number' => $qIdx + 1,
                    'question_text' => $qText,
                    'correct_count' => $correctCount,
                    'wrong_count' => $wrongCount,
                    'total_answered' => $totalAnswered,
                    'accuracy_pct' => $accuracyPct,
                    'correct_answers_summary' => implode(', ', $correctOptionLabels),
                    'options' => $optionBreakdown,
                ];
            })->values()
            : collect();

        $participantHistory = collect();
        if ($currentParticipantId) {
            $participantModel = $room->participants?->firstWhere('id', $currentParticipantId)
                ?? Participant::with('answers')->where('room_id', $room->id)->find($currentParticipantId);

            if ($participantModel) {
                $pAnswers = collect($participantModel->answers ?? []);

                $participantHistory = $questions->map(function ($question, $qIdx) use ($pAnswers, $extractOptionText, $isOptionCorrect) {
                    $qId = (int) data_get($question, 'id', 0);
                    $qText = (string) (
                        data_get($question, 'question_text')
                        ?? data_get($question, 'prompt')
                        ?? data_get($question, 'text')
                        ?? 'Soal tanpa teks'
                    );

                    $ans = $pAnswers->first(fn($a) => (int) data_get($a, 'question_id', 0) === $qId);
                    $options = collect(data_get($question, 'options', []))->values();

                    $optionMapById = [];
                    $correctLabels = [];

                    foreach ($options as $oIdx => $opt) {
                        $optId = (int) data_get($opt, 'id', 0);
                        $letter = chr(65 + ($oIdx % 26));
                        $labelText = $extractOptionText($opt);
                        $formatted = $letter . '. ' . $labelText;

                        if ($optId > 0) {
                            $optionMapById[$optId] = $formatted;
                        }
                        if ($isOptionCorrect($opt)) {
                            $correctLabels[] = $formatted;
                        }
                    }

                    $chosenOptId = (int) (
                        data_get($ans, 'option_id')
                        ?? data_get($ans, 'question_option_id')
                        ?? data_get($ans, 'answer_option_id')
                        ?? 0
                    );

                    $chosenText = $chosenOptId > 0 && isset($optionMapById[$chosenOptId])
                        ? $optionMapById[$chosenOptId]
                        : (string) (data_get($ans, 'selected_text') ?? data_get($ans, 'answer_text') ?? '—');

                    $isCorrect = $ans ? (bool) data_get($ans, 'is_correct', false) : false;

                    return [
                        'question_id' => $qId,
                        'number' => $qIdx + 1,
                        'question_text' => $qText,
                        'is_correct' => $isCorrect,
                        'chosen_answer' => $chosenText,
                        'correct_answer' => implode(', ', $correctLabels),
                        'points_earned' => (int) (data_get($ans, 'points_earned') ?? data_get($ans, 'points') ?? 0),
                    ];
                })->values();
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'data' => [
                    'room' => [
                        'id' => $room->id,
                        'code' => $room->code,
                        'status' => $room->status,
                        'quiz_title' => $room->quiz?->title,
                    ],
                    'total_questions' => $totalQuestions,
                    'current_participant_id' => $currentParticipantId,
                    'is_host' => $isHost,
                    'leaderboard' => $leaderboard,
                    'question_analytics' => $questionAnalytics,
                    'participant_history' => $participantHistory,
                ],
            ]);
        }

        return view('rooms.leaderboard', [
            'room' => $room,
            'leaderboard' => $leaderboard,
            'totalQuestions' => $totalQuestions,
            'currentParticipantId' => $currentParticipantId,
            'isHost' => $isHost,
            'questionAnalytics' => $questionAnalytics,
            'participantHistory' => $participantHistory,
        ]);
    }

    public function userHistory(Request $request, ?int $userId = null): JsonResponse
    {
        $targetUserId = $request->user()?->id ?? $userId;

        if (! $targetUserId) {
            return response()->json([
                'message' => 'User belum login atau user_id tidak diberikan.',
            ], 401);
        }

        $histories = Participant::where('user_id', $targetUserId)
            ->with(['room.quiz:id,title,description'])
            ->withCount([
                'answers as correct_answers_count' => function ($query) {
                    $query->where('is_correct', true);
                },
                'answers as answered_questions_count',
            ])
            ->latest('created_at')
            ->get()
            ->map(function ($participant) {
                return [
                    'participant_id' => $participant->id,
                    'nickname' => $participant->nickname,
                    'total_score' => (int) $participant->total_score,
                    'correct_answers' => (int) ($participant->correct_answers_count ?? 0),
                    'answered_questions' => (int) ($participant->answered_questions_count ?? 0),
                    'played_at' => $participant->created_at,
                    'room' => [
                        'id' => $participant->room?->id,
                        'code' => $participant->room?->code,
                        'status' => $participant->room?->status,
                        'quiz_title' => $participant->room?->quiz?->title,
                    ],
                ];
            });

        return response()->json([
            'data' => [
                'user_id' => (int) $targetUserId,
                'total_games_played' => $histories->count(),
                'histories' => $histories,
            ],
        ]);
    }

    public function historyPage(Request $request)
    {
        $user = $request->user();

        $histories = Participant::where('user_id', $user->id)
            ->with(['room.quiz:id,title,description'])
            ->withCount([
                'answers as correct_answers_count' => function ($query) {
                    $query->where('is_correct', true);
                },
                'answers as answered_questions_count',
            ])
            ->latest('created_at')
            ->get();

        $totalGames = $histories->count();
        $totalScore = (int) $histories->sum('total_score');
        $totalCorrect = (int) $histories->sum('correct_answers_count');
        $totalAnswered = (int) $histories->sum('answered_questions_count');
        $accuracyPct = $totalAnswered > 0 ? (int) round(($totalCorrect / $totalAnswered) * 100) : 0;

        return view('reports.index', [
            'histories' => $histories,
            'totalGames' => $totalGames,
            'totalScore' => $totalScore,
            'totalCorrect' => $totalCorrect,
            'totalAnswered' => $totalAnswered,
            'accuracyPct' => $accuracyPct,
        ]);
    }
}
