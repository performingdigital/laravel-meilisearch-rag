<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Handlers;

use Performing\CommandBus\CommandBusHandler;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentDeleteCommand;
use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Performing\MeilisearchRag\Support\KnowledgeMeilisearch;

final class KnowledgeDocumentDeleteHandler
{
    public function __construct(private readonly KnowledgeMeilisearch $meilisearch) {}

    #[CommandBusHandler]
    public function handle(KnowledgeDocumentDeleteCommand $command): void
    {
        $document = KnowledgeDocument::query()->findOrFail($command->id);

        $this->meilisearch->deleteDocument($document->id);
        $document->firstMedia('document')?->delete();
        $document->delete();
    }
}
