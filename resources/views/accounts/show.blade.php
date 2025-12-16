@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Account Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('accounts.edit', $account) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('accounts.destroy', $account) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Back</a>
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
                <p>{{ $account->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Username:</strong></label>
                <p>{{ $account->username }}</p>
            </div>

            <div class="form-group">
                <label><strong>Role:</strong></label>
                <p>{{ $account->role }}</p>
            </div>

            <div class="form-group">
                <label><strong>Created Date:</strong></label>
                <p>{{ $account->created_date->format('d/m/Y') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $account->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $account->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    @if($account->staff)
        <div class="card mt-4">
            <div class="card-header">
                <h5>Associated Staff</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('staff.show', $account->staff) }}">{{ $account->staff->name }}</a> ({{ $account->staff->role }})
            </div>
        </div>
    @endif
</div>
@endsection
