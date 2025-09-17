@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Contacts</h1>
        <a href="{{ route('records.create') }}" class="btn btn-success">Create New</a>
    </div>

    <form action="{{ route('records.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search contacts..."
                   value="{{ request('q') }}">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

   @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>First</th>
                <th>Last</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($records as $index => $record)
            <tr>
                <td>{{ $index }}</td>
                <td>{{ $record['first_name'] }}</td>
                <td>{{ $record['last_name'] }}</td>
                <td>{{ $record['email'] }}</td>
                <td>{{ $record['phone'] }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('records.show', $index) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('records.edit', $index) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('records.destroy', $index) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No records found. Create a new one?</td>
            <tr>
        @endforelse
        </tbody>
    </table>
@endsection

