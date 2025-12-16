@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Interaction Log Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('interaction-logs.edit', $interactionLog) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('interaction-logs.destroy', $interactionLog) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('interaction-logs.index') }}" class="btn btn-secondary">Back</a>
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
                <p>{{ $interactionLog->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Customer:</strong></label>
                <p><a href="{{ route('customers.show', $interactionLog->customer) }}">{{ $interactionLog->customer->name }}</a></p>
            </div>

            <div class="form-group">
                <label><strong>Staff:</strong></label>
                <p><a href="{{ route('staff.show', $interactionLog->staff) }}">{{ $interactionLog->staff->name }}</a></p>
            </div>

            <div class="form-group">
                <label><strong>Date:</strong></label>
                <p>{{ $interactionLog->date->format('d/m/Y') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Notes:</strong></label>
                <p>{{ $interactionLog->notes }}</p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $interactionLog->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $interactionLog->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
