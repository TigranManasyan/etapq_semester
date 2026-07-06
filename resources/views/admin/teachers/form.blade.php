@extends('layouts.app')
@section('title', $teacher->exists ? 'Խմբագրել դասախոս' : 'Նոր դասախոս')

@section('content')
<h3>{{ $teacher->exists ? 'Խմբագրել դասախոս' : 'Նոր դասախոս' }}</h3>

<form method="POST" action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}">
    @csrf
    @if($teacher->exists) @method('PUT') @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Անուն <sup class="text-danger">*</sup></label>
            <input name="first_name" value="{{ old('first_name', $teacher->first_name) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ազգանուն <sup class="text-danger">*</sup></label>
            <input name="last_name" value="{{ old('last_name', $teacher->last_name) }}" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">էլ․ հասցե <sup class="text-danger">*</sup></label>
        <input type="email" name="email" value="{{ old('email', $teacher->user?->email) }}" class="form-control" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Հեռախոս <sup class="text-danger">*</sup></label>
            <input name="phone" value="{{ old('phone', $teacher->phone) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Աշխատակից է <sup class="text-danger">*</sup></label>
            <input type="date" name="hired_at" value="{{ old('hired_at', optional($teacher->hired_at)->toDateString()) }}" class="form-control" required>
        </div>
    </div>

    @if($teacher->exists)
        <div class="form-check mb-3">
            <input type="hidden" name="reset_password" value="0">
            <input class="form-check-input" type="checkbox" name="reset_password" value="1" id="reset">
            <label class="form-check-label" for="reset">Վերականգնել գաղտնաբառը</label>
        </div>
    @endif

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.teachers.index') }}">Չեղարկել</a>
</form>
@endsection
