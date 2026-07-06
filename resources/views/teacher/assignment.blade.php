@extends('layouts.app')
@section('title', $assignment->subject->name)

@section('content')
<a href="{{ route('teacher.dashboard') }}" class="text-decoration-none">&larr; Հետ գնալ</a>

<h3 class="mt-2">
    {{ $assignment->subject->name }}
    <small class="text-muted">— {{ $assignment->group->name }} · {{ $assignment->academicYear->label }} {{ ucfirst($assignment->semester->name) }}</small>
</h3>

@if($assignment->is_locked)
    <div class="alert alert-warning">
        <strong>Արդեն գնահատված է.</strong> Կապ հաստատեք ադմինի հետ խմբագրելու համար.
        Locked at: {{ $assignment->locked_at?->toDateTimeString() }}
    </div>
@endif

<table class="table table-bordered">
    <thead class="table-light">
        <tr><th style="width:40px;">#</th><th>Ուսանող</th><th style="width: 160px;">Գնահատական (0–10)</th></tr>
    </thead>
    <tbody>
        @foreach($students as $student)
            @php 
                $row = $grades->get($student->id); 
                $value = $row?->grade; 
                @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->fullName() }}</td>
                <td>
                    <input @if($value !== null) disabled @endif type="number"  min="0" max="10"
                               class="form-control form-control-sm js-grade"
                               value="{{ $value !== null ? $value : '' }}"
                               data-student="{{ $student->id }}">
                    
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@unless($assignment->is_locked)
    <button id="lock-btn" class="btn btn-success">Պահպանել</button>
    <span class="text-muted small ms-2">Պահպանելուց հետո միայն ադմինիստրատորը կարող է փոխել գնահատականները.</span>
@endunless

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
const upsertUrl = "{{ route('teacher.assignments.grades', $assignment) }}";
const lockUrl = "{{ route('teacher.assignments.lock', $assignment) }}";
const csrf = $('meta[name="csrf-token"]').attr('content');

document.querySelectorAll('.js-grade').forEach(function (input) {
    input.addEventListener('blur', function () {
        const value = input.value === '' ? null : input.value;
        $.ajax({
            url: upsertUrl,
            method: 'POST',
            data: { _token: csrf, student_id: input.dataset.student, grade: value }
        })
            .done(function () { window.toast('Պահպանված է', 'success'); })
            .fail(function (xhr) { window.toast(xhr.responseJSON?.message || 'Ձախողում', 'error'); });
    });
});

const lockBtn = document.getElementById('lock-btn');
if (lockBtn) {
    lockBtn.addEventListener('click', function () {
        Swal.fire({
            title: 'Lock this sheet?',
            text: 'After locking, you will not be able to change grades. Only admin can edit.',
            icon: 'warning', showCancelButton: true, confirmButtonText: 'Lock'
        }).then(function (res) {
            if (! res.isConfirmed) return;
            $.ajax({ url: lockUrl, method: 'POST', data: { _token: csrf } })
                .done(function () { window.location.reload(); })
                .fail(function (xhr) { window.toast(xhr.responseJSON?.message || 'Could not lock', 'error'); });
        });
    });
}
</script>
@endpush
@endsection
