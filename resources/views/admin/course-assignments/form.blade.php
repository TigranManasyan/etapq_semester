@extends('layouts.app')
@section('title', $assignment->exists ? 'Խմբագրել դասաբաշխում' : 'Նոր դասաբաշխում')

@section('content')
<h3>{{ $assignment->exists ? 'Խմբագրել դասաբաշխում' : 'Նոր դասաբաշխում' }}</h3>

<form method="POST" action="{{ $assignment->exists ? route('admin.course-assignments.update', $assignment) : route('admin.course-assignments.store') }}">
    @csrf
    @if($assignment->exists) @method('PUT') @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Դասախոս <sup class="text-danger">*</sup></label>
            <select name="teacher_id" class="form-select" required>
                <option value="">-ընտրել-</option>
                @foreach($teachers as $t)
                    <option value="{{ $t->id }}" @selected(old('teacher_id', $assignment->teacher_id) == $t->id)>{{ $t->fullName() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Առարկա <sup class="text-danger">*</sup></label>
            <select name="subject_id" class="form-select" required>
                <option value="">-ընտրել-</option>
                @foreach($subjects as $s)
                    <option value="{{ $s->id }}" @selected(old('subject_id', $assignment->subject_id) == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Խումբ <sup class="text-danger">*</sup></label>
            <select name="group_id" class="form-select" required>
                <option value="">--</option>
                @foreach($groups as $g)
                    <option value="{{ $g->id }}" @selected(old('group_id', $assignment->group_id) == $g->id)>{{ $g->name }} ({{ $g->major->code }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
            <select name="academic_year_id" class="form-select" required>
                <option value="">--</option>
                @foreach($years as $y)
                    <option value="{{ $y->id }}" @selected(old('academic_year_id', $assignment->academic_year_id) == $y->id)>{{ $y->label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
            <select name="semester_id" class="form-select" required>
                <option value="">-ընտրել-</option>
                @foreach($semesters as $s)
                    <option value="{{ $s->id }}" @selected(old('semester_id', $assignment->semester_id) == $s->id)>{{ $s->academicYear->label }} — {{ ucfirst($s->name) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.course-assignments.index') }}">Չեղարկել</a>
</form>
@endsection
