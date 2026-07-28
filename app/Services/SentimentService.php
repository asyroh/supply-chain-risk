<?php

namespace App\Services;

use App\Models\PositiveWord;
use App\Models\NegativeWord;

class SentimentService
{
    public function analyze(string $text): array
    {
        $text = strtolower(strip_tags($text));

        $positive = PositiveWord::pluck('word')->toArray();
        $negative = NegativeWord::pluck('word')->toArray();

        $positiveCount = 0;
        $negativeCount = 0;

        foreach ($positive as $word) {
            if (str_contains($text, strtolower($word))) {
                $positiveCount++;
            }
        }

        foreach ($negative as $word) {
            if (str_contains($text, strtolower($word))) {
                $negativeCount++;
            }
        }

        $score = $positiveCount - $negativeCount;

        if ($score > 0) {
            $label = 'Positive';
        } elseif ($score < 0) {
            $label = 'Negative';
        } else {
            $label = 'Neutral';
        }

        return [
            'label' => $label,
            'score' => $score,
            'positive' => $positiveCount,
            'negative' => $negativeCount,
        ];
    }
}