<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Handlers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Performing\CommandBus\CommandBusHandler;
use Performing\MeilisearchRag\Commands\KnowledgeTextStoreCommand;
use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Performing\MeilisearchRag\Jobs\IndexKnowledgeDocumentJob;
use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Plank\Mediable\Facades\MediaUploader;

final class KnowledgeTextStoreHandler
{
    #[CommandBusHandler]
    public function handle(KnowledgeTextStoreCommand $command): void
    {
        DB::transaction(function () use ($command): void {
            $media = MediaUploader::fromString($command->content)
                ->useFilename(Str::slug($command->title) ?: 'knowledge-note')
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
