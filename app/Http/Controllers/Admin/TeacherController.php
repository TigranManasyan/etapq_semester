<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $teachers = Teacher::with('user')
            ->when($q, fn ($qb) => $qb->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%"));
            }))
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.teachers.index', compact('teachers', 'q'));
    }

    public function create()
    {
        return view('admin.teachers.form', ['teacher' => new Teacher()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'hired_at' => ['nullable', 'date'],
        ]);

        $plain = Str::random(10);

        $teacher = DB::transaction(function () use ($data, $plain) {
            $user = User::create([
                'name' => trim("{$data['first_name']} {$data['last_name']}"),
                'email' => $data['email'],
                'password' => Hash::make($plain),
                'role' => User::ROLE_TEACHER,
            ]);

            return Teacher::create([
                'user_id' => $user->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'] ?? null,
                'hired_at' => $data['hired_at'] ?? null,
            ]);
        });

        $message = "Դասախոսը ստեղծվեց. Ժամանակավոր գաղտնաբառ: {$plain}";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'data' => $teacher]);
        }

        return redirect()->route('admin.teachers.index')->with('status', $message);
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');

        return view('admin.teachers.form', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->load('user');

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', "unique:users,email,{$teacher->user_id}"],
            'phone' => ['nullable', 'string', 'max:32'],
            'hired_at' => ['nullable', 'date'],
            'reset_password' => ['nullable', 'boolean'],
        ]);

        $newPassword = null;

        DB::transaction(function () use ($teacher, $data, &$newPassword) {
            $teacher->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'] ?? null,
                'hired_at' => $data['hired_at'] ?? null,
            ]);

            $updates = [
                'name' => trim("{$data['first_name']} {$data['last_name']}"),
                'email' => $data['email'],
            ];

            if (! empty($data['reset_password'])) {
                $newPassword = Str::random(10);
                $updates['password'] = Hash::make($newPassword);
            }

            $teacher->user->update($updates);
        });

        $message = $newPassword
            ? "Դասախոսը թարմացվեց. Նոր ժամանակավոր գաղտնաբառ: {$newPassword}"
            : 'Դասախոսը թարմացվեց.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.teachers.index')->with('status', $message);
    }

    public function destroy(Request $request, Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $userId = $teacher->user_id;
            $teacher->delete();
            User::where('id', $userId)->delete();
        });

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Դասախոսը ջնջվեց.']);
        }

        return redirect()->route('admin.teachers.index')->with('status', 'Դասախոսը ջնջվեց.');
    }
}
