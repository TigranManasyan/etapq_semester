@extends('layouts.app')
@section('title', 'Ուսանողներ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ուսանողներ</h3>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">+ Նոր ուսանող</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Որոնել…">
</form>

<table class="table table-striped">
    <thead><tr><th>ID #</th><th>Անուն</th><th>Էլ․ հասցե</th><th>Խումբ</th><th></th></tr></thead>
    <tbody>
        @forelse($students as $student)
            <tr>
                <td><code>{{ $student->student_id_number }}</code></td>
                <td>{{ $student->fullName() }}</td>
                <td>{{ $student->user->email }}</td>
                <td>{{ $student->group->name }} <small class="text-muted">({{ $student->group->major->code }})</small></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.students.edit', $student) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Ուսանողներ չկան.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $students->links() }}
@endsection
