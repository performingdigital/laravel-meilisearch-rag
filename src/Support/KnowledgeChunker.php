<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

final class KnowledgeChunker
{
    /**
     * @return array<int, string>
     */
    public function chunk(string $text): array
    {
        $size = max(200, (int) KnowledgeConfig::get('chunk_size', 1200));
        $overlap = min(max(0, (int) KnowledgeConfig::get('chunk_overlap', 200)), $size - 1);
        $text = trim($text);
        $chunks = [];
        $offset = 0;

        while ($offset < mb_strlen($text)) {
            $chunk = trim(mb_substr($text, $offset, $size));

            if ($chunk !== '') {
                $chunks[] = $chunk;
            }

            $offset += $size - $overlap;
        }

        return $chunks;
    }
}
