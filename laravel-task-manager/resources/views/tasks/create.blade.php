@extends('layouts.app')
@section('title', 'New Task')
@section('content')
    <div class="card"><div class="card-header">Create Task</div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}" novalidate>
                @include('tasks._form', ['submit' => 'Create Task'])
            </form>
        </div>
    </div>
@endsection
