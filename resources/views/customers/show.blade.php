@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Customer Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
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
                <p>{{ $customer->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Name:</strong></label>
                <p>{{ $customer->name }}</p>
            </div>

            <div class="form-group">
                <label><strong>Contact Info:</strong></label>
                <p>{{ $customer->contact_info }}</p>
            </div>

            <div class="form-group">
                <label><strong>Address:</strong></label>
                <p>{{ $customer->address }}</p>
            </div>

            <div class="form-group">
                <label><strong>Status:</strong></label>
                <p>
                    <span class="badge badge-{{ $customer->status === 'Active' ? 'success' : ($customer->status === 'Inactive' ? 'danger' : 'warning') }}">
                        {{ $customer->status }}
                    </span>
                </p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $customer->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $customer->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    @if($customer->leads()->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5>Associated Leads</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($customer->leads as $lead)
                        <li class="list-group-item">
                            <a href="{{ route('leads.show', $lead) }}">{{ $lead->assigned_sr }} - {{ $lead->date }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if($customer->interactionLogs()->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5>Interaction Logs</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($customer->interactionLogs as $log)
                        <li class="list-group-item">
                            <a href="{{ route('interaction-logs.show', $log) }}">{{ $log->date }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
@endsection
