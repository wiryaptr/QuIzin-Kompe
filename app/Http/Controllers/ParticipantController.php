<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /**
     * Validasi kode room dan arahkan ke halaman pengisian nickname.
     */
    public function join(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $room = Room::where('code', $code)->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak ditemukan.',
                ], 404);
            }

            return back()->withInput()->with('error', 'Room tidak ditemukan.');
        }

        if ($room->status !== 'waiting') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room sudah dimulai atau sudah berakhir.',
                ], 422);
            }

            return back()->withInput()->with('error', 'Room sudah dimulai atau sudah berakhir.');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Kode room valid. Silakan isi username.',
                'data' => [
                    'room' => $room,
                    'next_url' => route('rooms.nickname', $room->code),
                ],
            ]);
        }

        return redirect()->route('rooms.nickname', $room->code);
    }

    /**
     * Menampilkan halaman form pengisian nickname peserta.
     */
    public function nicknameForm(Request $request, string $code)
    {
        $room = Room::with('quiz:id,title')->where('code', strtoupper(trim($code)))->first();

        if (! $room) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Room tidak ditemukan.');
        }

        if ($room->status !== 'waiting') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room sudah dimulai atau sudah berakhir.',
                ], 422);
            }

            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Room sudah dimulai atau sudah berakhir.');
        }

        $defaultNickname = $request->user()?->name ?? '';

        return view('rooms.nickname', compact('room', 'defaultNickname'));
    }

    /**
     * Menyimpan data peserta ke room lalu mengarahkan ke lobby.
     */
    public function storeNickname(Request $request, string $code)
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

        if ($room->status !== 'waiting') {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Room sudah dimulai atau sudah berakhir.',
                ], 422);
            }

            return redirect()->route('rooms.lobby', $room->code)
                ->with('error', 'Room sudah dimulai atau sudah berakhir.');
        }

        $validated = $request->validate([
            'nickname' => ['required', 'string', 'min:2', 'max:30'],
        ]);

        $nickname = trim($validated['nickname']);
        $userId = $request->user()?->id;

        if ($userId) {
            $existing = Participant::where('room_id', $room->id)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                $takenByOther = Participant::where('room_id', $room->id)
                    ->where('id', '!=', $existing->id)
                    ->whereRaw('LOWER(nickname) = ?', [strtolower($nickname)])
                    ->exists();

                if ($takenByOther) {
                    return back()->withInput()->with('error', 'Username sudah dipakai peserta lain di room ini.');
                }

                $existing->update(['nickname' => $nickname]);

                session([
                    'participant_id' => $existing->id,
                    'room_code' => $room->code,
                ]);

                return redirect()->route('rooms.lobby', $room->code)
                    ->with('success', 'Berhasil masuk ke lobby sebagai ' . $nickname . '.');
            }
        }

        $nicknameExists = Participant::where('room_id', $room->id)
            ->whereRaw('LOWER(nickname) = ?', [strtolower($nickname)])
            ->exists();

        if ($nicknameExists) {
            return back()->withInput()->with('error', 'Username sudah dipakai peserta lain di room ini.');
        }

        $participant = Participant::create([
            'room_id' => $room->id,
            'user_id' => $userId,
            'nickname' => $nickname,
            'total_score' => 0,
        ]);

        session([
            'participant_id' => $participant->id,
            'room_code' => $room->code,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Berhasil masuk ke room.',
                'data' => [
                    'room' => $room,
                    'participant' => $participant,
                ],
            ], 201);
        }

        return redirect()->route('rooms.lobby', $room->code)
            ->with('success', 'Berhasil masuk ke lobby sebagai ' . $nickname . '.');
    }

    /**
     * Mengambil daftar peserta di dalam room tertentu berdasarkan kode room.
     */
    public function indexByRoom(string $code): JsonResponse
    {
        $room = Room::where('code', strtoupper(trim($code)))->first();

        if (! $room) {
            return response()->json([
                'message' => 'Room tidak ditemukan.',
            ], 404);
        }

        $participants = Participant::where('room_id', $room->id)
            ->select('id', 'room_id', 'user_id', 'nickname', 'total_score', 'created_at')
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'data' => [
                'room_code' => $room->code,
                'status' => $room->status,
                'participants' => $participants,
            ],
        ]);
    }
}