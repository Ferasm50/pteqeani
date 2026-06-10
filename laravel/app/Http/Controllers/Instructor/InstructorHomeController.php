<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class InstructorHomeController extends Controller
{
    public function index()
    {
        $instructor = Auth::user()->instructor;

        return view('instructor.home.home', [
            'stats' => [
                'courses'  => $instructor?->courses()->count() ?? 0,
                'lessons'  => 0, // لاحقًا
                'students' => 0, // لاحقًا
                'earnings' => 0, // لاحقًا
            ],
        ]);
    }
}
