<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\CreateMessageJob;
use App\Jobs\CreateRoomJob;
use App\Jobs\CreateUserJob;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveChatController extends Controller
{
    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $requestId = (string) Str::uuid();
        CreateUserJob::dispatch($validated)->onQueue('chat');

        return response()->json([
            'status' => 'queued',
            'request_id' => $requestId,
            'message' => 'User creation has been queued.',
        ], 202);
    }

    public function indexUsers(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => User::query()
                ->orderBy('id')
                ->get(['id', 'name', 'email', 'created_at']),
        ]);
    }

    public function storeRoom(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name'],
        ]);

        $requestId = (string) Str::uuid();
        CreateRoomJob::dispatch($validated)->onQueue('chat');

        return response()->json([
            'status' => 'queued',
            'request_id' => $requestId,
            'message' => 'Room creation has been queued.',
        ], 202);
    }

    public function indexRooms(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Room::query()
                ->orderBy('id')
                ->get(['id', 'name', 'created_at', 'updated_at']),
        ]);
    }

    public function storeMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'message' => ['required', 'string', 'max:10000'],
            'request_id' => ['nullable', 'uuid'],
        ]);

        $requestId = $validated['request_id'] ?? (string) Str::uuid();
        unset($validated['request_id']);

        CreateMessageJob::dispatch($validated, $requestId)->onQueue('chat');

        return response()->json([
            'status' => 'queued',
            'request_id' => $requestId,
            'message' => 'Message creation has been queued.',
        ], 202);
    }

    public function roomMessages(Room $room): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $room->messages()
                ->with('user:id,name')
                ->orderBy('created_at')
                ->get(['id', 'room_id', 'user_id', 'message', 'created_at', 'updated_at']),
        ]);
    }
}
