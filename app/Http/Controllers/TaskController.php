<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    // Welcome Page (/) - Only today's active (non-archived) tasks
    public function welcome()
    {
        $today = Carbon::today()->toDateString();
        $tasks = Task::where('is_archived', false)
            ->whereDate('task_date', $today)
            ->get();

        return view('welcome', compact('tasks', 'today'));
    }

    // Task List Page (/tasks) - Active tasks ordered by date
    public function index(Request $request)
    {
        $sort = $request->query('sort', 'date_asc');

        $query = Task::where('is_archived', false);

        match ($sort) {
            'date_desc' => $query->orderBy('task_date', 'desc'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            'added_desc' => $query->orderBy('created_at', 'desc'),
            'added_asc' => $query->orderBy('created_at', 'asc'),
            'status' => $query->orderBy('status', 'asc')->orderBy('task_date', 'asc'),
            default => $query->orderBy('task_date', 'asc'), // 'date_asc'
        };

        $tasks = $query->get();

        return view('tasks', compact('tasks', 'sort'));
    }

    // Profile Page (/profile) - Display the single user record
    public function profile()
    {
        $user = Auth::user() ?? User::first();

        return view('profile', compact('user'));
    }

    // About Page (/about) - Static developer info
    public function about()
    {
        return view('about');
    }

    // Create Task Form (/tasks/create)
    public function create()
    {
        return view('tasks.create');
    }

    // Store New Task (POST /tasks)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'task_date' => 'required|date',
            'status' => 'required|in:pending,done',
        ]);

        Task::create($validated);

        return redirect()->route('tasks')->with('success', 'Task created successfully.');
    }

    // Edit Task Form (/tasks/{task}/edit)
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // Update Task (PUT /tasks/{task}) + Email on transition to 'done'
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'task_date' => 'required|date',
            'status' => 'required|in:pending,done',
        ]);

        // Capture status BEFORE updating
        $wasDone = $task->status === 'done';

        $task->update($validated);

        // Send email ONLY if it was not already 'done' and is now 'done'
        if (! $wasDone && $task->status === 'done') {
            $recipient = config('mail.task_notification_email', 'admin@tasksfortoday.test');
            if ($recipient) {
                Mail::to($recipient)->send(new TaskCompletedMail($task));
            }
        }

        return redirect()->route('tasks')->with('success', 'Task updated successfully.');
    }

    // Soft Delete / Archive Task (DELETE /tasks/{task})
    public function destroy(Task $task)
    {
        $task->update(['is_archived' => true]);

        return redirect()->route('tasks')->with('success', 'Task archived successfully.');
    }
}
