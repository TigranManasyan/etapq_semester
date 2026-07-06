@extends('layouts.app')
@section('title', $subject->exists ? 'Խմբագրել առարկան' : 'Նոր առարկա')

@section('content')
<h3>{{ $subject->exists ? 'Խմբագրել առարկան' : 'Նոր առարկա' }}</h3>

<form method="POST" action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
    @csrf
    @if($subject->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Անվանում <sup class="text-danger">*</sup></label>
        <input name="name" value="{{ old('name', $subject->name) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Կոդ <sup class="text-danger">*</sup></label>
        <input name="code" value="{{ old('code', $subject->code) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label" >Տևողություն <sup class="text-danger">*</sup></label>
        <input type="number" min="0"   name="duration" value="{{ old('duration', $subject->duration) }}" class="form-control">
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.subjects.index') }}">Չեղարկել</a>
</form>
@endsection
