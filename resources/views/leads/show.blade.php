@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Lead Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('leads.destroy', $lead) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('leads.index') }}" class="btn btn-secondary">Back</a>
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
                <p>{{ $lead->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Customer:</strong></label>
                <p><a href="{{ route('customers.show', $lead->customer) }}">{{ $lead->customer->name }}</a></p>
            </div>

            <div class="form-group">
                <label><strong>Date:</strong></label>
                <p>{{ $lead->date->format('d/m/Y') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Assigned Sr:</strong></label>
                <p>{{ $lead->assigned_sr }}</p>
            </div>

            @if($lead->category)
                <div class="form-group">
                    <label><strong>Category:</strong></label>
                    <p><a href="{{ route('categories.show', $lead->category) }}">{{ $lead->category->name }}</a></p>
                </div>
            @endif

            <div class="form-group">
                <label><strong>Notes:</strong></label>
                <p>{{ $lead->notes }}</p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $lead->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $lead->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
