@extends('layouts.app')

@section('content')

<div class="main-panel">
  <div class="content-wrapper">

    <div class="page-header">
      <h3 class="page-title"> Add Lead </h3>
    </div>

    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">

            <form method="POST" action="{{ route('admin.leads.store') }}">
              @csrf

              {{-- NAME --}}
              <div class="form-group">
                <label>Name</label>
                <input 
                  name="name"
                  value="{{ old('name') }}"
                  placeholder="Name"
                  class="form-control mb-1 @error('name') is-invalid @enderror">

                @error('name')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- EMAIL --}}
              <div class="form-group">
                <label>Email</label>
                <input 
                  name="email"
                  value="{{ old('email') }}"
                  placeholder="Email"
                  class="form-control mb-1 @error('email') is-invalid @enderror">

                @error('email')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- PHONE --}}
              <div class="form-group">
                <label>Phone</label>
                <input 
                  name="phone"
                  value="{{ old('phone') }}"
                  placeholder="Phone"
                  class="form-control mb-1 @error('phone') is-invalid @enderror">

                @error('phone')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- STATUS --}}
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-select mb-1 @error('status') is-invalid @enderror">
                  <option value="new" {{ old('status')=='new'?'selected':'' }}>new</option>
                  <option value="contacted" {{ old('status')=='contacted'?'selected':'' }}>contacted</option>
                  <option value="qualified" {{ old('status')=='qualified'?'selected':'' }}>qualified</option>
                  <option value="lost" {{ old('status')=='lost'?'selected':'' }}>lost</option>
                </select>

                @error('status')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- ASSIGNED TO --}}
              <div class="form-group">
                <label>Assigned To</label>
                <select name="assigned_to" class="form-select mb-1 @error('assigned_to') is-invalid @enderror">
                  @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('assigned_to')==$user->id?'selected':'' }}>
                      {{ $user->name }}
                    </option>
                  @endforeach
                </select>

                @error('assigned_to')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <br>

              <button type="submit" class="btn btn-gradient-primary me-2">
                Submit
              </button>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection