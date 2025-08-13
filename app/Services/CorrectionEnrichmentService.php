<?php

namespace App\Services;

use App\Models\Question;

/**
 * Class CorrectionEnrichmentService
 *
 * This service is responsible for enriching incorrect question corrections
 * with additional context, specifically lesson and unit information,
 * which can be useful for reporting, analytics, or user feedback.
 */
class CorrectionEnrichmentService
{
    /**
     * Enrich only the incorrect corrections with related lesson and unit data.
     *
     * For each incorrect correction, this method loads the associated question's
     * lesson and unit, and appends this information to the correction array.
     *
     * If the correction is marked as correct or if the lesson/unit relationships
     * are missing, the original correction is returned unchanged.
     *
     * @param array $corrections Array of corrections (each item must include 'question_id' and 'is_correct')
     * @return array The enriched corrections with lesson and unit data for incorrect answers
     */
    public function enrichIncorrectCorrections(array $corrections): array
    {
        return collect($corrections)->map(function ($correction) {
            if ($correction['is_correct']) {
                return $correction; // Skip enrichment for correct answers
            }

            $question = Question::with('lesson.unit')->find($correction['question_id']);

            if (!$question || !$question->lesson || !$question->lesson->unit) {
                return $correction; // Skip if related lesson or unit is missing
            }

            return array_merge($correction, [
                'lesson_id'   => $question->lesson->id,
                'lesson_name' => $question->lesson->title,
                'unit_id'     => $question->lesson->unit->id,
                'unit_name'   => $question->lesson->unit->title,
            ]);
        })->toArray();
    }
}
