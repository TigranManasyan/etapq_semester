@extends('layouts.app')
@section('title', 'Academic years')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ուսումնական տարի</h3>
    <a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary">+ Նոր տարի</a>
</div>

<table class="table table-striped">
    <thead><tr><th>Վերնագիր</th><th>Սկսվում է</th><th>Ավարտվում է</th><th>Ակտիվ</th><th></th></tr></thead>
    <tbody>
        @forelse($years as $year)
            <tr>
                <td>{{ $year->label }}</td>
                <td>{{ $year->starts_on?->toDateString() }}</td>
                <td>{{ $year->ends_on?->toDateString() }}</td>
                <td>@if($year->is_active)<span class="badge bg-success">Ակտիվ</span>@endif</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.academic-years.edit', $year) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.academic-years.destroy', $year) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">No years yet.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $years->links() }}
@endsection
