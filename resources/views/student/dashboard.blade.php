@extends('layouts.app')
@section('title', 'My transcript')

@section('content')
<h3>Բարի գալուստ, {{ $student->first_name }}</h3>
<p class="text-muted">Խումբ: {{ $student->group->name }} ({{ $student->group->major->name }})</p>

<form method="GET" action="{{ route('student.transcript') }}" class="row g-3 mb-4">
    <div class="col-md-5">
        <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
        <select name="academic_year_id" class="form-select" required>
            <option value="">--</option>
            @foreach($years as $y)
                <option value="{{ $y->id }}" @selected($y->is_active)>{{ $y->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
        <select name="semester_id" class="form-select" required>
            <option value="">--</option>
            @foreach($semesters as $s)
                <option value="{{ $s->id }}" @selected($s->is_active)>{{ $s->academicYear->label }} — {{ ucfirst($s->name) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Տեսնել</button>
    </div>
</form>
@endsection
