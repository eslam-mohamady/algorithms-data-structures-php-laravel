<?php
declare(strict_types=1);

namespace Capstone;

/** Loads the small bundled corpus (data/corpus.json): id, title, body, links. */
final class Corpus
{
    /** @return array<string,array{id:string,title:string,body:string,links:string[]}> keyed by id */
    public static function load(?string $path = null): array
    {
        $path ??= __DIR__ . '/../data/corpus.json';
        $rows = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $byId = [];
        foreach ($rows as $row) {
            $byId[$row['id']] = $row;
        }
        return $byId;
    }
}
