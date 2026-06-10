<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Check the score and return the grade and status.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function check(Request $request)
    {
        if (!$request->has('score')) {
            return response()->json([
                'grade' => 'ERROR',
                'status' => 'ERROR'
            ], 400);
        }

        $score = $request->input('score');

        if (!is_numeric($score)) {
            return response()->json([
                'grade' => 'ERROR',
                'status' => 'ERROR'
            ], 400);
        }

        $scoreVal = floatval($score);

        if ($scoreVal < 0 || $scoreVal > 100) {
            return response()->json([
                'grade' => 'ERROR',
                'status' => 'ERROR'
            ], 400);
        }

        if ($scoreVal >= 90 && $scoreVal <= 100) {
            return response()->json([
                'grade' => 'GRADE A',
                'status' => 'PASS'
            ]);
        } elseif ($scoreVal >= 75) {
            return response()->json([
                'grade' => 'GRADE B',
                'status' => 'PASS'
            ]);
        } elseif ($scoreVal >= 60) {
            return response()->json([
                'grade' => 'GRADE C',
                'status' => 'PASS'
            ]);
        } elseif ($scoreVal >= 50) {
            return response()->json([
                'grade' => 'GRADE D',
                'status' => 'FAIL'
            ]);
        } else {
            return response()->json([
                'grade' => 'GRADE -',
                'status' => 'FAIL'
            ]);
        }
    }
}
