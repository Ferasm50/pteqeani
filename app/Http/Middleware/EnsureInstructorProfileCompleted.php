<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstructorProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // إذا كان مدرب ولم يُكمل بياناته
        if (
            $user &&
            $user->role === 'instructor' &&
            (!$user->instructor || !$user->instructor->is_completed)
        ) {
            return redirect()->route('instructor.complete-profile')
                ->with('warning', 'يرجى استكمال بيانات الملف الشخصي للمتابعة');
        }

        return $next($request);
    }
}
