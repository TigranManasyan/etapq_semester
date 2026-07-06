<?php

namespace App\Exports;

use App\Models\AcademicYear;
use App\Models\Group;
use App\Models\Semester;
use App\Services\GradeSheetService;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TermSheetExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected Group $group,
        protected AcademicYear $year,
        protected Semester $semester,
        protected GradeSheetService $service,
    ) {
    }

    public function title(): string
    {
        return substr($this->group->name.'-'.$this->year->label.'-'.$this->semester->name, 0, 30);
    }

    public function headings(): array
    {
        $sheet = $this->service->build($this->group, $this->year, $this->semester);

        $headings = ['#', 'Student'];
        foreach ($sheet['subjects'] as $subject) {
            $headings[] = $subject->code ?: $subject->name;
        }

        return $headings;
    }

    public function array(): array
    {
        $sheet = $this->service->build($this->group, $this->year, $this->semester);

        $rows = [];
        $i = 1;
        foreach ($sheet['students'] as $student) {
            $row = [$i++, $student->fullName()];
            foreach ($sheet['subjects'] as $subject) {
                $grade = $sheet['grades'][$student->id][$subject->id] ?? null;
                $row[] = $grade === null ? '—' : number_format($grade, 2);
            }
            $rows[] = $row;
        }

        return $rows;
    }
}
