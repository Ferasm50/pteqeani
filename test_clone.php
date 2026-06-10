<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Services\CourseVersionService;

$course = Course::with('currentVersion')->whereHas('currentVersion', function($q) {
    $q->where('status', 'approved');
})->first();

if (!$course) {
    $course = Course::first();
    echo "No approved course. Found course ID ".$course->id." status: " . $course->currentVersion->status . "\n";
}

try {
    $service = app(CourseVersionService::class);
    $newVersion = $service->cloneFromCurrent($course);
    echo "Success! Cloned to version ID: " . $newVersion->id . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
