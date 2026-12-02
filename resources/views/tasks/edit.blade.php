@extends('layouts.app')

@section('content')
    <h1>Edit Task</h1>

    @if ($errors->any())
        <div style="background-color: #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label for="title" style="display: block; font-weight: 600; margin-bottom: 6px;">Task Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}" required
                       style="width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label for="task_date" style="display: block; font-weight: 600; margin-bottom: 6px;">Task Date</label>
                <input type="date" id="task_date" name="task_date" value="{{ old('task_date', $task->task_date) }}" required
                       style="width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="status" style="display: block; font-weight: 600; margin-bottom: 6px;">Status</label>
                <select id="status" name="status" required
                        style="width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box;">
                    <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="done" {{ old('status', $task->status) === 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Task</button>
            <a href="{{ route('tasks') }}" class="btn btn-edit" style="margin-left: 8px;">Cancel</a>
        </form>
    </div>
@endsection