<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Enums;

enum KnowledgeDocumentStatus: string
{
    case Pending = 'pending';
    case Indexing = 'indexing';
    case Indexed = 'indexed';
    case Failed = 'failed';

    public function value(): string
    {
        return $this->value;
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Indexing => 'Indexing',
            self::Indexed => 'Indexed',
            self::Failed => 'Failed',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value() => $status->label()])
            ->all();
    }
}
