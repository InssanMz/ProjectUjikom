<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    public function scan(): View
    {
        $subjects = Subject::all();
        return view('teacher.scan', compact('subjects'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'student_id' => 'required', // This is likely the ID number or DB ID from QR Code
            'subject_id' => 'required|exists:subjects,id',
        ]);

        // Assume QR code contains student_id_number or user ID. Let's assume ID for now.
        // Or if using student_id_number string:
        $student = User::where('id', $request->student_id)
            ->orWhere('student_id_number', $request->student_id)
            ->first();

        if (!$student || !$student->isStudent()) {
            return response()->json(['message' => 'Invalid Student ID'], 404);
        }

        Attendance::create([
            'student_id' => $student->id,
            'teacher_id' => auth()->id(),
            'class_id' => $student->class_id ?? 0, // Should handle null class_id gracefully
            'subject_id' => $request->subject_id,
            'status' => 'present',
            'scanned_at' => now(),
        ]);

        return response()->json(['message' => 'Attendance recorded for ' . $student->name]);
    }

    public function history(): View
    {
        $attendances = Attendance::where('teacher_id', auth()->id())
            ->with(['student', 'schoolClass', 'subject'])
            ->latest()
            ->paginate(15);

        return view('teacher.attendance.history', compact('attendances'));
    }
}
