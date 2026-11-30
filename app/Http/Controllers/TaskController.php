<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class TaskController extends Controller
{
    // 4. Welcome Page (/) - Only today's tasks
    public function welcome()
    {
        $today = Carbon::today()->toDateString();
        $tasks = Task::whereDate('task_date', $today)->get();

        return view('welcome', compact('tasks', 'today'));
    }

    // 5. Task List Page (/tasks) - Every task, ordered by date
    public function index()
    {
        $tasks = Task::orderBy('task_date', 'asc')->get();

        return view('tasks', compact('tasks'));
    }

    // 6. Profile Page (/profile) - Display the single user record
    public function profile()
    {
        $user = User::first();

        return view('profile', compact('user'));
    }

    // 7. About Page (/about) - Static developer info
    public function about()
    {
        return view('about');
    }
}