<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationBroadcast;
use App\Services\NotificationBroadcastService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BroadcastController extends Controller
{
    public function index()
    {
        $broadcasts = NotificationBroadcast::with('author')
            ->latest()
            ->paginate(15);

        return view('admin.notifications.index', compact('broadcasts'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request, NotificationBroadcastService $service)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'audience' => ['required', Rule::in([
                NotificationBroadcast::AUDIENCE_ALL,
                NotificationBroadcast::AUDIENCE_STUDENTS,
                NotificationBroadcast::AUDIENCE_TEACHERS,
            ])],
        ]);

        $service->dispatch($data, $request->user());
    

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Ծանուցումը ստեղծվեց.']);
        }

        return redirect()->route('admin.broadcasts.index')->with('status', 'Ծանուցումը ստեղծվեց.');
    }
}
