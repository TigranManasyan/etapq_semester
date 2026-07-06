<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $majors = Major::query()
            ->when($q, fn ($query) => $query->where(function ($qb) use ($q) {
                $qb->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.majors.index', compact('majors', 'q'));
    }

    public function create()
    {
        return view('admin.majors.form', ['major' => new Major()]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $this->validateInput($request);
        $major = Major::create($data);

        return $this->respond($request, $major, 'Մասնագիտությունը ստեղծվեց.');
    }

    public function edit(Major $major)
    {
        return view('admin.majors.form', compact('major'));
    }

    public function update(Request $request, Major $major): JsonResponse|RedirectResponse
    {
        $data = $this->validateInput($request, $major->id);
        $major->update($data);

        return $this->respond($request, $major, 'Մասնագիտությունը թարմացվեց.');
    }

    public function destroy(Request $request, Major $major): JsonResponse|RedirectResponse
    {
        $major->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Մասնագիտությունը ջնջվեց.']);
        }

        return redirect()->route('admin.majors.index')->with('status', 'Մասնագիտությունը ջնջվեց.');
    }

    protected function validateInput(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:32',
                'unique:majors,code'.($ignoreId ? ",{$ignoreId}" : '')],
            'description' => ['nullable', 'string'],
        ]);
    }

    protected function respond(Request $request, Major $major, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'data' => $major, 'message' => $message]);
        }

        return redirect()->route('admin.majors.index')->with('status', $message);
    }
}
