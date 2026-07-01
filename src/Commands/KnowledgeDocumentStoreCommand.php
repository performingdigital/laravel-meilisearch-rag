<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Commands;

use Illuminate\Http\UploadedFile;
use Performing\CommandBus\Command;
use Spatie\LaravelData\Attributes\Validation\File;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Mimes;
use Spatie\LaravelData\Data;

final class KnowledgeDocumentStoreCommand extends Data implements Command
{
    public function __construct(
        #[File]
        #[Max(10240)]
        #[Mimes('txt', 'md', 'docx')]
        public UploadedFile $document,
    ) {}
}
