<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Task Completed</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2>Task Completed Notification</h2>
    <p>A task in <strong>Tasks for Today</strong> has been marked as <strong>Done</strong>:</p>
    <ul>
        <li><strong>Task Title:</strong> {{ $task->title }}</li>
        <li><strong>Task Date:</strong> {{ $task->task_date }}</li>
        <li><strong>Status:</strong> {{ ucfirst($task->status) }}</li>
    </ul>
</body>
</html>