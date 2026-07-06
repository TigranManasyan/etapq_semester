@extends('layouts.app')
@section('title', $year->exists ? 'Խմբագրել ուսումնական տարի' : 'Նոր ուսումնական տարի')

@section('content')
<h3>{{ $year->exists ? 'Խմբագրել ուսումնական տարի' : 'Նոր ուսումնական տարի' }}</h3>

<form method="POST" action="{{ $year->exists ? route('admin.academic-years.update', $year) : route('admin.academic-years.store') }}">
    @csrf
    @if($year->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Վերնագիր (օրինակ. 2025-2026) <sup class="text-danger">*</sup></label>
        <input name="label" value="{{ old('label', $year->label) }}" class="form-control" required>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Սկսվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="starts_on" value="{{ old('starts_on', optional($year->starts_on)->toDateString()) }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ավարտվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="ends_on" value="{{ old('ends_on', optional($year->ends_on)->toDateString()) }}" class="form-control" required>
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked(old('is_active', $year->is_active))>
        <label class="form-check-label" for="active">Նշել որպես ակտիվ</label>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.academic-years.index') }}">Չեղարկել</a>
</form>
@endsection
