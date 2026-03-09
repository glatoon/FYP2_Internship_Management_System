<?php

namespace App\Services;

use App\Models\User;
use App\Models\Internship;

class MatchingService
{
    /**
     * Calculates the match percentage based on the Strict Dealbreaker Rule.
     */
    public function calculateScore(User $student, Internship $internship)
    {
        // Get the student's skills as a simple array of IDs (e.g., [1, 4, 8])
        $studentSkillIds = $student->skills->pluck('id')->toArray();
        $jobSkills = $internship->skills;

        // If the recruiter didn't require any skills, everyone is a 100% match
        if ($jobSkills->isEmpty()) {
            return 100;
        }

        $score = 0;
        $totalPossible = 0;

        foreach ($jobSkills as $skill) {
            $isMandatory = $skill->pivot->is_mandatory;
            $studentHasSkill = in_array($skill->id, $studentSkillIds);

            // THE DEALBREAKER: If it's mandatory and they don't have it, instantly return 0%
            if ($isMandatory && !$studentHasSkill) {
                return 0;
            }

            // Weighted Scoring
            if ($isMandatory) {
                $totalPossible += 2;
                if ($studentHasSkill) $score += 2;
            } else {
                $totalPossible += 1;
                if ($studentHasSkill) $score += 1;
            }
        }

        // Return the final percentage, rounded to the nearest whole number
        return (int) round(($score / $totalPossible) * 100);
    }
}
