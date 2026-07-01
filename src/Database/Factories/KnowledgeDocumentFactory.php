<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Performing\MeilisearchRag\Models\KnowledgeDocument;

/**
 * @extends Factory<KnowledgeDocument>
 */
final class KnowledgeDocumentFactory extends Factory
{
    protected $model = KnowledgeDocument::class;

    public function definition(): array
    {
        return [
            'status' => KnowledgeDocumentStatus::Indexed,
            'chunk_count' => fake()->numberBetween(1, 12),
            'indexed_at' => now(),
            'metadata' => ['index' => 'knowledge_chunks'],
        ];
    }
}
