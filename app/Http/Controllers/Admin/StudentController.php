<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $students = Student::with(['user', 'group.major'])
            ->when($q, fn ($qb) => $qb->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('student_id_number', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%"));
            }))
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', compact('students', 'q'));
    }

    public function create()
    {
        return view('admin.students.form', [
            'student' => new Student(),
            'groups' => Group::with('major')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'group_id' => ['required', 'exists:groups,id'],
            'student_id_number' => ['required', 'string', 'unique:students,student_id_number'],
        ]);

        $plain = Str::random(10);

        $student = DB::transaction(function () use ($data, $plain) {
            $user = User::create([
                'name' => trim("{$data['first_name']} {$data['last_name']}"),
                'email' => $data['email'],
                'password' => Hash::make($plain),
                'role' => User::ROLE_STUDENT,
            ]);

            return Student::create([
                'user_id' => $user->id,
                'group_id' => $data['group_id'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'student_id_number' => $data['student_id_number'],
            ]);
        });

        $message = "Student created. Temporary password: {$plain}";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'data' => $student]);
        }

        return redirect()->route('admin.students.index')->with('status', $message);
    }

    public function edit(Student $student)
    {
        $student->load('user');

        return view('admin.students.form', [
            'student' => $student,
            'groups' => Group::with('major')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->load('user');

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', "unique:users,email,{$student->user_id}"],
            'group_id' => ['required', 'exists:groups,id'],
            'student_id_number' => ['required', 'string', "unique:students,student_id_number,{$student->id}"],
            'reset_password' => ['nullable', 'boolean'],
        ]);

        $newPassword = null;

        DB::transaction(function () use ($student, $data, &$newPassword) {
            $student->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'group_id' => $data['group_id'],
                'student_id_number' => $data['student_id_number'],
            ]);

            $updates = [
                'name' => trim("{$data['first_name']} {$data['last_name']}"),
                'email' => $data['email'],
            ];

            if (! empty($data['reset_password'])) {
                $newPassword = Str::random(10);
                $updates['password'] = Hash::make($newPassword);
            }

            $student->user->update($updates);
        });

        $message = $newPassword
            ? "Ուսանողը թարմացվեց. Նոր ժամանակավոր գաղտնաբառ: {$newPassword}"
            : 'Ուսանողը թարմացվեց.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.students.index')->with('status', $message);
    }

    public function destroy(Request $request, Student $student)
    {
        DB::transaction(function () use ($student) {
            $userId = $student->user_id;
            $student->delete();
            User::where('id', $userId)->delete();
        });

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Ուսանողը ջնջվեց.']);
        }

        return redirect()->route('admin.students.index')->with('status', 'Ուսանողը ջնջվեց.');
    }
}
