<?php

declare(strict_types=1);

namespace Performing\MeilisearchRag\Support;

use Illuminate\Support\Facades\Storage;
use Plank\Mediable\Media;
use RuntimeException;
use ZipArchive;

final class KnowledgeTextExtractor
{
    public function extract(Media $media): string
    {
        return match (strtolower($media->extension)) {
            'txt', 'md', 'markdown' => $this->plainText($media),
            'docx' => $this->docx($media),
            default => throw new RuntimeException("Unsupported knowledge document type [{$media->extension}]."),
        };
    }

    private function plainText(Media $media): string
    {
        $content = Storage::disk($media->disk)->get($media->getDiskPath());

        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException('The uploaded document does not contain readable text.');
        }

        return $this->normalize($content);
    }

    private function docx(Media $media): string
    {
        $path = Storage::disk($media->disk)->path($media->getDiskPath());
        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            throw new RuntimeException('Unable to read the uploaded DOCX document.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! is_string($xml) || $xml === '') {
            throw new RuntimeException('The uploaded DOCX document does not contain readable text.');
        }

        $xml = preg_replace('/<w:tab\/>/', ' ', $xml) ?? $xml;
        $xml = preg_replace('/<\/w:p>/', "\n", $xml) ?? $xml;

        return $this->normalize(strip_tags($xml));
    }

    private function normalize(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? $text;

        $text = trim($text);

        if ($text === '') {
            throw new RuntimeException('The uploaded document does not contain readable text.');
        }

        return $text;
    }
}
