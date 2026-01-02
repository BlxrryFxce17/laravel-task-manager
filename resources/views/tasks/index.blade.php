@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Tasks</h1>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    + Add Task
                </a>
            </div>

            {{-- Filter --}}
            <form method="GET" class="row g-2 mb-3">
                <div class="col-auto">
                    <label for="status" class="col-form-label">Filter by status:</label>
                </div>
                <div class="col-auto">
                    <select name="status" id="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-secondary" type="submit">
                        Apply
                    </button>
                </div>
            </form>

            @if ($tasks->isEmpty())
                <div class="alert alert-info mb-0">
                    No tasks found. Try changing the filter or add a new task.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th style="width: 240px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    <td>{{ $task->title }}</td>
                                    <td>
                                        @php
                                            $priorityClass = match ($task->priority) {
                                                'high' => 'danger',
                                                'medium' => 'warning',
                                                default => 'success',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $priorityClass }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $task->status === 'completed' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($task->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $task->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        @if ($task->status !== 'completed')
                                            <form action="{{ route('tasks.complete', $task) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Mark Completed
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Delete this task?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $tasks->withQueryString()->links() }}
                    </div>

                </div>
            @endif
        </div>
    </div>
@endsection