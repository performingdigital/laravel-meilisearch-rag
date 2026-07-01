<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Handlers;

use Performing\CommandBus\CommandBusHandler;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentReindexCommand;
use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Performing\MeilisearchRag\Jobs\IndexKnowledgeDocumentJob;
use Performing\MeilisearchRag\Models\KnowledgeDocument;

final class KnowledgeDocumentReindexHandler
{
    #[CommandBusHandler]
    public function handle(KnowledgeDocumentReindexCommand $command): void
    {
        $document = KnowledgeDocument::query()->findOrFail($command->id);

        $document->update([
            'status' => KnowledgeDocumentStatus::Pending,
            'chunk_count' => 0,
            'indexed_at' => null,
            'metadata' => null,
        ]);

        IndexKnowledgeDocumentJob::dispatch($document->id)->afterCommit();
    }
}
