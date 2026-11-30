<?php
declare(strict_types=1);

namespace Capstone;

/** Glue: documents in, ranked results out. Optionally blends in PageRank. */
final class SearchEngine
{
    private InvertedIndex $index;
    /** @var array<string,array> */
    private array $docs = [];
    /** @var array<string,float> */
    private array $pageRank = [];

    public function __construct(private Bm25 $ranker = new Bm25())
    {
        $this->index = new InvertedIndex();
    }

    /** @param array<string,array{id:string,title:string,body:string,links:string[]}> $docs */
    public static function fromCorpus(array $docs, bool $usePageRank = true): self
    {
        $e = new self();
        foreach ($docs as $doc) {
            $e->addDocument($doc);
        }
        if ($usePageRank) {
            $graph = [];
            foreach ($docs as $id => $d) {
                $graph[$id] = $d['links'];
            }
            $e->pageRank = (new PageRank())->compute($graph);
        }
        return $e;
    }

    public function addDocument(array $doc): void
    {
        $this->docs[$doc['id']] = $doc;
        // the title is repeated so title matches count more than body matches
        $this->index->add($doc['id'], $doc['title'] . ' ' . $doc['title'] . ' ' . $doc['body']);
    }

    public function index(): InvertedIndex
    {
        return $this->index;
    }

    /**
     * @return list<array{id:string,title:string,score:float,snippet:string}>
     */
    public function search(string $query, int $limit = 10): array
    {
        $scores = $this->ranker->score($this->index, $query);

        if ($this->pageRank !== []) {
            // final = text score * (1 + 5 * pagerank). Text relevance leads, links break ties.
            foreach ($scores as $id => $s) {
                $scores[$id] = $s * (1 + 5 * ($this->pageRank[$id] ?? 0));
            }
            arsort($scores);
        }

        $results = [];
        foreach (array_slice($scores, 0, $limit, true) as $id => $score) {
            $results[] = [
                'id' => (string) $id,
                'title' => $this->docs[$id]['title'],
                'score' => round($score, 4),
                'snippet' => self::snippet($this->docs[$id]['body']),
            ];
        }
        return $results;
    }

    private static function snippet(string $body, int $len = 90): string
    {
        return mb_strlen($body) <= $len ? $body : mb_substr($body, 0, $len) . '...';
    }
}
