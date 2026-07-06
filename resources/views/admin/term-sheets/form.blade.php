@extends('layouts.app')
@section('title', 'Ամփոփագիր')

@section('content')
<h3>Կիսամյակաին գնահատման թերթիկ</h3>

<form method="GET" action="{{ route('admin.term-sheets.show') }}" id="sheet-form" class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Խումբ <sup class="text-danger">*</sup></label>
        <select name="group_id" class="form-select" required>
            <option value="">-ընտրել-</option>
            @foreach($groups as $g)
                <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->major->code }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
        <select name="academic_year_id" class="form-select" required>
            <option value="">-ընտրել-</option>
            @foreach($years as $y)
                <option value="{{ $y->id }}">{{ $y->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
        <select name="semester_id" class="form-select" required>
            <option value="">-ընտրել-</option>
            @foreach($semesters as $s)
                <option value="{{ $s->id }}">{{ $s->academicYear->label }} — {{ ucfirst($s->name) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-primary">Տեսնել</button>
        <button class="btn btn-outline-danger" type="button" id="export-pdf">Բեռնել PDF</button>
        <button class="btn btn-outline-success" type="button" id="export-excel">Բեռնել Excel</button>
    </div>
</form>

@push('scripts')
<script>
document.getElementById('export-pdf').addEventListener('click', function () {
    const form = document.getElementById('sheet-form');
    form.action = "{{ route('admin.term-sheets.pdf') }}";
    form.submit();
    form.action = "{{ route('admin.term-sheets.show') }}";
});
document.getElementById('export-excel').addEventListener('click', function () {
    const form = document.getElementById('sheet-form');
    form.action = "{{ route('admin.term-sheets.excel') }}";
    form.submit();
    form.action = "{{ route('admin.term-sheets.show') }}";
});
</script>
@endpush
@endsection
