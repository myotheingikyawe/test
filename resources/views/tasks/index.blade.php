@extends('layouts.app')

@section('content')

<h1>To Do List</h1>

<br>
<div class="d-flex justify-content-end">
    <a href="/tasks" class="btn btn-secondary w-45">
        Back
    </a>
</div>

<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between">

        <h3>Laravel CRUD Task List</h3>

        <a href="/tasks/create" class="btn btn-success">
            Add Task
        </a>

    </div>

    <div class="card-body">

        <!-- SUCCESS / ERROR MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- 🔍 SEARCH + FILTER FORM -->
        <form method="GET" action="/tasks" class="row g-2 mb-3">

            <!-- SEARCH -->
            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search task..."
                       value="{{ request('search') }}">
            </div>

            <!-- FILTER -->
            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <!-- BUTTON -->
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    Search
                </button>
            </div>

        </form>

        <!-- TABLE -->
        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Task Name</th>
                    <th>Status</th>
                    <th width="300">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tasks as $task)

                <tr>

                    <td>{{ $task->id }}</td>

                    <td>{{ $task->title }}</td>

                    <td>
                        @if($task->status == 1)
                            <span class="badge bg-success">Complete</span>
                        @else
                            <span class="badge bg-danger">Pending</span>
                        @endif
                    </td>

                    <td>

                        <!-- TOGGLE -->
                        <a href="{{route('task.complete',$task->id)}}"
                           class="btn btn-warning btn-sm">
                            Toggle
                        </a>

                        <!-- EDIT -->
                        <a href="/tasks/{{ $task->id }}/edit"
                           class="btn btn-primary btn-sm">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="/tasks/{{ $task->id }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No Task Found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
