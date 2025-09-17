@extends('layouts.app')

@section('content')
    <h1>View Contact</h1>

    <ul>
        <li><strong>First:</strong> {{ $record['first_name'] }}</li>
        <li><strong>Last:</strong> {{ $record['last_name'] }}</li>
        <li><strong>Email:</strong> {{ $record['email'] }}</li>
        <li><strong>Phone:</strong> {{ $record['phone'] }}</li>
    </ul>

    <a href="{{ route('records.edit', $index) }}">Edit</a>
@endsection

