<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'     => $user->tasks()->count(),
            'completed' => $user->tasks()->where('status', 'completed')->count(),
            'pending'   => $user->tasks()->where('status', 'pending')->count(),
            'inprogress'=> $user->tasks()->where('status', 'in_progress')->count(),
            'overdue'   => $user->tasks()
                                ->where('due_date', '<', now())
                                ->where('status', '!=', 'completed')
                                ->count(),
        ];

        $recentTasks = $user->tasks()->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentTasks'));
    }
}