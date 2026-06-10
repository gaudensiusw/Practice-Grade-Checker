<?php

namespace Tests;

class GradeCheckerTest extends TestCase
{
    /**
     * Data provider for valid scores and their expected grade and status.
     *
     * @return array
     */
    public static function validScoresProvider(): array
    {
        return [
            // Score 90-100 -> GRADE A, PASS
            'score 90' => [90, 'GRADE A', 'PASS'],
            'score 95' => [95, 'GRADE A', 'PASS'],
            'score 100' => [100, 'GRADE A', 'PASS'],

            // Score 75-89 -> GRADE B, PASS
            'score 75' => [75, 'GRADE B', 'PASS'],
            'score 82' => [82, 'GRADE B', 'PASS'],
            'score 89' => [89, 'GRADE B', 'PASS'],

            // Score 60-74 -> GRADE C, PASS
            'score 60' => [60, 'GRADE C', 'PASS'],
            'score 67' => [67, 'GRADE C', 'PASS'],
            'score 74' => [74, 'GRADE C', 'PASS'],

            // Score 50-59 -> GRADE D, FAIL
            'score 50' => [50, 'GRADE D', 'FAIL'],
            'score 55' => [55, 'GRADE D', 'FAIL'],
            'score 59' => [59, 'GRADE D', 'FAIL'],

            // Score 0-49 -> GRADE -, FAIL
            'score 0' => [0, 'GRADE -', 'FAIL'],
            'score 25' => [25, 'GRADE -', 'FAIL'],
            'score 49' => [49, 'GRADE -', 'FAIL'],
        ];
    }

    /**
     * Test valid score inputs and their expected responses.
     *
     * @dataProvider validScoresProvider
     * @param mixed $score
     * @param string $expectedGrade
     * @param string $expectedStatus
     * @return void
     */
    public function test_valid_scores($score, string $expectedGrade, string $expectedStatus)
    {
        $this->json('POST', '/grade', ['score' => $score]);

        $this->assertResponseStatus(200);
        $this->seeJsonEquals([
            'grade' => $expectedGrade,
            'status' => $expectedStatus,
        ]);
    }

    /**
     * Data provider for invalid scores.
     *
     * @return array
     */
    public static function invalidScoresProvider(): array
    {
        return [
            'score below 0' => [-1],
            'score deeply negative' => [-999],
            'score above 100' => [101],
            'score far above 100' => [999],
            'non-numeric string' => ['abc'],
            'float below 0' => [-0.5],
            'float above 100' => [100.1],
        ];
    }

    /**
     * Test invalid score inputs (below 0, above 100, non-numeric).
     *
     * @dataProvider invalidScoresProvider
     * @param mixed $score
     * @return void
     */
    public function test_invalid_scores($score)
    {
        $this->json('POST', '/grade', ['score' => $score]);

        // We expect a 400 Bad Request status code and ERROR for grade/status
        $this->assertResponseStatus(400);
        $this->seeJsonEquals([
            'grade' => 'ERROR',
            'status' => 'ERROR',
        ]);
    }

    /**
     * Test missing score parameter.
     *
     * @return void
     */
    public function test_missing_score_parameter()
    {
        $this->json('POST', '/grade', []);

        $this->assertResponseStatus(400);
        $this->seeJsonEquals([
            'grade' => 'ERROR',
            'status' => 'ERROR',
        ]);
    }
}
