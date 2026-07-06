# Academic Records — Term Summary Management System

Laravel 10 application for managing academic majors, groups, teachers, students,
course assignments, term grade sheets, and broadcast notifications. Three roles:
**Admin**, **Teacher**, **Student** — all sharing a single auth table with a `role` column.

## Stack

- Laravel 10 (PHP 8.1+)
- Blade + jQuery AJAX + SweetAlert2 + Bootstrap 5
- MySQL 8
- `barryvdh/laravel-dompdf` (PDF), `maatwebsite/excel` (Excel + CSV import)
- Pusher protocol for real-time broadcast (works with hosted Pusher or self-hosted `beyondcode/laravel-websockets`)

## Setup

```bash
# 1. Install PHP deps
composer install

# 2. Copy and edit env, then generate key
cp .env.example .env
php artisan key:generate

# 3. Create the MySQL database
mysql -uroot -e "CREATE DATABASE academic_records CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Edit .env to set DB_DATABASE / DB_USERNAME / DB_PASSWORD

# 4. Migrate & seed (creates admin@example.com / teacher@example.com / student[1,2]@example.com — all password = "password")
php artisan migrate --seed

# 5. Front-end deps + build
npm install
npm run dev      # or npm run build for production
```

## Run

Open three terminals:

```bash
php artisan serve              # http://localhost:8000
npm run dev                    # Vite dev server (hot reload)

# Real-time notifications: either set hosted Pusher credentials in .env,
# or run beyondcode/laravel-websockets and point PUSHER_HOST=127.0.0.1, PUSHER_PORT=6001, PUSHER_SCHEME=http.
```

## Seeded accounts

| Role    | Email                  | Password |
|---------|------------------------|----------|
| Admin   | admin@example.com      | password |
| Teacher | teacher@example.com    | password |
| Student | student1@example.com   | password |
| Student | student2@example.com   | password |

## CSV import column reference

`students.csv`:
```
first_name,last_name,email,student_id_number,major_code,group_name
Hayk,Sargsyan,hs@example.com,CS25010,CS,CS-101
```

`teachers.csv`:
```
first_name,last_name,email,phone
Anna,Petrosyan,anna@example.com,+374...
```

## Verification scenarios

1. **Admin smoke test** — log in as admin, walk through Majors → Years → Semesters → Subjects → Groups → Teachers → Students → Course Assignments. Each CRUD should work via standard forms with SweetAlert confirms on delete.
2. **Teacher flow** — log in as `teacher@example.com`. Dashboard shows the `CS-101` group with Algorithms + Databases. Open Algorithms, enter grades for both students, click *Save & lock sheet*. After lock, inputs become read-only.
3. **Student flow** — log in as `student1@example.com`. Pick `2025-2026` + `Fall`. Algorithms shows the saved grade; Databases shows `—`.
4. **Term sheet** — as admin, go to *Term Sheets*, pick CS-101 / 2025-2026 / Fall → see the matrix. Export PDF and Excel.
5. **Admin edits a locked sheet** — admin opens the *Term Sheets* view and changes a grade. Teacher view still locked, but the grade has changed.
6. **Bulk import** — upload a students CSV (use a row with a bad email or missing `major_code` to force an error). Result page reports successes + failures with row numbers and temporary passwords for created accounts.
7. **Broadcast** — as admin, create a broadcast targeting *Students only*. Student gets a real-time SweetAlert toast (via Reverb) and a badge in the bell. Teacher's bell stays empty.
8. **Authorization** — teacher hitting `/admin/majors` → 403. Student hitting `/teacher/dashboard` → 403.

## Project structure

```
app/
├── Exports/TermSheetExport.php
├── Http/Controllers/
│   ├── Admin/         (Major, AcademicYear, Semester, Subject, Teacher, Group,
│   │                   Student, CourseAssignment, TermSheet, Import, Broadcast)
│   ├── Auth/LoginController.php
│   ├── Teacher/       (Dashboard, Assignment, Grade)
│   ├── Student/       (Dashboard, Transcript)
│   └── NotificationController.php
├── Http/Middleware/EnsureUserHasRole.php
├── Imports/           (StudentsImport, TeachersImport)
├── Models/            (User, Major, AcademicYear, Semester, Group, Teacher,
│                       Student, Subject, CourseAssignment, Grade, NotificationBroadcast)
├── Notifications/BroadcastSent.php
├── Policies/          (CourseAssignmentPolicy, GradePolicy)
└── Services/          (GradeSheetService, NotificationBroadcastService)
database/
├── migrations/        (one per table)
└── seeders/           (AdminUserSeeder, DemoDataSeeder)
resources/
├── css/app.css        (Bootstrap + SweetAlert2)
├── js/
│   ├── app.js         (jQuery, AJAX defaults, delete-confirm)
│   ├── echo.js        (Laravel Echo + Reverb client)
│   └── notifications.js (bell dropdown + real-time toasts)
└── views/             (layouts, auth, admin, teacher, student, pdf)
routes/
├── web.php            (role-grouped routes)
└── channels.php       (private user notification channel)
```

## Grading scale

Decimal 0.00–10.00. Empty / missing grades render as `—` everywhere
(student transcript, term sheet, PDF, Excel).

## Notes

- Registration is disabled. Admins create all users; on creation a temporary
  password is generated and displayed once on screen (you'd want to email it
  in production by hooking into the relevant controllers).
- Locking is per `(teacher, subject, group, academic_year, semester)`. Admin
  bypasses all policies via `Gate::before` in `AuthServiceProvider`.
- Notifications are stored in the `notifications` table (Laravel default)
  and broadcast on private channel `App.Models.User.{id}`. Frontend uses
  Echo + Reverb plus a small polling fallback on page load.
