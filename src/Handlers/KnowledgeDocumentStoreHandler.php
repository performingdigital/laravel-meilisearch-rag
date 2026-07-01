<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Handlers;

use Illuminate\Support\Facades\DB;
use Performing\CommandBus\CommandBusHandler;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentStoreCommand;
use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Performing\MeilisearchRag\Jobs\IndexKnowledgeDocumentJob;
use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Plank\Mediable\Facades\MediaUploader;

final class KnowledgeDocumentStoreHandler
{
    #[CommandBusHandler]
    public function handle(KnowledgeDocumentStoreCommand $command): void
    {
        DB::transaction(function () use ($command): void {
            $media = MediaUploader::fromSource($command->document)
                ->toDirectory('Knowledge')
                ->upload();

            $document = KnowledgeDocument::query()->create([
                'status' => KnowledgeDocumentStatus::Pending,
            ]);

            $document->attachMedia($media, 'document');

            IndexKnowledgeDocumentJob::dispatch($document->id)->afterCommit();
        });
    }
}
