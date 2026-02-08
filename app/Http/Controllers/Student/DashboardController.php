<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        // Generate QR Code with student ID
        $qrCode = QrCode::size(200)->generate($user->student_id_number ?? $user->id);

        return view('student.dashboard', compact('qrCode'));
    }

    public function history(): View
    {
        $attendances = \App\Models\Attendance::where('student_id', Auth::id())
            ->with(['schoolClass', 'subject', 'teacher'])
            ->latest()
            ->paginate(15);

        return view('student.history', compact('attendances'));
    }
}
