@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning">

        <h3>Edit Task</h3>

    </div>

    <div class="card-body">

        <form action="/tasks/{{ $task->id }}"
              method="POST">

            @csrf
            @method('PUT')

            <input type="text"
                   name="title"
                   value="{{ $task->title }}"
                   class="form-control mb-3">

            <button class="btn btn-primary">

                Update

            </button>

            <a href="/tasks"
               class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@endsection
