<?php
declare(strict_types=1);

namespace Capstone;

/**
 * Inverted index: word => [docId => how many times the word appears in that doc].
 * Instead of reading every document for a query, we jump straight to the docs that contain the word.
 */
final class InvertedIndex
{
    /** @var array<string, array<string,int>> */
    private array $postings = [];
    /** @var array<string,int> docId => number of tokens */
    private array $docLengths = [];

    public function add(string $docId, string $text): void
    {
        $tokens = Tokenizer::tokenize($text);
        $this->docLengths[$docId] = count($tokens);
        foreach ($tokens as $token) {
            $this->postings[$token][$docId] = ($this->postings[$token][$docId] ?? 0) + 1;
        }
    }

    /** @return array<string,int> docId => term frequency */
    public function postings(string $term): array
    {
        return $this->postings[$term] ?? [];
    }

    public function docCount(): int
    {
        return count($this->docLengths);
    }

    public function docFrequency(string $term): int
    {
        return count($this->postings[$term] ?? []);
    }

    public function docLength(string $docId): int
    {
        return $this->docLengths[$docId] ?? 0;
    }

    public function averageDocLength(): float
    {
        return $this->docLengths === [] ? 0.0 : array_sum($this->docLengths) / count($this->docLengths);
    }

    /** @return string[] */
    public function terms(): array
    {
        return array_keys($this->postings);
    }

    /** Plain arrays so the index can be saved (JSON / database / cache). */
    public function toArray(): array
    {
        return ['postings' => $this->postings, 'docLengths' => $this->docLengths];
    }

    public static function fromArray(array $data): self
    {
        $i = new self();
        $i->postings = $data['postings'];
        $i->docLengths = $data['docLengths'];
        return $i;
    }
}
