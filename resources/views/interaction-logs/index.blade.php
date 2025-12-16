@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Interaction Logs</h1>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('interaction-logs.create') }}" class="btn btn-primary">Add New Log</a>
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
                    <th>Staff</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>
                            <a href="{{ route('customers.show', $log->customer) }}">{{ $log->customer->name }}</a>
                        </td>
                        <td>
                            <a href="{{ route('staff.show', $log->staff) }}">{{ $log->staff->name }}</a>
                        </td>
                        <td>{{ $log->date->format('d/m/Y') }}</td>
                        <td>{{ Str::limit($log->notes, 30) }}</td>
                        <td>
                            <a href="{{ route('interaction-logs.show', $log) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('interaction-logs.edit', $log) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('interaction-logs.destroy', $log) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No logs found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $logs->links() }}
    </div>
</div>
@endsection
