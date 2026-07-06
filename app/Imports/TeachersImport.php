<?php

namespace App\Imports;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TeachersImport implements ToCollection, WithHeadingRow
{
    use Importable;

    public array $results = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $data = $row->toArray();

            $validator = Validator::make($data, [
                'first_name' => ['required', 'string'],
                'last_name' => ['required', 'string'],
                'email' => ['required', 'email', 'unique:users,email'],
                'phone' => ['nullable', 'string'],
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

            $plainPassword = Str::random(10);

            try {
                DB::transaction(function () use ($data, $plainPassword) {
                    $user = User::create([
                        'name' => trim($data['first_name'].' '.$data['last_name']),
                        'email' => $data['email'],
                        'password' => Hash::make($plainPassword),
                        'role' => User::ROLE_TEACHER,
                    ]);

                    Teacher::create([
                        'user_id' => $user->id,
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'],
                        'phone' => $data['phone'] ?? null,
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
