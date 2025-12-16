@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>System Role Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('system-roles.edit', $systemRole) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('system-roles.destroy', $systemRole) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('system-roles.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="form-group">
                <label><strong>ID:</strong></label>
                <p>{{ $systemRole->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Role Name:</strong></label>
                <p>{{ $systemRole->role_name }}</p>
            </div>

            <div class="form-group">
                <label><strong>Description:</strong></label>
                <p>{{ $systemRole->description }}</p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $systemRole->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $systemRole->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
