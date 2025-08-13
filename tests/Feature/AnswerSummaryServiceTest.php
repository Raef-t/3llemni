<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\ExamResultSummaryService;

class AnswerSummaryServiceTest extends TestCase
{
    public function test_summarize_returns_correct_summary()
    {
        $answers = [
            ['question_id' => 1, 'type' => 'mcq', 'is_correct' => true],
            ['question_id' => 2, 'type' => 'mcq', 'is_correct' => false],
            ['question_id' => 3, 'type' => 'true_false', 'is_correct' => true],
            ['question_id' => 4, 'type' => 'true_false', 'is_correct' => false],
            ['question_id' => 5, 'type' => 'essay', 'is_correct' => true],
        ];

        $service = new ExamResultSummaryService();
        $result = $service->summarize($answers);

        $this->assertEquals(5, $result['total']);
        $this->assertEquals(3, $result['correct']);
        $this->assertEquals(2, $result['wrong']);
        $this->assertEquals(60.0, $result['accuracy_percentage']);

        $this->assertEquals([
            'mcq' => ['correct' => 1, 'wrong' => 1],
            'true_false' => ['correct' => 1, 'wrong' => 1],
            'essay' => ['correct' => 1, 'wrong' => 0],
        ], $result['by_type']);
    }
}
