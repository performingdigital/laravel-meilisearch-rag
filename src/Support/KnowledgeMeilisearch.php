<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

use Meilisearch\Client;
use Meilisearch\Endpoints\Indexes;
use Performing\MeilisearchRag\Models\KnowledgeDocument;

final class KnowledgeMeilisearch
{
    public function client(): Client
    {
        $key = KnowledgeConfig::get('meilisearch_key');

        return new Client(
            (string) KnowledgeConfig::get('meilisearch_host'),
            is_string($key) ? $key : null,
        );
    }

    public function ensureIndex(): void
    {
        $task = $this->index()->updateSettings([
            'embedders' => [
                $this->embedder() => [
                    'source' => 'userProvided',
                    'dimensions' => (int) KnowledgeConfig::get('embedding_dimensions', 1536),
                ],
            ],
            'filterableAttributes' => ['knowledge_document_id'],
            'searchableAttributes' => ['content', 'document_name'],
            'displayedAttributes' => ['id', 'knowledge_document_id', 'document_name', 'chunk_index', 'content'],
        ]);

        if (isset($task['taskUid'])) {
            $this->index()->waitForTask($task['taskUid'], 10000, 100);
        }
    }

    public function ensureEmbedder(?string $indexName = null, ?string $embedder = null, ?int $dimensions = null): void
    {
        $index = $this->index($indexName);

        $task = $index->updateSettings([
            'embedders' => [
                $embedder ?? $this->embedder() => [
                    'source' => 'userProvided',
                    'dimensions' => $dimensions ?? (int) KnowledgeConfig::get('embedding_dimensions', 1536),
                ],
            ],
        ]);

        if (isset($task['taskUid'])) {
            $index->waitForTask($task['taskUid'], 10000, 100);
        }
    }

    /**
     * @param  array<int, string>  $chunks
     * @param  array<int, array<float>>  $embeddings
     */
    public function indexDocument(KnowledgeDocument $document, string $documentName, array $chunks, array $embeddings): void
    {
        $this->ensureIndex();

        $records = [];

        foreach ($chunks as $index => $chunk) {
            $records[] = [
                'id' => $this->chunkId($document->id, $index),
                'knowledge_document_id' => $document->id,
                'document_name' => $documentName,
                'chunk_index' => $index,
                'content' => $chunk,
                '_vectors' => [
                    $this->embedder() => $embeddings[$index],
                ],
            ];
        }

        if ($records !== []) {
            $task = $this->index()->addDocuments($records, 'id');

            if (isset($task['taskUid'])) {
                $this->index()->waitForTask($task['taskUid'], 30000, 200);
            }
        }
    }

    public function deleteDocument(int $documentId): void
    {
        $task = $this->index()->deleteDocuments([
            'filter' => "knowledge_document_id = {$documentId}",
        ]);

        if (isset($task['taskUid'])) {
            $this->index()->waitForTask($task['taskUid'], 10000, 100);
        }
    }

    /**
     * @param  array<float>  $embedding
     * @return array<int, array{document_name: string, content: string}>
     */
    public function search(string $question, array $embedding): array
    {
        $result = $this->index()->rawSearch($question, [
            'vector' => $embedding,
            'hybrid' => [
                'embedder' => $this->embedder(),
                'semanticRatio' => 0.8,
            ],
            'limit' => (int) KnowledgeConfig::get('search_limit', 6),
            'attributesToRetrieve' => ['document_name', 'content'],
        ]);

        return collect($result['hits'] ?? [])
            ->map(static fn (array $hit): array => [
                'document_name' => (string) ($hit['document_name'] ?? 'Unknown document'),
                'content' => (string) ($hit['content'] ?? ''),
            ])
            ->filter(static fn (array $hit): bool => $hit['content'] !== '')
            ->values()
            ->all();
    }

    private function index(?string $indexName = null): Indexes
    {
        return $this->client()->index($indexName ?? (string) KnowledgeConfig::get('index', 'knowledge_chunks'));
    }

    private function embedder(): string
    {
        return (string) KnowledgeConfig::get('embedder', 'default');
    }

    private function chunkId(int $documentId, int $chunk): string
    {
        return "knowledge_{$documentId}_{$chunk}";
    }
}
