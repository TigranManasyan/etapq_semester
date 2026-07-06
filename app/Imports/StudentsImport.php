<?php

namespace App\Imports;

use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToCollection, WithHeadingRow
{
    use Importable;

    /**
     * Per-row outcomes: ['row' => int, 'status' => 'created'|'failed', 'errors' => array,
     *                    'email' => string, 'password' => string|null].
     */
    public array $results = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // header row offset
            $data = $row->toArray();

            $validator = Validator::make($data, [
                'first_name' => ['required', 'string'],
                'last_name' => ['required', 'string'],
                'email' => ['required', 'email', 'unique:users,email'],
                'student_id_number' => ['required', 'string', 'unique:students,student_id_number'],
                'group_name' => ['required', 'string'],
                'major_code' => ['required', 'string'],
            ]);

            if ($validator->fails()) {
                $this->results[] = [
                    'row' => $rowNumber,
                    'status' => 'failed',
                    'errors' => $validator->errors()->all(),
                    'email' => $data['email'] ?? null,
                    'password' => null,
                ];
                continue;
            }

            $group = Group::whereHas('major', fn ($q) => $q->where('code', $data['major_code']))
                ->where('name', $data['group_name'])
                ->first();

            if (! $group) {
                $this->results[] = [
                    'row' => $rowNumber,
                    'status' => 'failed',
                    'errors' => ["Group '{$data['group_name']}' in major '{$data['major_code']}' not found."],
                    'email' => $data['email'],
                    'password' => null,
                ];
                continue;
            }

            $plainPassword = Str::random(10);

            try {
                DB::transaction(function () use ($data, $group, $plainPassword) {
                    $user = User::create([
                        'name' => trim($data['first_name'].' '.$data['last_name']),
                        'email' => $data['email'],
                        'password' => Hash::make($plainPassword),
                        'role' => User::ROLE_STUDENT,
                    ]);

                    Student::create([
                        'user_id' => $user->id,
                        'group_id' => $group->id,
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'],
                        'student_id_number' => $data['student_id_number'],
                    ]);
                });

                $this->results[] = [
                    'row' => $rowNumber,
                    'status' => 'created',
                    'errors' => [],
                    'email' => $data['email'],
                    'password' => $plainPassword,
                ];
            } catch (\Throwable $e) {
                $this->results[] = [
                    'row' => $rowNumber,
                    'status' => 'failed',
                    'errors' => [$e->getMessage()],
                    'email' => $data['email'],
                    'password' => null,
                ];
            }
        }
    }
}
