<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0 text-center"> Task Manager</h3>
        </div>

        <div class="card-body">
            <!-- Add Task Form -->
            <form method="POST" action="{{ route('tasks.store') }}" class="d-flex mb-4">
                @csrf
                <input type="text" name="title" class="form-control me-2" placeholder="Enter task..." required>
                <button class="btn btn-primary">Add</button>
            </form>

            <!-- Task List -->
            <ul class="list-group">
                @foreach($tasks as $task)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            {{ $task->title }}
                        </span>
                        <div>
                            <!-- Status Button -->
                            <form method="POST" action="{{ route('tasks.update', $task->id) }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                @if($task->status === 'pending')
                                    <button class="btn btn-warning btn-sm">Pending</button>
                                @else
                                    <button class="btn btn-success btn-sm">Completed</button>
                                @endif
                            </form>

                            <!-- Delete Button -->
                            <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>
</body>
</html>
