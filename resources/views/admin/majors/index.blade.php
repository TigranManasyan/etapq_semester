@extends('layouts.app')
@section('title', 'Մասնագիտություններ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Մասնագիտություններ</h3>
    <a href="{{ route('admin.majors.create') }}" class="btn btn-primary">+ Նոր մասնագիտություն</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Որոնել անվանումով կամ կոդով…">
</form>

<table class="table table-striped table-hover">
    <thead>
        <tr><th>Կոդ</th><th>Անվանում</th><th>Նկարագրություն</th><th class="text-end">Գործողություններ</th></tr>
    </thead>
    <tbody>
        @forelse($majors as $major)
            <tr>
                <td><code>{{ $major->code }}</code></td>
                <td>{{ $major->name }}</td>
                <td class="text-muted small">{{ $major->description }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.majors.edit', $major) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.majors.destroy', $major) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Մասնագիտություններ չեն գտնվել</td></tr>
        @endforelse
    </tbody>
</table>

{{ $majors->links() }}
@endsection
