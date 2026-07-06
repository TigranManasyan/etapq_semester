@extends('layouts.app')
@section('title', 'Առարկաներ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Առարկաներ</h3>
    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">+ Նոր առարկա</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Որոնել անունով կամ կոդով…">
</form>

<table class="table table-striped">
    <thead><tr><th>Կոդ</th><th>Անուն</th><th>Կրեդիտ</th><th></th></tr></thead>
    <tbody>
        @forelse($subjects as $subject)
            <tr>
                <td><code>{{ $subject->code }}</code></td>
                <td>{{ $subject->name }}</td>
                <td>{{ $subject->duration ?? '—' }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.subjects.edit', $subject) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Առարկաներ չկան.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $subjects->links() }}
@endsection
