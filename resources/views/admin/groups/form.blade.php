@extends('layouts.app')
@section('title', $group->exists ? 'Խմբագրել խումբ' : 'Նոր խումբ')

@section('content')
<h3>{{ $group->exists ? 'Խմբագրել խումբ' : 'Նոր խումբ' }}</h3>

<form method="POST" action="{{ $group->exists ? route('admin.groups.update', $group) : route('admin.groups.store') }}">
    @csrf
    @if($group->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Անվանում <sup class="text-danger">*</sup></label>
        <input name="name" value="{{ old('name', $group->name) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Մասնագիտություն <sup class="text-danger">*</sup></label>
        <select name="major_id" class="form-select" required>
            <option value="">--</option>
            @foreach($majors as $m)
                <option value="{{ $m->id }}" @selected(old('major_id', $group->major_id) == $m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
    </div> 
    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.groups.index') }}">Չեղարկել</a>
</form>
@endsection
