<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ContactMessage::orderByDesc('created_at');

        $status = $request->query('status', 'all');
        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $perPage = min(max((int) $request->query('per_page', 15), 1), 50);
        $paginated = $query->paginate($perPage);

        return response()->json([
            'data' => ContactMessageResource::collection($paginated->items()),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function show(ContactMessage $message): JsonResponse
    {
        if (!$message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return response()->json([
            'data' => new ContactMessageResource($message),
        ]);
    }

    public function markAsRead(ContactMessage $message): JsonResponse
    {
        $message->update([
            'is_read' => true,
            'read_at' => $message->read_at ?? now(),
        ]);

        return response()->json([
            'message' => 'Message marqué comme lu.',
            'data' => new ContactMessageResource($message),
        ]);
    }

    public function markAsUnread(ContactMessage $message): JsonResponse
    {
        $message->update([
            'is_read' => false,
            'read_at' => null,
        ]);

        return response()->json([
            'message' => 'Message marqué comme non lu.',
            'data' => new ContactMessageResource($message),
        ]);
    }

    public function destroy(ContactMessage $message): JsonResponse
    {
        $message->delete();

        return response()->json([
            'message' => 'Message supprimé avec succès.',
        ]);
    }
}
