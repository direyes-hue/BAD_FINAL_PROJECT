@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Leads</h1>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('leads.create') }}" class="btn btn-primary">Add New Lead</a>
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

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Assigned Sr</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td>{{ $lead->id }}</td>
                        <td>
                            <a href="{{ route('customers.show', $lead->customer) }}">{{ $lead->customer->name }}</a>
                        </td>
                        <td>{{ $lead->date->format('d/m/Y') }}</td>
                        <td>{{ $lead->assigned_sr }}</td>
                        <td>{{ Str::limit($lead->notes, 30) }}</td>
                        <td>
                            <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('leads.destroy', $lead) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No leads found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $leads->links() }}
    </div>
</div>
@endsection
