<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\CopyrightComplaint;
use App\Models\Provider;
use App\Models\VideoRequest;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function overview(): JsonResponse
    {
        $totalRequests = VideoRequest::query()->count();
        $successfulRequests = VideoRequest::query()->whereIn('status', ['inspected', 'completed'])->count();
        $unsupportedRequests = VideoRequest::query()->where('status', 'unsupported')->count();
        $failedRequests = VideoRequest::query()->whereIn('status', ['failed', 'blocked'])->count();

        // Daily statistics for the past 14 days (database-agnostic for MySQL/MariaDB & SQLite)
        $fourteenDaysAgo = Carbon::now()->subDays(13)->startOfDay();
        $recentRows = VideoRequest::query()
            ->where('created_at', '>=', $fourteenDaysAgo)
            ->get(['status', 'created_at', 'provider_slug']);

        $dailyBuckets = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i)->format('Y-m-d');
            $dailyBuckets[$day] = [
                'date' => $day,
                'total' => 0,
                'successful' => 0,
                'unsupported' => 0,
                'failed' => 0,
            ];
        }

        foreach ($recentRows as $row) {
            $day = $row->created_at?->format('Y-m-d');
            if ($day && isset($dailyBuckets[$day])) {
                $dailyBuckets[$day]['total']++;
                if (in_array($row->status, ['inspected', 'completed'], true)) {
                    $dailyBuckets[$day]['successful']++;
                } elseif ($row->status === 'unsupported') {
                    $dailyBuckets[$day]['unsupported']++;
                } else {
                    $dailyBuckets[$day]['failed']++;
                }
            }
        }

        // Monthly statistics for the past 6 months
        $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();
        $monthlyRows = VideoRequest::query()
            ->where('created_at', '>=', $sixMonthsAgo)
            ->get(['status', 'created_at']);

        $monthlyBuckets = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('Y-m');
            $monthlyBuckets[$month] = [
                'month' => $month,
                'total' => 0,
                'successful' => 0,
                'failed' => 0,
            ];
        }

        foreach ($monthlyRows as $row) {
            $month = $row->created_at?->format('Y-m');
            if ($month && isset($monthlyBuckets[$month])) {
                $monthlyBuckets[$month]['total']++;
                if (in_array($row->status, ['inspected', 'completed'], true)) {
                    $monthlyBuckets[$month]['successful']++;
                } else {
                    $monthlyBuckets[$month]['failed']++;
                }
            }
        }

        $providerBreakdown = VideoRequest::query()
            ->selectRaw('provider_slug, COUNT(*) as total')
            ->groupBy('provider_slug')
            ->get();

        return response()->json([
            'summary' => [
                'total_requests' => $totalRequests,
                'successful_requests' => $successfulRequests,
                'unsupported_requests' => $unsupportedRequests,
                'failed_requests' => $failedRequests,
                'active_providers' => Provider::query()->where('is_enabled', true)->count(),
                'pending_dmca' => CopyrightComplaint::query()->where('status', 'pending')->count(),
                'unread_messages' => ContactMessage::query()->where('status', 'new')->count(),
            ],
            'daily' => array_values($dailyBuckets),
            'monthly' => array_values($monthlyBuckets),
            'providers' => $providerBreakdown,
        ]);
    }
}
