@extends('layouts.app')
@section('title', 'Ծանուցումներ')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ծանուցումներ</h3>
    <a href="{{ route('admin.broadcasts.create') }}" class="btn btn-primary">+ Նոր ծանուցում</a>
</div>

<table class="table table-striped">
    <thead><tr><th>Ուղարկվել է</th><th>Լսարանը</th><th>Վերնագիր</th><th>Կարգավիճակ</th></tr></thead>
    <tbody>
        @forelse($broadcasts as $b)
            <tr>
                <td>{{ $b->created_at->diffForHumans() }}</td>
                <td><span class="badge bg-secondary">{{ $b->audience }}</span></td>
                <td>{{ $b->title }}<div class="small text-muted">{{ Str::limit($b->body, 120) }}</div></td>
                <td>{{ $b->author?->name }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Ծանուցումներ չեն գտնվել:</td></tr>
        @endforelse
    </tbody>
</table>
{{ $broadcasts->links() }}
@endsection
