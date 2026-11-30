<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\CopyrightComplaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplianceController extends Controller
{
    public function submitDmca(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'claimant_name' => ['required', 'string', 'min:2', 'max:150'],
            'claimant_email' => ['required', 'email', 'max:180'],
            'organization' => ['nullable', 'string', 'max:180'],
            'target_url' => ['required', 'url', 'max:2048'],
            'copyrighted_work_description' => ['required', 'string', 'min:20', 'max:4000'],
            'good_faith_statement' => ['required', 'accepted'],
            'accuracy_statement' => ['required', 'accepted'],
            'signature' => ['required', 'string', 'min:2', 'max:150'],
        ]);

        $complaint = CopyrightComplaint::query()->create([
            'reference_code' => 'DMCA-'.strtoupper(Str::random(8)),
            'claimant_name' => $validated['claimant_name'],
            'claimant_email' => $validated['claimant_email'],
            'organization' => $validated['organization'] ?? null,
            'target_url' => $validated['target_url'],
            'copyrighted_work_description' => $validated['copyrighted_work_description'],
            'good_faith_statement' => true,
            'accuracy_statement' => true,
            'signature' => $validated['signature'],
            'status' => 'pending',
            'ip_hash' => hash('sha256', (string) $request->ip().'|'.config('app.key')),
        ]);

        return response()->json([
            'success' => true,
            'reference_code' => $complaint->reference_code,
            'message' => 'Your copyright removal notice has been logged for compliance review.',
        ], 201);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        ContactMessage::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'ip_hash' => hash('sha256', (string) $request->ip().'|'.config('app.key')),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for contacting Vydio. Our team will review your message shortly.',
        ], 201);
    }
}
