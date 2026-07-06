@extends('layouts.app')
@section('title', 'Ամփոփագիր — '.$sheet['group']->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">
        {{ $sheet['group']->name }}
        <small class="text-muted">({{ $sheet['group']->major->name }})</small>
        — {{ $sheet['year']->label }} {{ ucfirst($sheet['semester']->name) }}
    </h3>
    <div>
        <a class="btn btn-outline-danger btn-sm"
           href="{{ route('admin.term-sheets.pdf', ['group_id' => $sheet['group']->id, 'academic_year_id' => $sheet['year']->id, 'semester_id' => $sheet['semester']->id]) }}">PDF</a>
        <a class="btn btn-outline-success btn-sm"
           href="{{ route('admin.term-sheets.excel', ['group_id' => $sheet['group']->id, 'academic_year_id' => $sheet['year']->id, 'semester_id' => $sheet['semester']->id]) }}">Excel</a>
    </div>
</div>

<p class="text-muted small">Ադմինները կարող են խմբագրել ցանկացած սյունը ուղղակի կլիկելով և պահպանել փոփոխությունները դուրս գալով</p>

<div class="table-responsive">
<table class="table table-bordered table-sm" id="term-sheet">
    <thead class="table-light">
        <tr>
            <th style="width: 40px;">#</th>
            <th style="width:300px">Ուսանող</th>
            @foreach($sheet['subjects'] as $subject)
                <th style="width:40px" title="{{ $subject->name }}">
                    <span style="text-align: center;">{{ $subject->code ?: $subject->name }}</span>
                </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse($sheet['students'] as $i => $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->fullName() }}</td>
                @foreach($sheet['subjects'] as $subject)
                    @php
                        $assignment = $sheet['assignmentsBySubject'][$subject->id] ?? null;
                        $grade = $sheet['grades'][$student->id][$subject->id] ?? null;
                    @endphp
                    <td>
                        @if($assignment)
                            <input type="number"  min="2" max="10"
                                   value="{{ $grade !== null ? $grade : '' }}"
                                   class="form-control form-control-sm grade-input"
                                   data-assignment="{{ $assignment->id }}"
                                   data-student="{{ $student->id }}">
                        @else
                            —
                        @endif
                    </td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ 2 + $sheet['subjects']->count() }}" class="text-center text-muted">Այս խմբում ուսանողներ չկան.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

@push('scripts')
<script>
document.querySelectorAll('.grade-input').forEach(function (input) {
    input.addEventListener('blur', function () {
        const value = input.value === '' ? null : parseFloat(input.value);
        $.ajax({
            url: "{{ route('admin.term-sheets.grade') }}",
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                course_assignment_id: input.dataset.assignment,
                student_id: input.dataset.student,
                grade: value
            }
        }).done(function () {
            window.toast('Saved', 'success');
        }).fail(function (xhr) {
            window.toast(xhr.responseJSON?.message || 'Save failed', 'error');
        });
    });
});
</script>
@endpush
@endsection
