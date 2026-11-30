@extends('layouts.app')

@section('content')
    <h1>Full Task List</h1>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->task_date }}</td>
                    <td>{{ $task->title }}</td>
                    <td><span class="badge {{ $task->status }}">{{ ucfirst($task->status) }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection