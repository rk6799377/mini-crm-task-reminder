@extends('layouts.app')

@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="page-header">
                <h3 class="page-title"> Tasks </h3>
                @if(auth()->user()->isAdmin())
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="btn btn-primary" href="{{ route('admin.tasks.create') }}">Add
                                    Task</a></li>
                        </ol>
                    </nav>
                @endif
            </div>
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET">
                                <input type="date" name="due_date" onchange="this.form.submit()"
                                    class="form-control w-25 mb-3">
                            </form>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Title</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
<th>Status</th>
                                    <th>Action</th>
                                </tr>

                                @foreach($tasks as $task)
                                    <tr>
                                        <td>{{ $task->title }}</td>
                                        <td>{{ date('Y-m-d', strtotime($task->due_date)) }}</td>
                                        <td>{{ $task->priority }}</td>
                                        <td>
@if($task->is_completed == 1)
<span class="badge bg-success">Completed</span>
@else
<span class="badge bg-danger">Pending</span>
@endif
</td>
                                        <td>
                                            {{-- ADMIN CAN EDIT --}}
                                            @if(auth()->user()->isAdmin())
                                                <a href="{{ route('admin.tasks.edit', $task) }}"
                                                    class="btn btn-warning btn-sm">Edit</a>
                                            @endif

                                            {{-- USER CAN ONLY COMPLETE --}}
                                            <form action="{{ route('admin.tasks.complete', $task) }}" method="POST"
                                                style="display:inline;">
                                                @csrf

                                                @if($task->is_completed == 1)
                                                    <button class="btn btn-secondary btn-sm">Undo</button>
                                                @else
                                                    <button class="btn btn-success btn-sm">Mark Complete</button>
                                                @endif

                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            {{ $tasks->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection