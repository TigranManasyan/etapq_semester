<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\StudentsImport;
use App\Imports\TeachersImport;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.imports.index');
    }

    public function students(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx,xls,txt'],
        ]);

        $import = new StudentsImport();
        $import->import($request->file('file'));

        return view('admin.imports.results', [
            'type' => 'students',
            'results' => $import->results,
        ]);
    }

    public function teachers(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx,xls,txt'],
        ]);

        $import = new TeachersImport();
        $import->import($request->file('file'));

        return view('admin.imports.results', [
            'type' => 'teachers',
            'results' => $import->results,
        ]);
    }
}
