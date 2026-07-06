@extends('layouts.app')
@section('title', $semester->exists ? 'Կիսամյակ խմբագրել' : 'Նոր կիսամյակ')

@section('content')
<h3>{{ $semester->exists ? 'Կիսամյակ խմբագրել' : 'Նոր կիսամյակ' }}</h3>

<form method="POST" action="{{ $semester->exists ? route('admin.semesters.update', $semester) : route('admin.semesters.store') }}">
    @csrf
    @if($semester->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
        <select name="academic_year_id" class="form-select" required>
            <option value="">-- ընտրել --</option>
            @foreach($years as $year)
                <option value="{{ $year->id }}" @selected(old('academic_year_id', $semester->academic_year_id) == $year->id)>{{ $year->label }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
        <select name="name" class="form-select" required>
            <option value="">--</option>
            <option value="1" @selected(old('name', $semester->name) === '1')>1</option>
            <option value="2" @selected(old('name', $semester->name) === '2')>2</option>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Սկսվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="starts_on" value="{{ old('starts_on', optional($semester->starts_on)->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ավարտվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="ends_on" value="{{ old('ends_on', optional($semester->ends_on)->toDateString()) }}" class="form-control">
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked(old('is_active', $semester->is_active))>
        <label class="form-check-label" for="active">Ակտիվ</label>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.semesters.index') }}">Չեղարկել</a>
</form>
@endsection
