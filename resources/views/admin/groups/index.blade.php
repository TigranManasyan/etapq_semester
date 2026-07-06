@extends('layouts.app')
@section('title', 'Groups')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Խմբեր</h3>
    <a href="{{ route('admin.groups.create') }}" class="btn btn-primary">+ Նոր խումբ</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Որոնել…">
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Անվանում</th>
            <th>Մասնագիտություն</th>
            <th>Ուսանողներ</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse($groups as $group)
            <tr>
                <td>{{ $group->name }}</td>
                <td>{{ $group->major->name }}</td> 
                <td>{{ $group->students()->count() }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.groups.edit', $group) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.groups.destroy', $group) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Խմբեր չկան.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $groups->links() }}
@endsection
