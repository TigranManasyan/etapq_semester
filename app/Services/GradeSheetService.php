<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\CourseAssignment;
use App\Models\Group;
use App\Models\Semester;
use Illuminate\Support\Collection;

class GradeSheetService
{
    /**
     * Build the matrix needed to render a term grade sheet.
     *
     * @return array{group: Group, year: AcademicYear, semester: Semester,
     *               students: Collection, subjects: Collection,
     *               assignmentsBySubject: array<int, CourseAssignment>,
     *               grades: array<int, array<int, float|null>>}
     */
    public function build(Group $group, AcademicYear $year, Semester $semester): array
    {
        $students = $group->students()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $assignments = CourseAssignment::with(['subject', 'teacher', 'grades'])
            ->where('group_id', $group->id)
            ->where('academic_year_id', $year->id)
            ->where('semester_id', $semester->id)
            ->get();

        $subjects = $assignments->map->subject->unique('id')->values();

        $assignmentsBySubject = $assignments->keyBy('subject_id')->all();

        $grades = [];
        foreach ($students as $student) {
            $grades[$student->id] = [];
            foreach ($subjects as $subject) {
                $assignment = $assignmentsBySubject[$subject->id] ?? null;
                $grade = null;
                if ($assignment) {
                    $row = $assignment->grades->firstWhere('student_id', $student->id);
                    $grade = $row?->grade !== null ? (float) $row->grade : null;
                }
                $grades[$student->id][$subject->id] = $grade;
            }
        }

        return [
            'group' => $group,
            'year' => $year,
            'semester' => $semester,
            'students' => $students,
            'subjects' => $subjects,
            'assignmentsBySubject' => $assignmentsBySubject,
            'grades' => $grades,
        ];
    }

    public function formatGrade(?float $grade): string
    {
        return $grade === null ? '—' : number_format($grade, 2);
    }
}
