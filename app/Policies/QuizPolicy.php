<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'teacher']);
    }

    public function view(User $user, Quiz $quiz): bool
    {
        if ($user->hasRole('admin') || $quiz->user_id === $user->id) {
            return true;
        }

        if ($user->hasRole('student')) {
            return ! $quiz->assignedUsers()->exists()
                || $quiz->assignedUsers()->whereKey($user->id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'teacher']);
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->hasRole('admin') || $quiz->user_id === $user->id;
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->hasRole('admin') || $quiz->user_id === $user->id;
    }

    public function publish(User $user, Quiz $quiz): bool
    {
        return $user->hasRole('admin') || $quiz->user_id === $user->id;
    }
}
