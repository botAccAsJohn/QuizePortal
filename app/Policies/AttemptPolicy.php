<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;

class AttemptPolicy
{
    public function view(User $user, QuizAttempt $quizAttempt): bool
    {
        return $user->hasRole('admin')
            || $quizAttempt->user_id === $user->id
            || $quizAttempt->quiz->user_id === $user->id;
    }
}
