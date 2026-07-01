<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

final class KnowledgeConfig
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return config("meilisearch-rag.{$key}", config("ai.knowledge.{$key}", $default));
    }
}
