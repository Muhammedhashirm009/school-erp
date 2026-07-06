<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('first_name')->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string|max:20',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'designation' => 'required|string|max:100',
            'status' => 'required|string|in:active,inactive',
        ]);

        Teacher::create($validated);

        return redirect()->route('teachers.index')->with('success', 'Teacher registered successfully.');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => "required|email|unique:teachers,email,{$teacher->id}",
            'phone' => 'nullable|string|max:20',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'designation' => 'required|string|max:100',
            'status' => 'required|string|in:active,inactive',
        ]);

        $teacher->update($validated);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        if (Gate::denies('delete-record')) {
            abort(403, 'Unauthorized action.');
        }

        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher record removed.');
    }
}
