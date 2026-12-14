<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->input('q', ''));

        $quizzes = Quiz::query()
            ->with('user')
            ->withCount('questions')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('title', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard', compact('quizzes', 'keyword'));
    }

    public function searchQuizzes(Request $request)
    {
        $keyword = trim((string) $request->input('q', ''));

        if (mb_strlen($keyword) < 2) {
            return response()->json(['results' => []]);
        }

        $results = Quiz::query()
            ->with('user:id,name')
            ->withCount('questions')
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'like', "%{$keyword}%");
            })
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn ($quiz) => [
                'id'              => $quiz->id,
                'title'           => $quiz->title,
                'questions_count' => $quiz->questions_count,
                'creator'         => $quiz->user?->name,
                'url'             => url("/quizzes/{$quiz->id}"), // Sesuaikan dengan route detail quizz Anda
            ]);

        return response()->json(['results' => $results]);
    }
}