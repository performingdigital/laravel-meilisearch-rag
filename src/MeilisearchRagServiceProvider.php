<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag;

use Illuminate\Support\ServiceProvider;
use Performing\CommandBus\Facades\CommandBus;
use Performing\MeilisearchRag\Console\Commands\EnsureIndexCommand;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentDeleteCommand;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentReindexCommand;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentStoreCommand;
use Performing\MeilisearchRag\Commands\KnowledgeDocumentUpdateCommand;
use Performing\MeilisearchRag\Commands\KnowledgeTextStoreCommand;
use Performing\MeilisearchRag\Handlers\KnowledgeDocumentDeleteHandler;
use Performing\MeilisearchRag\Handlers\KnowledgeDocumentReindexHandler;
use Performing\MeilisearchRag\Handlers\KnowledgeDocumentStoreHandler;
use Performing\MeilisearchRag\Handlers\KnowledgeDocumentUpdateHandler;
use Performing\MeilisearchRag\Handlers\KnowledgeTextStoreHandler;

final class MeilisearchRagServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/meilisearch-rag.php', 'meilisearch-rag');
    }

    public function boot(): void
    {
        CommandBus::registerMany([
            KnowledgeDocumentDeleteCommand::class => KnowledgeDocumentDeleteHandler::class,
            KnowledgeDocumentReindexCommand::class => KnowledgeDocumentReindexHandler::class,
            KnowledgeDocumentStoreCommand::class => KnowledgeDocumentStoreHandler::class,
            KnowledgeDocumentUpdateCommand::class => KnowledgeDocumentUpdateHandler::class,
            KnowledgeTextStoreCommand::class => KnowledgeTextStoreHandler::class,
        ]);

        if ($this->app->runningInConsole()) {
            $this->commands([
                EnsureIndexCommand::class,
            ]);
        }

        $this->publishes([
            __DIR__ . '/../config/meilisearch-rag.php' => config_path('meilisearch-rag.php'),
        ], 'meilisearch-rag-config');

        $this->publishesMigrations([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'meilisearch-rag-migrations');
    }
}
