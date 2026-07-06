@extends('layouts.app')
@section('title', 'Կիսամյակներ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Կիսամյակներ</h3>
    <a href="{{ route('admin.semesters.create') }}" class="btn btn-primary">+ Նոր կիսամյակ</a>
</div>

<table class="table table-striped">
    <thead><tr><th>Տարի</th><th>Անուն</th><th>Սկսվում է</th><th>Ավարտվում է</th><th>Ակտիվ</th><th></th></tr></thead>
    <tbody>
        @forelse($semesters as $semester)
            <tr>
                <td>{{ $semester->academicYear->label }}</td>
                <td>{{ ucfirst($semester->name) }}</td>
                <td>{{ optional($semester->starts_on)->toDateString() }}</td>
                <td>{{ optional($semester->ends_on)->toDateString() }}</td>
                <td>@if($semester->is_active)<span class="badge bg-success">Ակտիվ</span>@endif</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.semesters.edit', $semester) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.semesters.destroy', $semester) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Կիսամյակներ չկան.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $semesters->links() }}
@endsection
