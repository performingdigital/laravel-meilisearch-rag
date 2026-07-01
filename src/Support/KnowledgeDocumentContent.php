<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

use Illuminate\Support\Facades\Storage;
use Plank\Mediable\Media;

final class KnowledgeDocumentContent
{
    public function isEditable(Media $media): bool
    {
        return in_array(strtolower($media->extension), ['txt', 'md', 'markdown'], true);
    }

    public function read(Media $media): ?string
    {
        if (! $this->isEditable($media)) {
            return null;
        }

        $content = Storage::disk($media->disk)->get($media->getDiskPath());

        return is_string($content) ? $content : null;
    }

    public function write(Media $media, string $content): void
    {
        Storage::disk($media->disk)->put($media->getDiskPath(), $content);

        $media->update([
            'size' => Storage::disk($media->disk)->size($media->getDiskPath()),
        ]);
    }
}
