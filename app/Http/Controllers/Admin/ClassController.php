<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ClassController extends Controller
{
    public function index(): View
    {
        $classes = SchoolClass::withCount('students')->paginate(10);
        return view('admin.classes.index', compact('classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:255'],
        ]);

        SchoolClass::create($request->only('name', 'grade'));

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }
}
