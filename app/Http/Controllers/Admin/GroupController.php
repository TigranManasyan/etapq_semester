<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Major;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $groups = Group::with('major')
            ->when($q, fn ($qb) => $qb->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.groups.index', compact('groups', 'q'));
    }

    public function create()
    {
        return view('admin.groups.form', [
            'group' => new Group(),
            'majors' => Major::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
        Group::create($data);

        return $this->done($request, 'Խումբը ստեղծվեց.');
    }

    public function edit(Group $group)
    {
        return view('admin.groups.form', [
            'group' => $group,
            'majors' => Major::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Group $group)
    {
        $data = $this->validateInput($request, $group->id);
        $group->update($data);

        return $this->done($request, 'Խումբը թարմացվեց.');
    }

    public function destroy(Request $request, Group $group)
    {
        if ($group->students()->exists()) {
            $msg = 'Cannot delete a group with students.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }

            return redirect()->route('admin.groups.index')->withErrors(['delete' => $msg]);
        }

        $group->delete();

        return $this->done($request, 'Խումբը ջնջվեց.');
    }

    protected function validateInput(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:64'],
            'major_id' => ['required', 'exists:majors,id'],
        ]);
    }

    protected function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.groups.index')->with('status', $message);
    }
}
