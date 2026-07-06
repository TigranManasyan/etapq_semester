@extends('layouts.app')
@section('title', ucfirst($type).' import results')

@section('content')
<h3>{{ ucfirst($type) }} import results</h3>

@php
    $created = collect($results)->where('status', 'created');
    $failed = collect($results)->where('status', 'failed');
@endphp

<p>
    <span class="badge bg-success">{{ $created->count() }} created</span>
    <span class="badge bg-danger">{{ $failed->count() }} failed</span>
</p>

@if($created->isNotEmpty())
    <h5 class="mt-4">Created accounts</h5>
    <table class="table table-sm table-striped">
        <thead><tr><th>Row</th><th>Email</th><th>Temporary password</th></tr></thead>
        <tbody>
            @foreach($created as $row)
                <tr><td>{{ $row['row'] }}</td><td>{{ $row['email'] }}</td><td><code>{{ $row['password'] }}</code></td></tr>
            @endforeach
        </tbody>
    </table>
@endif

@if($failed->isNotEmpty())
    <h5 class="mt-4 text-danger">Errors</h5>
    <table class="table table-sm">
        <thead><tr><th>Row</th><th>Email</th><th>Errors</th></tr></thead>
        <tbody>
            @foreach($failed as $row)
                <tr>
                    <td>{{ $row['row'] }}</td>
                    <td>{{ $row['email'] }}</td>
                    <td><ul class="mb-0">@foreach($row['errors'] as $e)<li>{{ $e }}</li>@endforeach</ul></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<a href="{{ route('admin.imports.index') }}" class="btn btn-link">Back</a>
@endsection
