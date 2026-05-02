<?php

namespace App\Console\Commands;

use App\Models\QuizAttempt;
use Illuminate\Console\Command;

class AbandonExpiredAttempts extends Command
{
    protected $signature = 'attempts:abandon-expired';

    protected $description = 'Mark in-progress attempts that have passed their quiz time limit as abandoned';

    public function handle(): int
    {
        QuizAttempt::where('status', 'in_progress')
            ->with('quiz')
            ->get()
            ->each(function (QuizAttempt $attempt): void {
                if (! $attempt->quiz?->time_limit) {
                    return;
                }

                $deadline = $attempt->started_at->copy()->addMinutes($attempt->quiz->time_limit);

                if (now()->greaterThan($deadline)) {
                    $attempt->update(['status' => 'abandoned']);
                }
            });

        $this->info('Expired attempts processed successfully.');

        return self::SUCCESS;
    }
}
