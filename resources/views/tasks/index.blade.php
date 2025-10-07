<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .action-buttons form {
            display: inline-block;
        }
        .btn-sm {
            margin-right: 3px;
        }
        .badge {
            font-size: 0.9em;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">📝 To-Do List</h2>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">Add Task</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-hover table-bordered bg-white shadow-sm rounded">
        <thead class="table-primary">
            <tr>
                <th width="25%">Title</th>
                <th>Description</th>
                <th width="10%">Status</th>
                <th width="30%">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($tasks as $task)
            <tr>
                <td class="{{ $task->is_done ? 'text-decoration-line-through text-muted' : '' }}">
                    {{ $task->title }}
                </td>
                <td class="{{ $task->is_done ? 'text-muted' : '' }}">
                    {{ $task->description }}
                </td>
                <td>
                    @if($task->is_done)
                        <span class="badge bg-success">Done</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </td>
                <td class="action-buttons">
                    <!-- Edit Button -->
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <!-- Mark as Done or Undo -->
                    @if(!$task->is_done)
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $task->title }}">
                            <input type="hidden" name="description" value="{{ $task->description }}">
                            <input type="hidden" name="is_done" value="1">
                            <button class="btn btn-success btn-sm">Done</button>
                        </form>
                    @else
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $task->title }}">
                            <input type="hidden" name="description" value="{{ $task->description }}">
                            <input type="hidden" name="is_done" value="0">
                            <button class="btn btn-secondary btn-sm">Undo</button>
                        </form>
                    @endif

                    <!-- Delete Button -->
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">No tasks found</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
