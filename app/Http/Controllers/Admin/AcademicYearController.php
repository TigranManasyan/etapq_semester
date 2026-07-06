<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderByDesc('starts_on')->paginate(15);

        return view('admin.academic-years.index', compact('years'));
    }

    public function create()
    {
        return view('admin.academic-years.form', ['year' => new AcademicYear()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
       
        $year = AcademicYear::create($data);
        $this->ensureSingleActive($year);

        return $this->done($request, 'Ուսումնական տարին ստեղծվեց.');
    }

    public function edit(AcademicYear $academic_year)
    {
        return view('admin.academic-years.form', ['year' => $academic_year]);
    }

    public function update(Request $request, AcademicYear $academic_year)
    {
        $data = $this->validateInput($request, $academic_year->id);
        $academic_year->update($data);
        $this->ensureSingleActive($academic_year);

        return $this->done($request, 'Ուսումնական տարին թարմացվեց.');
    }

    public function destroy(Request $request, AcademicYear $academic_year)
    {
        $academic_year->delete();

        return $this->done($request, 'Ուսումնական տարին ջնջվեց.');
    }

    protected function validateInput(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:32',
                'unique:academic_years,label'.($ignoreId ? ",{$ignoreId}" : '')],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'label.unique' => 'Ուսումնական տարվա նշումը արդեն գոյություն ունի։',
            'label.required' => 'Ուսումնական տարվա նշումը պարտադիր է։',
            'label.max' => 'Ուսումնական տարվա նշումը չի կարող լինել 32 նիշից երկար։',
            'starts_on.required' => 'Ուսումնական տարվա սկսվելու ամսաթիվը պարտադիր է։',
            'starts_on.date' => 'Ուսումնական տարվա սկսվելու ամսաթիվը պետք է լինի վավեր ամսաթիվ։',
            'ends_on.required' => 'Ուսումնական տարվա ավարտվելու ամսաթիվը պարտադիր է։',
            'ends_on.date' => 'Ուսումնական տարվա ավարտվելու ամսաթիվը պետք է լինի վավեր ամսաթիվ։',
            'ends_on.after' => 'Ուսումնական տարվա պետք է լրիվ լինի սկսվելուց հետո։',
            'is_active.boolean' => 'Ուսումնական տարվա ակտիվությունը պետք է լինի բուլյան տիպի։',

            
        ]);
    }

    protected function ensureSingleActive(AcademicYear $year): void
    {
        if ($year->is_active) {
            AcademicYear::where('id', '!=', $year->id)->update(['is_active' => false]);
        }
    }

    protected function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.academic-years.index')->with('status', $message);
    }
}
