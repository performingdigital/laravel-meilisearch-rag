<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Commands;

use Illuminate\Http\UploadedFile;
use Performing\CommandBus\Command;
use Spatie\LaravelData\Attributes\Validation\File;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Mimes;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;

final class KnowledgeDocumentUpdateCommand extends Data implements Command
{
    public function __construct(
        #[Nullable]
        #[Min(10)]
        #[Max(200000)]
        public ?string $content = null,

        #[Nullable]
        #[File]
        #[Max(10240)]
        #[Mimes('txt', 'md', 'docx')]
        public ?UploadedFile $document = null,

        #[Nullable]
        public ?int $id = null,
    ) {}
}
