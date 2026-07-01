<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Handlers;

use Illuminate\Support\Facades\DB;
use Performing\CommandBus\CommandBusHandler;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentUpdateCommand;
use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Performing\MeilisearchRag\Jobs\IndexKnowledgeDocumentJob;
use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Performing\MeilisearchRag\Support\KnowledgeDocumentContent;
use Plank\Mediable\Facades\MediaUploader;
use RuntimeException;

final class KnowledgeDocumentUpdateHandler
{
    public function __construct(private readonly KnowledgeDocumentContent $content) {}

    #[CommandBusHandler]
    public function handle(KnowledgeDocumentUpdateCommand $command): void
    {
        DB::transaction(function () use ($command): void {
            if ($command->id === null) {
                throw new RuntimeException('Knowledge document id is required.');
            }

            $document = KnowledgeDocument::query()->findOrFail($command->id);
            $media = $document->firstMedia('document');

            if ($media === null) {
                throw new RuntimeException('Knowledge document has no attached media.');
            }

            if ($command->document !== null) {
                $newMedia = MediaUploader::fromSource($command->document)
                    ->toDirectory('Knowledge')
                    ->upload();

                $document->syncMedia($newMedia, 'document');
                $media->delete();
            } elseif ($command->content !== null) {
                if (! $this->content->isEditable($media)) {
                    throw new RuntimeException('This document type cannot be edited as text. Upload a replacement file instead.');
                }

                $this->content->write($media, $command->content);
            } else {
                throw new RuntimeException('Provide updated text content or a replacement document.');
            }

            $document->update([
                'status' => KnowledgeDocumentStatus::Pending,
                'chunk_count' => 0,
                'indexed_at' => null,
                'metadata' => null,
            ]);

            IndexKnowledgeDocumentJob::dispatch($document->id)->afterCommit();
        });
    }
}
