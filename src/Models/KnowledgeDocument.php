<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Performing\MeilisearchRag\Database\Factories\KnowledgeDocumentFactory;
use Performing\MeilisearchRag\Enums\KnowledgeDocumentStatus;
use Plank\Mediable\Mediable;

final class KnowledgeDocument extends Model
{
    use HasFactory;
    use Mediable;

    protected $guarded = [];

    protected static function newFactory(): KnowledgeDocumentFactory
    {
        return KnowledgeDocumentFactory::new();
    }

    protected function casts(): array
    {
        return [
            'status' => KnowledgeDocumentStatus::class,
            'metadata' => 'array',
            'indexed_at' => 'datetime',
        ];
    }
}
