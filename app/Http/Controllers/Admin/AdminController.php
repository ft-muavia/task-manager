<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Task;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $pendingTasks = Task::where('status', 'pending')->count();

        $users = User::withCount('tasks')->latest()->get();

        return view('admin.index', compact(
            'totalUsers', 'totalTasks',
            'completedTasks', 'pendingTasks', 'users'
        ));
    }

    public function deleteUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin ko delete nahi kar sakte!');
        }
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }
}