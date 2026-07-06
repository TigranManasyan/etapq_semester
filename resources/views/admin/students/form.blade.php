@extends('layouts.app')
@section('title', $student->exists ? 'Խմբագրել ուսանող' : 'Նոր ուսանող')

@section('content')
<h3>{{ $student->exists ? 'Խմբագրել ուսանող' : 'Նոր ուսանող' }}</h3>

<form method="POST" action="{{ $student->exists ? route('admin.students.update', $student) : route('admin.students.store') }}">
    @csrf
    @if($student->exists) @method('PUT') @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Անուն <sup class="text-danger">*</sup></label>
            <input name="first_name" value="{{ old('first_name', $student->first_name) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ազգանուն <sup class="text-danger">*</sup></label>
            <input name="last_name" value="{{ old('last_name', $student->last_name) }}" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Էլ․ հասցե <sup class="text-danger">*</sup></label>
        <input type="email" name="email" value="{{ old('email', $student->user?->email) }}" class="form-control" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Ուսանողի ID # <sup class="text-danger">*</sup></label>
            <input name="student_id_number" value="{{ old('student_id_number', $student->student_id_number) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Խումբ <sup class="text-danger">*</sup></label>
            <select name="group_id" class="form-select" required>
                <option value="">--</option>
                @foreach($groups as $g)
                    <option value="{{ $g->id }}" @selected(old('group_id', $student->group_id) == $g->id)>{{ $g->name }} ({{ $g->major->code }})</option>
                @endforeach
            </select>
        </div>
    </div>
    @if($student->exists)
        <div class="form-check mb-3">
            <input type="hidden" name="reset_password" value="0">
            <input class="form-check-input" type="checkbox" name="reset_password" value="1" id="reset">
            <label class="form-check-label" for="reset">Վերագործարկել գաղտնաբառը</label>
        </div>
    @endif
    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.students.index') }}">Չեղարկել</a>
</form>
@endsection
