<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    /**
     * Membuat room baru dengan kode unik dan status awal 'waiting'.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => ['required', 'integer', 'exists:quizzes,id'],
            'host_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $hostId = $validated['host_id'] ?? $request->user()?->id;

        if (! $hostId) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'host_id wajib diisi atau pengguna harus login.',
                ], 422);
            }

            return back()->with('error', 'Pengguna harus login untuk membuat room.');
        }

        $room = Room::create([
            'quiz_id' => $validated['quiz_id'],
            'host_id' => $hostId,
            'code' => $this->generateUniqueRoomCode(),
            'status' => 'waiting',
            'started_at' => null,
            'ended_at' => null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Room berhasil dibuat.',
                'data' => $room,
            ], 201);
        }

        return redirect()->route('rooms.lobby', $room->code)
            ->with('success', 'Room berhasil dibuat.');
    }

    /**
     * Menampilkan halaman lobby room beserta daftar peserta / leaderboard.
     */
    public function lobby(Request $request, string $code)
    {
        $room = Room::with([
            'quiz:id,title,description',
            'participants' => function ($query) {
                $query->select('id', 'room_id', 'user_id', 'nickname', 'total_score', 'created_at')
                    ->orderBy('created_at');
            },
        ])->where('code', strtoupper(trim($code)))->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room dengan kode tersebut tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Room dengan kode tersebut tidak ditemukan.');
        }

        $participants = $room->status === 'waiting'
            ? $room->participants
            : $room->participants->sortByDesc('total_score')->values();

        if ($request->wantsJson()) {
            return response()->json([
                'data' => [
                    'room' => $room,
                    'participants' => $participants,
                    'participant_count' => $participants->count(),
                ],
            ]);
        }

        return view('rooms.lobby', compact('room', 'participants'));
    }

    /**
     * Mengubah status room menjadi 'active' (memulai permainan).
     */
    public function start(Request $request, string $code)
    {
        $room = Room::where('code', strtoupper(trim($code)))->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Room tidak ditemukan.');
        }

        if ($room->status === 'finished') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room sudah selesai dan tidak dapat dimulai ulang.',
                ], 422);
            }

            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Room sudah selesai dan tidak dapat dimulai ulang.');
        }

        $room->update([
            'status' => 'active',
            'started_at' => $room->started_at ?? now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Permainan dimulai.',
                'data' => $room->fresh(),
            ]);
        }

        return redirect()->route('rooms.lobby', $room->code)
            ->with('success', 'Permainan dimulai.');
    }

    public function leave(Request $request, string $code)
    {
        $room = Room::where('code', strtoupper($code))->firstOrFail();
        $participantId = $request->session()->get('participant_id');

        if ($participantId && $room->status === 'waiting') {
            $room->participants()
                ->whereKey($participantId)
                ->delete();
        }

        $request->session()->forget(['participant_id', 'nickname', 'room_code']);

        return redirect('/')->with('success', 'Kamu telah keluar dari room.');
    }

    /**
     * Menampilkan halaman menjawab kuis untuk peserta saat room berstatus 'active'.
     */
    public function play(string $code)
    {
        $room = Room::with(['quiz.questions.options'])
            ->where('code', strtoupper(trim($code)))
            ->first();

        if (! $room) {
            abort(404, 'Room tidak ditemukan.');
        }

        if ($room->status === 'waiting') {
            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Permainan belum dimulai oleh host.');
        }

        if ($room->status === 'finished') {
            return redirect()->route('rooms.lobby', $room->code)
                ->with('info', 'Permainan sudah berakhir.');
        }

        return view('rooms.play', compact('room'));
    }

    /**
     * Mengubah status room menjadi 'finished' (mengakhiri permainan).
     */
    public function finish(Request $request, string $code)
    {
        $room = Room::where('code', strtoupper(trim($code)))->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Room tidak ditemukan.');
        }

        $room->update([
            'status' => 'finished',
            'ended_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Permainan telah diakhiri.',
                'data' => $room->fresh(),
            ]);
        }

        return redirect()->route('rooms.lobby', $room->code)
            ->with('success', 'Permainan telah diakhiri.');
    }

    /**
     * Menghasilkan kode room 6 karakter huruf/angka yang unik.
     */
    private function generateUniqueRoomCode(int $length = 6): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (Room::where('code', $code)->exists());

        return $code;
    }
}
