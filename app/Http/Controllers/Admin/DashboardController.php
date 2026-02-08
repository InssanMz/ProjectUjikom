<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $todaysAttendance = Attendance::whereDate('scanned_at', today())->count();

        return view('admin.dashboard', compact('totalStudents', 'totalTeachers', 'totalClasses', 'todaysAttendance'));
    }
}
