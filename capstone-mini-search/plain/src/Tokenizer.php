<?php
declare(strict_types=1);

namespace Capstone;

/** Step 1 of search: turn text into clean words (tokens). */
final class Tokenizer
{
    private const STOP_WORDS = [
        'a', 'an', 'the', 'is', 'are', 'of', 'to', 'in', 'on', 'and', 'or', 'it', 'its',
        'for', 'with', 'by', 'as', 'at', 'be', 'that', 'this', 'from', 'can', 'has', 'have',
    ];

    /** @return string[] */
    public static function tokenize(string $text): array
    {
        $text = mb_strtolower($text);
        // keep letters and digits, everything else becomes a space
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text) ?? '';
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter(
            $words,
            fn (string $w) => !in_array($w, self::STOP_WORDS, true)
        ));
    }
}
