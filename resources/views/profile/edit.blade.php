@extends('layouts.app')

@section('content')

<div class="main-panel">
  <div class="content-wrapper">

    <div class="page-header">
      <h3 class="page-title"> Profile </h3>
    </div>

    <div class="row">

      {{-- Update Profile Info --}}
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">

            @include('profile.partials.update-profile-information-form')

          </div>
        </div>
      </div>

      {{-- Update Password --}}
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">

            @include('profile.partials.update-password-form')

          </div>
        </div>
      </div>

      {{-- Delete User --}}
      <div class="col-12 grid-margin stretch-card">
        <div class="card border-danger">
          <div class="card-body">

            @include('profile.partials.delete-user-form')

          </div>
        </div>
      </div>

    </div>

  </div>
</div>

@endsection