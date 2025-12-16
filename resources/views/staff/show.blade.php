@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Staff Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('staff.edit', $staff) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('staff.destroy', $staff) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('staff.index') }}" class="btn btn-secondary">Back</a>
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
                <p>{{ $staff->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Name:</strong></label>
                <p>{{ $staff->name }}</p>
            </div>

            <div class="form-group">
                <label><strong>Role:</strong></label>
                <p>{{ $staff->role }}</p>
            </div>

            <div class="form-group">
                <label><strong>Email:</strong></label>
                <p>{{ $staff->email }}</p>
            </div>

            <div class="form-group">
                <label><strong>Account:</strong></label>
                <p>
                    @if($staff->account)
                        <a href="{{ route('accounts.show', $staff->account) }}">{{ $staff->account->username }}</a>
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $staff->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $staff->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    @if($staff->interactionLogs()->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5>Interaction Logs</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($staff->interactionLogs as $log)
                        <li class="list-group-item">
                            <a href="{{ route('interaction-logs.show', $log) }}">{{ $log->date }} - {{ $log->customer->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
@endsection
