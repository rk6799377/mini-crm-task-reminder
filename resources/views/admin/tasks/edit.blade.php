@extends('layouts.app')

@section('content')

<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title"> Edit Task </h3>
    </div>

    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">

            <form method="POST" action="{{ route('admin.tasks.update',$task->id) }}">
              @csrf
              @method('PUT')

              {{-- LEAD --}}
              <div class="form-group">
                <label>Leads</label>
                <select name="lead_id"
                        class="form-select mb-1 @error('lead_id') is-invalid @enderror">

                  @foreach($leads as $lead)
                    <option value="{{ $lead->id }}"
                      {{ old('lead_id', $task->lead_id) == $lead->id ? 'selected' : '' }}>
                      {{ $lead->name }}
                    </option>
                  @endforeach

                </select>

                @error('lead_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- TITLE --}}
              <div class="form-group">
                <label>Title</label>
                <input name="title"
                       value="{{ old('title', $task->title) }}"
                       class="form-control mb-1 @error('title') is-invalid @enderror">

                @error('title')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- DESCRIPTION --}}
              <div class="form-group">
                <label>Description</label>
                <textarea name="description"
                          class="form-control mb-1 @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>

                @error('description')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- DUE DATE --}}
              <div class="form-group">
                <label>Due Date</label>
                <input type="date"
                       name="due_date"
                       value="{{ old('due_date', \Carbon\Carbon::parse($task->due_date)->format('Y-m-d')) }}"
                       min="{{ date('Y-m-d') }}"
                       class="form-control mb-1 @error('due_date') is-invalid @enderror">

                @error('due_date')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- PRIORITY --}}
              <div class="form-group">
                <label>Priority</label>
                <select name="priority"
                        class="form-select mb-1 @error('priority') is-invalid @enderror">

                  <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                  <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                  <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>

                </select>

                @error('priority')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- ASSIGNED TO --}}
              <div class="form-group">
                <label>Assigned To</label>
                <select name="assigned_to"
                        class="form-select mb-1 @error('assigned_to') is-invalid @enderror">

                  @foreach($users as $user)
                    <option value="{{ $user->id }}"
                      {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                      {{ $user->name }}
                    </option>
                  @endforeach

                </select>

                @error('assigned_to')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <button type="submit" class="btn btn-gradient-primary me-2">
                Update Task
              </button>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection