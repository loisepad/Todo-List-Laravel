<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Todo List App</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}" />
</head>
<body>
  <h1>Todo List App</h1>
  <div class="board">
    @foreach (['todo' => 'To Do', 'in-progress' => 'In Progress', 'done' => 'Done'] as $status => $label)
      <div class="column">
        <h2>{{ $label }}</h2>
        <hr />
        @foreach ($tasks->where('status', $status) as $task)
          <div class="task">
            <h4>{{ $task->title }}</h4>
            <p>{{ $task->description }}</p>

            <!-- Edit Form -->
            <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display:inline;">
              @csrf @method('PUT')
              <input type="hidden" name="status" value="{{ $status }}">
              <button type="submit" class="btn btn-warning btn-sm">Edit</button>
            </form>

            <!-- Delete Form -->
            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">×</button>
            </form>
          </div>
        @endforeach

        <!-- Add Task Form -->
        <form action="{{ route('tasks.store') }}" method="POST">
          @csrf
          <input type="hidden" name="status" value="{{ $status }}">
          <input type="text" name="title" placeholder="Title" required>
          <textarea name="description" placeholder="Description"></textarea>
          <button class="add-btn {{ $status }}">Add Task</button>
        </form>
      </div>
    @endforeach
  </div>
</body>
</html>
