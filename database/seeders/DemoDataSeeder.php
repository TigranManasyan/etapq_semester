<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\CourseAssignment;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Major;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $major = Major::firstOrCreate(
            ['code' => 'CS'],
            ['name' => 'Computer Science', 'description' => 'Software & systems.']
        );

        $year = AcademicYear::firstOrCreate(
            ['label' => '2025-2026'],
            ['starts_on' => '2025-09-01', 'ends_on' => '2026-06-30', 'is_active' => true]
        );

        $fall = Semester::firstOrCreate(
            ['academic_year_id' => $year->id, 'name' => Semester::FALL],
            ['starts_on' => '2025-09-01', 'ends_on' => '2026-01-15', 'is_active' => true]
        );

        $group = Group::firstOrCreate(
            ['major_id' => $major->id, 'name' => 'CS-101'],
            ['enrollment_year' => 2025]
        );

        // Teacher
        $teacherUser = User::firstOrCreate(
            ['email' => 'teacher@example.com'],
            ['name' => 'Anna Petrosyan', 'password' => Hash::make('password'), 'role' => User::ROLE_TEACHER]
        );
        $teacher = Teacher::firstOrCreate(
            ['user_id' => $teacherUser->id],
            ['first_name' => 'Anna', 'last_name' => 'Petrosyan', 'hired_at' => '2020-09-01']
        );

        // Two students
        $studentDefs = [
            ['email' => 'student1@example.com', 'first' => 'Hayk', 'last' => 'Sargsyan', 'idn' => 'CS25001'],
            ['email' => 'student2@example.com', 'first' => 'Mariam', 'last' => 'Hovhannisyan', 'idn' => 'CS25002'],
        ];
        foreach ($studentDefs as $def) {
            $u = User::firstOrCreate(
                ['email' => $def['email']],
                ['name' => "{$def['first']} {$def['last']}", 'password' => Hash::make('password'), 'role' => User::ROLE_STUDENT]
            );
            Student::firstOrCreate(
                ['user_id' => $u->id],
                [
                    'group_id' => $group->id,
                    'first_name' => $def['first'],
                    'last_name' => $def['last'],
                    'student_id_number' => $def['idn'],
                ]
            );
        }

        // A couple of subjects
        $algo = Subject::firstOrCreate(['code' => 'CS101'], ['name' => 'Algorithms', 'credits' => 5]);
        $db = Subject::firstOrCreate(['code' => 'CS102'], ['name' => 'Databases', 'credits' => 4]);

        // Two assignments for the same teacher / group / term
        $algoAssign = CourseAssignment::firstOrCreate([
            'teacher_id' => $teacher->id,
            'subject_id' => $algo->id,
            'group_id' => $group->id,
            'academic_year_id' => $year->id,
            'semester_id' => $fall->id,
        ]);

        CourseAssignment::firstOrCreate([
            'teacher_id' => $teacher->id,
            'subject_id' => $db->id,
            'group_id' => $group->id,
            'academic_year_id' => $year->id,
            'semester_id' => $fall->id,
        ]);

        // One pre-existing grade so the student view has something to show.
        $firstStudent = Student::where('student_id_number', 'CS25001')->first();
        if ($firstStudent) {
            Grade::firstOrCreate(
                ['course_assignment_id' => $algoAssign->id, 'student_id' => $firstStudent->id],
                ['grade' => 8.50]
            );
        }
    }
}
