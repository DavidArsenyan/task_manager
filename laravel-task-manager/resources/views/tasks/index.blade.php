@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
    </div>

    <form method="GET" class="form-inline mb-3">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control mr-2 mb-2" placeholder="Search by title">
        <select name="status" class="form-control mr-2 mb-2">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
        </select>
        <button class="btn btn-outline-secondary mr-2 mb-2">Filter</button>
        @if (request()->hasAny(['search', 'status']))
            <a href="{{ route('tasks.index') }}" class="btn btn-link mb-2">Reset</a>
        @endif
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                <tr><th>Title</th><th>Created</th><th>Status</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                @forelse ($tasks as $task)
                    <tr class="{{ $task->isCompleted() ? 'table-success' : '' }}">
                        <td>
                            <span class="{{ $task->isCompleted() ? 'text-muted' : 'font-weight-bold' }}"
                                  style="{{ $task->isCompleted() ? 'text-decoration: line-through' : '' }}">{{ $task->title }}</span>
                            @if ($task->description)
                                <small class="d-block text-muted">{{ \Illuminate\Support\Str::limit($task->description, 80) }}</small>
                            @endif
                        </td>
                        <td>{{ $task->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <span class="badge badge-{{ $task->isCompleted() ? 'success' : 'warning' }}">{{ ucfirst($task->status) }}</span>
                        </td>
                        <td class="text-right text-nowrap">
                            <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $task->isCompleted() ? 'warning' : 'success' }}">
                                    {{ $task->isCompleted() ? 'Mark Pending' : 'Mark Completed' }}
                                </button>
                            </form>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-toggle="modal" data-target="#deleteModal"
                                    data-action="{{ route('tasks.destroy', $task) }}"
                                    data-title="{{ $task->title }}">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No tasks found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">{{ $tasks->links('pagination::bootstrap-4') }}</div>

    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" id="deleteForm" class="modal-content">
                @csrf @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Delete task</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">Are you sure you want to delete "<strong id="deleteTitle"></strong>"? This cannot be undone.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $('#deleteModal').on('show.bs.modal', function (e) {
        var btn = $(e.relatedTarget);
        $('#deleteForm').attr('action', btn.data('action'));
        $('#deleteTitle').text(btn.data('title'));
    });
</script>
@endpush
