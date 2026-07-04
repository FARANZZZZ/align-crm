<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $userId = auth()->id();

        $stats = [
            'leads' => Lead::where('user_id', $userId)->count(),
            'customers' => Customer::where('user_id', $userId)->count(),
            'deals_open' => Deal::where('user_id', $userId)->whereNotIn('stage', ['won', 'lost'])->count(),
            'deals_value' => Deal::where('user_id', $userId)->whereNotIn('stage', ['won', 'lost'])->sum('value'),
            'tasks_due' => Task::where('user_id', $userId)->where('completed', false)->whereDate('due_date', '<=', now()->addDays(7))->count(),
        ];

        $recentDeals = Deal::where('user_id', $userId)->latest()->take(5)->get();
        $upcomingTasks = Task::where('user_id', $userId)->where('completed', false)->orderBy('due_date')->take(5)->get();

        return view('dashboard', compact('stats', 'recentDeals', 'upcomingTasks'));
    }
}
