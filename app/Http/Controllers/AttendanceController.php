<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $dateStr = $request->input('date', Carbon::today()->toDateString());
        $date = Carbon::parse($dateStr);

        $activeTeachers = Teacher::where('status', 'active')->orderBy('first_name')->get();
        
        // Fetch attendances for this day
        $attendances = TeacherAttendance::whereDate('date', $date)
            ->get()
            ->keyBy('teacher_id');

        return view('attendance.index', compact('activeTeachers', 'attendances', 'dateStr'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'attendance' => 'required|array',
            'attendance.*.status' => 'required|string|in:present,absent,half_day,paid_leave,unpaid_leave',
            'attendance.*.remarks' => 'nullable|string|max:255',
        ]);

        $date = Carbon::parse($request->input('date'));
        $attendanceData = $request->input('attendance');

        foreach ($attendanceData as $teacherId => $data) {
            TeacherAttendance::updateOrCreate(
                [
                    'teacher_id' => $teacherId,
                    'date' => $date,
                ],
                [
                    'status' => $data['status'],
                    'remarks' => $data['remarks'] ?? null,
                ]
            );
        }

        return redirect()->route('attendance.index', ['date' => $date->toDateString()])
            ->with('success', 'Attendance record saved successfully.');
    }
}
