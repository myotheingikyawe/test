@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <h3>Add Task</h3>

    </div>

    <div class="card-body">

        <form action="/tasks" method="POST">

            @csrf

            <input type="text"
                   name="title"
                   class="form-control mb-3"
                   placeholder="Enter task">

            <button class="btn btn-success">

                Save Task

            </button>

            <a href="/tasks"
               class="btn btn-secondary">

                Back

            </a>

        </form>

    </div>

</div>

@endsection
