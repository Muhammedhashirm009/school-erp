<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentStatusHistory;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $flow = $request->input('flow', 'lkg_to_ukg');

        $class = 'LKG';
        if ($flow === 'ukg_to_graduated') {
            $class = 'UKG';
        }

        $students = Student::where('status', 'active')
            ->where('class', $class)
            ->orderBy('name')
            ->get();

        return view('promotion.index', compact('students', 'flow', 'class'));
    }

    public function promote(Request $request)
    {
        $request->validate([
            'flow' => 'required|string|in:lkg_to_ukg,ukg_to_graduated',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'next_academic_year' => 'required|string|max:20',
        ]);

        $flow = $request->input('flow');
        $studentIds = $request->input('student_ids');
        $nextAcademicYear = $request->input('next_academic_year');

        $toClass = $flow === 'lkg_to_ukg' ? 'UKG' : 'Graduated';
        $status = $flow === 'lkg_to_ukg' ? 'active' : 'graduated';

        // Call the artisan command under the hood
        Artisan::call('students:promote', [
            '--student-ids' => implode(',', $studentIds),
            '--to-class' => $toClass,
            '--academic-year' => $nextAcademicYear,
            '--status' => $status,
        ]);

        $promotedCount = count($studentIds);

        return redirect()->route('promotion.index', ['flow' => $flow])
            ->with('success', "Successfully processed promotion/graduation for {$promotedCount} students.");
    }
}
