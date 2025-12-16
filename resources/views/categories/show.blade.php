@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Category Details</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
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
                <p>{{ $category->id }}</p>
            </div>

            <div class="form-group">
                <label><strong>Name:</strong></label>
                <p>{{ $category->name }}</p>
            </div>

            <div class="form-group">
                <label><strong>Description:</strong></label>
                <p>{{ $category->description }}</p>
            </div>

            <div class="form-group">
                <label><strong>Created At:</strong></label>
                <p>{{ $category->created_at->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="form-group">
                <label><strong>Updated At:</strong></label>
                <p>{{ $category->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    @if($category->leads()->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5>Associated Leads</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($category->leads as $lead)
                        <li class="list-group-item">
                            <a href="{{ route('leads.show', $lead) }}">{{ $lead->assigned_sr }} - {{ $lead->date }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
@endsection
