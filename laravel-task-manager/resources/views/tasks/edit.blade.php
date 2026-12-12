@extends('layouts.app')
@section('title', 'Edit Task')
@section('content')
    <div class="card"><div class="card-header">Edit Task</div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}" novalidate>
                @method('PUT')
                @include('tasks._form', ['submit' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection
