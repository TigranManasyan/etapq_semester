@extends('layouts.app')
@section('title', 'Դասաբաշխումներ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Դասաբաշխումներ</h3>
    <a href="{{ route('admin.course-assignments.create') }}" class="btn btn-primary">+ Նոր դասաբաշխում</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="year_id" class="form-select">
            <option value="">Բոլոր տարիներ</option>
            @foreach($years as $y)
                <option value="{{ $y->id }}" @selected(request('year_id') == $y->id)>{{ $y->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="semester_id" class="form-select">
            <option value="">Բոլոր կիսամյալներ</option>
            @foreach($semesters as $s)
                <option value="{{ $s->id }}" @selected(request('semester_id') == $s->id)>{{ $s->academicYear->label }} — {{ ucfirst($s->name) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="group_id" class="form-select">
            <option value="">Բոլոր խմբերը</option>
            @foreach($groups as $g)
                <option value="{{ $g->id }}" @selected(request('group_id') == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-secondary w-100">Ֆիլտրել</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr><th>Տարի</th><th>Կիսամյակ</th><th>Խումբ</th><th>Առարկա</th><th>Դասարան</th><th>Արգելված?</th><th></th></tr>
    </thead>
    <tbody>
        @forelse($assignments as $a)
            <tr>
                <td>{{ $a->academicYear->label }}</td>
                <td>{{ ucfirst($a->semester->name) }}</td>
                <td>{{ $a->group->name }} <small class="text-muted">({{ $a->group->major->code }})</small></td>
                <td>{{ $a->subject->name }}</td>
                <td>{{ $a->teacher->fullName() }}</td>
                <td>@if($a->is_locked)<span class="badge bg-secondary">Locked</span>@endif</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.course-assignments.edit', $a) }}">Խմբագրել</a>
                    <form method="POST" action="{{ route('admin.course-assignments.destroy', $a) }}" class="d-inline js-delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Դասաբաշխումներ չկան.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $assignments->links() }}
@endsection
