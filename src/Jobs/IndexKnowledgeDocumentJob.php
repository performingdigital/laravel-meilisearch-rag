<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Performing\MeilisearchRag\Support\KnowledgeDocumentIndexer;

final class IndexKnowledgeDocumentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly int $knowledgeDocumentId) {}

    public function handle(KnowledgeDocumentIndexer $indexer): void
    {
        $document = KnowledgeDocument::query()->find($this->knowledgeDocumentId);

        if ($document === null) {
            return;
        }

        $indexer->index($document);
    }
}
