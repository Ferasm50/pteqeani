<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;

class AdminHomeController extends Controller
{
    public function index()
    {
        return view('admin.home.home', [
            'stats' => [
                'users'       => User::count(),
                'students'    => User::where('role', 'student')->count(),
                'instructors' => User::where('role', 'instructor')->count(),
                'courses'     => 0,
            ],
        ]);
    }
}
