<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Console\Commands;

use Illuminate\Console\Command;
use Performing\MeilisearchRag\Support\KnowledgeConfig;
use Performing\MeilisearchRag\Support\KnowledgeMeilisearch;

final class EnsureIndexCommand extends Command
{
    protected $signature = 'meilisearch-rag:ensure-index
        {index? : Optional index name. Omit to initialize the configured knowledge index.}
        {--embedder= : Optional embedder name. Defaults to package config.}
        {--dimensions= : Optional embedding dimensions. Defaults to package config.}';

    protected $description = 'Ensure a Meilisearch RAG index or embedder exists.';

    public function handle(KnowledgeMeilisearch $meilisearch): int
    {
        $index = $this->argument('index');
        $embedder = $this->option('embedder');
        $dimensions = $this->option('dimensions');

        $embedder = is_string($embedder) && $embedder !== '' ? $embedder : null;
        $dimensions = is_numeric($dimensions) ? (int) $dimensions : null;

        if (is_string($index) && $index !== '') {
            $meilisearch->ensureEmbedder($index, $embedder, $dimensions);

            $this->components->info(sprintf(
                'Meilisearch embedder [%s] is ready on index [%s].',
                $embedder ?? (string) KnowledgeConfig::get('embedder', 'default'),
                $index,
            ));

            return self::SUCCESS;
        }

        $meilisearch->ensureIndex();

        $this->components->info(sprintf(
            'Meilisearch RAG index [%s] is ready with embedder [%s].',
            (string) KnowledgeConfig::get('index', 'knowledge_chunks'),
            (string) KnowledgeConfig::get('embedder', 'default'),
        ));

        return self::SUCCESS;
    }
}
