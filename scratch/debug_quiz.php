<?php

use App\Models\Quiz;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$quiz = Quiz::where('title', 'nothing')->first();
if ($quiz) {
    if (!$quiz->isWithinAvailabilityWindow()) {
        $quiz->starts_at = now()->subDays(1);
        $quiz->ends_at = now()->addDays(7);
        $quiz->save();
        echo "Updated quiz dates to be within schedule.\n";
    }

    echo "Quiz Found: " . $quiz->title . " (ID: " . $quiz->id . ")\n";
    echo "Starts At (Carbon): " . $quiz->starts_at . " (TZ: " . $quiz->starts_at->timezoneName . ")\n";
    echo "Ends At (Carbon): " . $quiz->ends_at . " (TZ: " . $quiz->ends_at->timezoneName . ")\n";
    echo "Current Time (App): " . now() . " (TZ: " . now()->timezoneName . ")\n";
    echo "Config Timezone: " . config('app.timezone') . "\n";

    $student = \App\Models\User::where('name', 'Test Student')->first();
    if ($student) {
        $isPublished = $quiz->is_published;
        $withinSchedule = $quiz->isWithinAvailabilityWindow();
        $isAssigned = $quiz->assignedUsers()->whereKey($student->id)->exists();
        $hasNoAssignments = !$quiz->assignedUsers()->exists();

        $canSee = $isPublished && $withinSchedule && ($isAssigned || $hasNoAssignments);
        echo "Final Verdict - Should student see it? " . ($canSee ? 'YES' : 'NO') . "\n";
    }
} else {
    echo "Quiz 'nothing' not found.\n";
}
