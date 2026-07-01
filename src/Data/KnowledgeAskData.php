<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Data;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class KnowledgeAskData extends Data
{
    public function __construct(
        #[Min(3)]
        #[Max(4000)]
        public string $question,
    ) {}
}
