<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

use Laravel\Ai\Embeddings;

final class KnowledgeEmbeddings
{
    /**
     * @param  array<int, string>  $texts
     * @return array<int, array<float>>
     */
    public function generate(array $texts): array
    {
        if ($texts === []) {
            return [];
        }

        $response = Embeddings::for($texts)
            ->dimensions((int) KnowledgeConfig::get('embedding_dimensions', 1536))
            ->cache()
            ->generate(
                provider: (string) KnowledgeConfig::get('embedding_provider'),
                model: (string) KnowledgeConfig::get('embedding_model'),
            );

        return $response->embeddings;
    }

    /**
     * @return array<float>
     */
    public function generateOne(string $text): array
    {
        return $this->generate([$text])[0] ?? [];
    }
}
