<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\CopyrightComplaint;
use App\Models\VideoRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function requests(Request $request): JsonResponse
    {
        $query = VideoRequest::query()->latest();

        if ($provider = $request->query('provider')) {
            $query->where('provider_slug', $provider);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return response()->json(
            $query->paginate(min(100, max(10, (int) $request->query('per_page', 25))))
        );
    }

    public function complaints(): JsonResponse
    {
        return response()->json([
            'complaints' => CopyrightComplaint::query()->latest()->limit(100)->get(),
        ]);
    }

    public function updateComplaint(Request $request, CopyrightComplaint $complaint): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewing,resolved,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $complaint->update($validated);

        return response()->json([
            'success' => true,
            'complaint' => $complaint->fresh(),
        ]);
    }

    public function messages(): JsonResponse
    {
        return response()->json([
            'messages' => ContactMessage::query()->latest()->limit(100)->get(),
        ]);
    }

    public function updateMessage(Request $request, ContactMessage $message): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,replied'],
        ]);

        $message->update($validated);

        return response()->json([
            'success' => true,
            'message' => $message->fresh(),
        ]);
    }
}
