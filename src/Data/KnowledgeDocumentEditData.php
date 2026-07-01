<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Data;

use Performing\MeilisearchRag\Models\KnowledgeDocument;
use Performing\MeilisearchRag\Support\KnowledgeDocumentContent;
use Plank\Mediable\Media;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class KnowledgeDocumentEditData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $status,
        public string $status_label,
        public bool $can_edit_content,
        public ?string $content,
        public ?string $mime_type,
        public ?int $size,
    ) {}

    public static function fromModel(KnowledgeDocument $document, KnowledgeDocumentContent $content): self
    {
        /** @var Media|null $media */
        $media = $document->firstMedia('document');

        return new self(
            id: $document->id,
            name: $media?->basename ?? 'Document #' . $document->id,
            status: $document->status->value(),
            status_label: $document->status->label(),
            can_edit_content: $media instanceof Media && $content->isEditable($media),
            content: $media instanceof Media ? $content->read($media) : null,
            mime_type: $media?->mime_type,
            size: $media?->size,
        );
    }
}
