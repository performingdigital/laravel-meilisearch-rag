<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Commands;

use Performing\CommandBus\Command;
use Spatie\LaravelData\Data;

final class KnowledgeDocumentReindexCommand extends Data implements Command
{
    public function __construct(public int $id) {}
}
