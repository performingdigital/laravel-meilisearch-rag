<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Performing\MeilisearchRag\Models\KnowledgeDocument;
use RuntimeException;
use Throwable;

final class KnowledgeDocumentIndexer
{
    public function __construct(
        private readonly KnowledgeTextExtractor $extractor,
        private readonly KnowledgeChunker $chunker,
        private readonly KnowledgeEmbeddings $embeddings,
        private readonly KnowledgeMeilisearch $meilisearch,
    ) {}

    public function index(KnowledgeDocument $document): void
    {
        try {
            $media = $document->firstMedia('document');

            if ($media === null) {
                throw new RuntimeException('Knowledge document has no attached media.');
            }

            $document->update([
                'status' => KnowledgeDocumentStatus::Indexing,
                'metadata' => null,
            ]);

            $text = $this->extractor->extract($media);
            $chunks = $this->chunker->chunk($text);
            $embeddings = $this->embeddings->generate($chunks);

            $this->meilisearch->deleteDocument($document->id);
            $this->meilisearch->indexDocument($document, $media->basename, $chunks, $embeddings);

            $document->update([
                'status' => KnowledgeDocumentStatus::Indexed,
                'chunk_count' => count($chunks),
                'indexed_at' => now(),
                'metadata' => ['index' => KnowledgeConfig::get('index')],
            ]);
        } catch (Throwable $e) {
            $this->meilisearch->deleteDocument($document->id);
            $document->update([
                'status' => KnowledgeDocumentStatus::Failed,
                'metadata' => ['error' => $e->getMessage()],
            ]);

            throw $e;
        }
    }
}
