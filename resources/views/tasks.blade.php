@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
        <h1 style="margin: 0;">All Tasks</h1>

        <div style="display: flex; align-items: center; gap: 10px;">
            <form method="GET" action="{{ route('tasks') }}" style="margin: 0;">
                <select name="sort" onchange="this.form.submit()"
                        style="padding: 7px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background-color: #fff; cursor: pointer;">
                    <option value="date_asc" {{ $sort === 'date_asc' ? 'selected' : '' }}>Due Date (Earliest First)</option>
                    <option value="date_desc" {{ $sort === 'date_desc' ? 'selected' : '' }}>Due Date (Latest First)</option>
                    <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Name (A → Z)</option>
                    <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Name (Z → A)</option>
                    <option value="added_desc" {{ $sort === 'added_desc' ? 'selected' : '' }}>Date Added (Newest)</option>
                    <option value="added_asc" {{ $sort === 'added_asc' ? 'selected' : '' }}>Date Added (Oldest)</option>
                    <option value="status" {{ $sort === 'status' ? 'selected' : '' }}>Status</option>
                </select>
            </form>

            @auth
                <a href="{{ route('tasks.create') }}" style="background-color: #2563eb; color: #fff; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500;">+ Add Task</a>
            @endauth
        </div>
    </div>

    @if ($tasks->isEmpty())
        <p>No active tasks found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Task Date</th>
                    @auth
                        <th>Actions</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ ucfirst($task->status) }}</td>
                        <td>{{ $task->task_date }}</td>
                        @auth
                            <td style="white-space: nowrap;">
                                <a href="{{ route('tasks.edit', $task) }}" style="color: #2563eb; text-decoration: none; margin-right: 10px; font-weight: 500;">Edit</a>

                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;" onsubmit="return confirm('Archive this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; padding: 0; font-weight: 500;">Archive</button>
                                </form>
                            </td>
                        @endauth
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection