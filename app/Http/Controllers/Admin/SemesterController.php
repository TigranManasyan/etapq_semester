<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SemesterController extends Controller
{
    public function index()
    {
        $semesters = Semester::with('academicYear')
            ->join('academic_years', 'semesters.academic_year_id', '=', 'academic_years.id')
            ->orderByDesc('academic_years.starts_on')
            ->orderBy('semesters.name')
            ->select('semesters.*')
            ->paginate(15);

        return view('admin.semesters.index', compact('semesters'));
    }

    public function create()
    {
        return view('admin.semesters.form', [
            'semester' => new Semester(),
            'years' => AcademicYear::orderByDesc('starts_on')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
        $semester = Semester::create($data);
        $this->ensureSingleActive($semester);

        return $this->done($request, 'Կիսամյակը ստեղծվեց.');
    }

    public function edit(Semester $semester)
    {
        return view('admin.semesters.form', [
            'semester' => $semester,
            'years' => AcademicYear::orderByDesc('starts_on')->get(),
        ]);
    }

    public function update(Request $request, Semester $semester)
    {
        $data = $this->validateInput($request, $semester->id);
        $semester->update($data);
        $this->ensureSingleActive($semester);

        return $this->done($request, 'Կիսամյակը թարմացվեց.');
    }

    public function destroy(Request $request, Semester $semester)
    {
        $semester->delete();

        return $this->done($request, 'Կիսամյակը ջնջվեց.');
    }

    protected function validateInput(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', Rule::in([1, 2]),
                Rule::unique('semesters')->where(fn ($q) => $q
                    ->where('academic_year_id', $request->input('academic_year_id')))
                    ->ignore($ignoreId),
            ],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after:starts_on'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    protected function ensureSingleActive(Semester $semester): void
    {
        if ($semester->is_active) {
            Semester::where('id', '!=', $semester->id)->update(['is_active' => false]);
        }
    }

    protected function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.semesters.index')->with('status', $message);
    }
}
