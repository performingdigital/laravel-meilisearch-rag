<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Data;

use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Plank\Mediable\Media;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class KnowledgeDocumentData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $status,
        public string $status_label,
        public ?string $mime_type,
        public ?int $size,
        public int $chunk_count,
        public ?string $indexed_at,
        public string $created_at,
    ) {}

    public static function fromModel(KnowledgeDocument $document): self
    {
        /** @var Media|null $media */
        $media = $document->firstMedia('document');

        return new self(
            id: $document->id,
            name: $media?->basename ?? 'Document #' . $document->id,
            status: $document->status->value(),
            status_label: $document->status->label(),
            mime_type: $media?->mime_type,
            size: $media?->size,
            chunk_count: $document->chunk_count,
            indexed_at: $document->indexed_at?->format('d/m/Y H:i'),
            created_at: $document->created_at->format('d/m/Y H:i'),
        );
    }
}
