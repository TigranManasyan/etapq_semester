@extends('layouts.app')
@section('title', 'Դասախոսներ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Դասախոսներ</h3>
    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">+ Նոր դասախոս</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Որոնել դասախոսներ…">
</form>

<table class="table table-striped">
    <thead><tr><th>Անուն</th><th>Email</th><th>Հեռախոս</th><th>Աշխատակից է</th><th></th></tr></thead>
    <tbody>
        @forelse($teachers as $teacher)
            <tr>
                <td>{{ $teacher->fullName() }}</td>
                <td>{{ $teacher->user->email }}</td>
                <td>{{ $teacher->phone }}</td>
                <td>{{ optional($teacher->hired_at)->toDateString() }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.teachers.edit', $teacher) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Դասախոսներ չկան.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $teachers->links() }}
@endsection
