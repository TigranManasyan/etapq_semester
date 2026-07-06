@extends('layouts.app')
@section('title', 'Նոր ծանուցում')

@section('content')
<h3>Նոր ծանուցում</h3>

<form method="POST" action="{{ route('admin.broadcasts.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Լսարան <sup class="text-danger">*</sup></label>
        <select name="audience" class="form-select" required>
            <option value="all">Բոլորին</option>
            <option value="students">Միայն ուսանողներին</option>
            <option value="teachers">Միայն ուսուցիչներին</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Վերնագիր <sup class="text-danger">*</sup></label>
        <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Բովանդակություն <sup class="text-danger">*</sup></label>
        <textarea name="body" rows="5" class="form-control" required></textarea>
    </div>
    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="{{ route('admin.broadcasts.index') }}">Չեղարկել</a>
</form>
@endsection
