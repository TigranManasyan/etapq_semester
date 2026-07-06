@extends('layouts.app')
@section('title', $major->exists ? 'Խմբագրել մասնագիտություն' : 'Նոր մասնագիտություն')

@section('content')
<h3>{{ $major->exists ? 'Խմբագրել մասնագիտություն' : 'Նոր մասնագիտություն' }}</h3>

<form method="POST" action="{{ $major->exists ? route('admin.majors.update', $major) : route('admin.majors.store') }}">
    @csrf
    @if($major->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Անվանում <sup class="text-danger">*</sup></label>
        <input name="name" value="{{ old('name', $major->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Կոդ <sup class="text-danger">*</sup></label>
        <input name="code" value="{{ old('code', $major->code) }}" class="form-control @error('code') is-invalid @enderror" required>
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Նկարագրություն</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $major->description) }}</textarea>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.majors.index') }}">Չեղարկել</a>
</form>
@endsection
