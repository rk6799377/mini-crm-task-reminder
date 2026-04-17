@extends('layouts.app')

@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="page-header">
                <h3 class="page-title"> Leads </h3>
                @if(auth()->user()->isAdmin())
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="btn btn-primary" href="{{ route('admin.leads.create') }}">Add
                                Lead</a></li>
                    </ol>
                </nav>
                @endif
            </div>
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" class="mb-3">
                                <select name="status" onchange="this.form.submit()" class="form-select w-25">
                                    <option value="">Filter by Status</option>
                                    <option value="new">New</option>
                                    <option value="contacted">Contacted</option>
                                    <option value="qualified">Qualified</option>
                                    <option value="lost">Lost</option>
                                </select>
                            </form>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                                @foreach($leads as $lead)
                                    <tr>
                                        <td>{{ $lead->name }}</td>
                                        <td>{{ $lead->email }}</td>
                                        <td>{{ $lead->status }}</td>
                                        <td>
                                            <a href="{{ route('admin.leads.edit', $lead) }}"
                                                class="btn btn-sm btn-warning">Edit</a>

                                            @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}"
                                                style="display:inline">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                            {{ $leads->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection