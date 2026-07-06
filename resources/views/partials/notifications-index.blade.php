@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<h3>All notifications</h3>

<table class="table table-striped">
    <thead><tr><th>When</th><th>Title</th><th>Body</th><th>Status</th></tr></thead>
    <tbody>
        @forelse($notifications as $n)
            <tr>
                <td>{{ $n->created_at->diffForHumans() }}</td>
                <td>{{ $n->data['title'] ?? '' }}</td>
                <td>{{ $n->data['body'] ?? '' }}</td>
                <td>@if($n->read_at)<span class="text-muted">Read</span>@else<span class="badge bg-primary">Unread</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Nothing here.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $notifications->links() }}
@endsection
