<?php
declare(strict_types=1);

namespace Capstone\Tests;

use Capstone\{Bm25, Corpus, InvertedIndex, SearchEngine, Tokenizer};
use PHPUnit\Framework\TestCase;

final class SearchTest extends TestCase
{
    public function test_tokenizer_lowercases_strips_punctuation_and_stop_words(): void
    {
        $this->assertSame(['laravel', 'fast', 'php'], Tokenizer::tokenize('The Laravel, is FAST; and PHP!'));
    }

    public function test_inverted_index_maps_words_to_documents(): void
    {
        $i = new InvertedIndex();
        $i->add('d1', 'cat dog cat');
        $i->add('d2', 'dog bird');
        $this->assertSame(['d1' => 2], $i->postings('cat'));
        $this->assertSame(['d1' => 1, 'd2' => 1], $i->postings('dog'));
        $this->assertSame(2, $i->docFrequency('dog'));
        $this->assertSame([], $i->postings('fish'));
        $this->assertSame(2.5, $i->averageDocLength());
    }

    public function test_bm25_prefers_rare_words_and_ignores_unknown_words(): void
    {
        $i = new InvertedIndex();
        $i->add('a', 'cache cache server');
        $i->add('b', 'server server server');
        $i->add('c', 'server database');
        $scores = (new Bm25())->score($i, 'cache server zzzz');
        $this->assertSame('a', array_key_first($scores));
        $this->assertArrayNotHasKey('zzzz', $scores);
    }

    public function test_bm25_shorter_doc_wins_with_same_term_count(): void
    {
        $i = new InvertedIndex();
        $i->add('short', 'redis cache');
        $i->add('long', 'redis cache ' . str_repeat('filler ', 30));
        $i->add('other', 'something else');
        $scores = (new Bm25())->score($i, 'redis');
        $this->assertSame(['short', 'long'], array_keys($scores));
    }

    public function test_index_survives_save_and_load(): void
    {
        $i = new InvertedIndex();
        $i->add('a', 'hello world');
        $copy = InvertedIndex::fromArray(json_decode(json_encode($i->toArray()), true));
        $this->assertSame($i->postings('hello'), $copy->postings('hello'));
    }

    public function test_search_over_bundled_corpus_finds_the_right_pages(): void
    {
        $engine = SearchEngine::fromCorpus(Corpus::load());
        $top = $engine->search('inverted index', 3);
        $this->assertSame('inverted-index', $top[0]['id']);

        $this->assertSame('bloom-filter', $engine->search('false positives memory', 1)[0]['id']);
        $this->assertSame('lru-cache', $engine->search('least recently used evict', 1)[0]['id']);
        $this->assertSame([], $engine->search('xyzzy', 5));
    }

    public function test_results_have_title_score_and_snippet_and_respect_limit(): void
    {
        $r = SearchEngine::fromCorpus(Corpus::load())->search('cache', 2);
        $this->assertCount(2, $r);
        $this->assertGreaterThanOrEqual($r[1]['score'], $r[0]['score']);
        $this->assertNotSame('', $r[0]['snippet']);
    }
}
