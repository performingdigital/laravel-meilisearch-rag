<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Commands;

use Performing\CommandBus\Command;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;

final class KnowledgeTextStoreCommand extends Data implements Command
{
    public function __construct(
        #[Min(3)]
        #[Max(255)]
        public string $title,

        #[Min(10)]
        #[Max(200000)]
        public string $content,
    ) {}
}
