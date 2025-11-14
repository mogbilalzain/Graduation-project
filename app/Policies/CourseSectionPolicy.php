<?php

namespace App\Policies;

use App\Models\CourseSection;
use App\Models\User;

class CourseSectionPolicy
{
    /**
     * Determine if the user can manage grades for this course section
     */
    public function manageGrades(User $user, CourseSection $section): bool
    {
        // Admin can manage all grades
        if ($user->hasRole('admin')) {
            return true;
        }

        // Faculty can only manage their own course sections
        if ($user->hasRole('faculty')) {
            return $section->faculty_id === $user->id;
        }

        return false;
    }
}

