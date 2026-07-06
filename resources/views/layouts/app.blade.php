<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth<meta name="user-id" content="{{ auth()->id() }}">@endauth
    <title>@yield('title', 'Academic Records')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
@auth
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">{{ config('app.name') }}</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.majors.index')) active @endif" href="{{ route('admin.majors.index') }}">Մասնագիտություն</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.academic-years.index')) active @endif" href="{{ route('admin.academic-years.index') }}">Տարիներ</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.semesters.index')) active @endif" href="{{ route('admin.semesters.index') }}">Կիսամյակներ</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.subjects.index')) active @endif" href="{{ route('admin.subjects.index') }}">Առարկա</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.teachers.index')) active @endif" href="{{ route('admin.teachers.index') }}">Դասախոս</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.groups.index')) active @endif" href="{{ route('admin.groups.index') }}">Խումբ</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.students.index')) active @endif" href="{{ route('admin.students.index') }}">Ուսանող</a></li>
                        <li class="nav-item "><a class="nav-link @if(Route::is('admin.course-assignments.index')) active @endif" href="{{ route('admin.course-assignments.index') }}">Դասաբաշխում</a></li>
                        <li class="nav-item @if(Route::is('admin.term-sheets.form')) active @endif"><a class="nav-link" href="{{ route('admin.term-sheets.form') }}">Ամփոփագիր</a></li>
                        {{-- <li class="nav-item"><a class="nav-link" href="{{ route('admin.imports.index') }}">Ներմուծումներ</a></li> --}}
                        {{-- <li class="nav-item"><a class="nav-link @if(Route::is('admin.broadcasts.index')) active @endif" href="{{ route('admin.broadcasts.index') }}">Ծանուցումներ</a></li> --}}
                    @endif

                    @if(auth()->user()->isTeacher())
                        <li class="nav-item"><a class="nav-link" href="{{ route('teacher.dashboard') }}">Իմ խմբերը</a></li>
                    @endif

                    @if(auth()->user()->isStudent())
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.dashboard') }}">Իմ ամփոփագիրը</a></li>
                    @endif
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="nav-link disabled">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-link nav-link" type="submit">Դուրս գալ</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
@endauth

<main class="container-fluid">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
@stack('scripts')
</body>
</html>
