@extends('layouts.app')
@section('title', 'My groups')

@section('content')
<h3>Իմ խմբերը</h3>

@if($grouped->isEmpty())
    <p class="text-muted">Դուք չունեք խումբ:</p>
@endif

@foreach($grouped as $majorName => $byGroup)
    <h5 class="mt-4">{{ $majorName }}</h5>
    @foreach($byGroup as $groupName => $assignments)
        <div class="card mb-3">
            <div class="card-header"><strong>{{ $groupName }}</strong></div>
            <div class="list-group list-group-flush">
                @foreach($assignments as $a)
                    <a href="{{ route('teacher.assignments.show', $a) }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>
                            {{ $a->subject->name }}
                            <small class="text-muted">— {{ $a->academicYear->label }} {{ ucfirst($a->semester->name) }}</small>
                        </span>
                        @if($a->is_locked)
                            <span class="badge bg-secondary">Locked</span>
                        @else
                            <span class="badge bg-success">Բացել</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
@endforeach
@endsection
