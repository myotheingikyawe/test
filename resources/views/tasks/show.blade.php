@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header bg-info text-white">
        Task Detail
    </div>

    <div class="card-body">

        <h4>{{ $task->title }}</h4>

        <p>
            Status:
            @if($task->status == 1)
                <span class="badge bg-success">Complete</span>
            @else
                <span class="badge bg-danger">Pending</span>
            @endif
        </p>

        <a href="/tasks" class="btn btn-secondary">Back</a>

    </div>
</div>

@endsection
