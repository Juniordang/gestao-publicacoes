<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $userId = $request->user()->id;


        $stats = Cache::remember("dashboard_stats", 60 * 5, function () use ($userId) {
            return Publication::query()->where('user_id', $userId)
                ->selectRaw('count(*) as total')
                ->selectRaw("count(case when status = 'draft' then 1 end) as drafts")
                ->selectRaw("count(case when status = 'scheduled' then 1 end) as scheduled")
                ->selectRaw("count(case when status = 'published' then 1 end) as published")
                ->first()
                ->toArray();
        });



        $upcoming = Publication::query()->where('user_id', $userId)
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at', 'asc')
            ->take(5)
            ->get();

        return response()->json([
            'statistics' => [
                'total' => (int) $stats['total'],
                'drafts' => (int) $stats['drafts'],
                'scheduled' => (int) $stats['scheduled'],
                'published' => (int) $stats['published'],
            ],
            'upcoming_scheduled' => $upcoming
        ]);
    }
}
