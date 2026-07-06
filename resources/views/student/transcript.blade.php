@extends('layouts.app')
@section('title', 'Transcript')

@section('content')
<a href="{{ route('student.dashboard') }}" class="text-decoration-none">&larr; Հետ գնալ</a>

<h3 class="mt-2">
    Ամփոփոագիր — {{ $year->label }} {{ ucfirst($semester->name) }}
</h3>
<p class="text-muted">{{ $student->fullName() }} · {{ $student->group->name }} ({{ $student->group->major->name }})</p>

<table class="table table-striped">
    <thead><tr><th>Առարկա</th><th>Դասախոս</th><th style="width:120px;">Գնահատական</th></tr></thead>
    <tbody>
        @forelse($rows as $row)
            <tr>
                <td>{{ $row['subject']->name }} <small class="text-muted">({{ $row['subject']->code }})</small></td>
                <td>{{ $row['teacher']->fullName() }}</td>
                <td>{{ $row['grade'] === null ? '—' : $row['grade'] }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Այս կիսամյակում ձեր խմբին չի դասավորվել առարկաներ:</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
