<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $subjects = Subject::query()
            ->when($q, fn ($query) => $query->where(function ($qb) use ($q) {
                $qb->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.subjects.index', compact('subjects', 'q'));
    }

    public function create()
    {
        return view('admin.subjects.form', ['subject' => new Subject()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
        Subject::create($data);

        return $this->done($request, 'Առարկանշ ստեղծվեց.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.form', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $this->validateInput($request, $subject->id);
        $subject->update($data);

        return $this->done($request, 'Առարկան թարմացվեց.');
    }

    public function destroy(Request $request, Subject $subject)
    {
        $subject->delete();

        return $this->done($request, 'Առարկան ջնջվեց.');
    }

    protected function validateInput(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:32',
                'unique:subjects,code'.($ignoreId ? ",{$ignoreId}" : '')],
            'duration' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    protected function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.subjects.index')->with('status', $message);
    }
}
