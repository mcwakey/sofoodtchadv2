<?php

namespace App\Services;

use App\Models\Media;
use DOMDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaUploadService
{
    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
        'application/pdf' => 'pdf',
    ];

    public function store(UploadedFile $file, string $collection = 'default'): Media
    {
        $mime = (string) $file->getMimeType();
        $extension = self::MIME_EXTENSIONS[$mime] ?? null;
        if (! $extension) {
            throw ValidationException::withMessages(['files' => 'This file type is not permitted.']);
        }

        $contents = file_get_contents($file->getRealPath());
        if ($mime === 'image/svg+xml') {
            $contents = $this->sanitizeSvg($contents);
        }

        [$width, $height] = $this->dimensions($file, $mime, $contents);
        if ($width && $height && ($width > 12000 || $height > 12000 || ($width * $height) > 40000000)) {
            throw ValidationException::withMessages(['files' => 'The image dimensions are too large.']);
        }

        $folder = 'media/originals/'.date('Y/m');
        $basename = (string) Str::uuid();
        $path = "{$folder}/{$basename}.{$extension}";
        Storage::disk('public')->put($path, $contents);

        $derivatives = [];
        if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            $optimized = $this->webpDerivative($contents, $width, $height);
            if ($optimized) {
                $optimizedPath = 'media/optimized/'.date('Y/m')."/{$basename}-1600.webp";
                Storage::disk('public')->put($optimizedPath, $optimized);
                $derivatives['webp_1600'] = $optimizedPath;
            }
        }

        return Media::query()->create([
            'user_id' => auth()->id(),
            'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'path' => $path,
            'disk' => 'public',
            'size' => strlen($contents),
            'collection' => $collection,
            'width' => $width,
            'height' => $height,
            'custom_properties' => ['derivatives' => $derivatives, 'original_preserved' => true],
        ]);
    }

    private function sanitizeSvg(string $svg): string
    {
        if (preg_match('/<!DOCTYPE|<!ENTITY/i', $svg)) {
            throw ValidationException::withMessages(['files' => 'Unsafe SVG declarations are not permitted.']);
        }

        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument;
        if (! $document->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS)) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            throw ValidationException::withMessages(['files' => 'The SVG file is invalid.']);
        }

        $forbidden = ['script', 'foreignObject', 'iframe', 'object', 'embed', 'audio', 'video'];
        foreach ($forbidden as $tag) {
            while (($nodes = $document->getElementsByTagName($tag))->length) {
                $nodes->item(0)?->parentNode?->removeChild($nodes->item(0));
            }
        }

        foreach ($document->getElementsByTagName('*') as $element) {
            foreach (iterator_to_array($element->attributes ?? []) as $attribute) {
                $name = strtolower($attribute->name);
                $value = trim($attribute->value);
                if (str_starts_with($name, 'on') || (($name === 'href' || $name === 'xlink:href') && preg_match('/^(?:https?:|data:|javascript:)/i', $value))) {
                    $element->removeAttribute($attribute->name);
                }
            }
        }

        $safe = $document->saveXML($document->documentElement);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return $safe ?: '';
    }

    private function dimensions(UploadedFile $file, string $mime, string $contents): array
    {
        if ($mime === 'image/svg+xml') {
            $document = new DOMDocument;
            $document->loadXML($contents, LIBXML_NONET);
            $root = $document->documentElement;
            $width = (int) preg_replace('/[^0-9.]/', '', $root?->getAttribute('width') ?: '0');
            $height = (int) preg_replace('/[^0-9.]/', '', $root?->getAttribute('height') ?: '0');
            return [$width ?: null, $height ?: null];
        }

        if (! str_starts_with($mime, 'image/')) {
            return [null, null];
        }

        $size = @getimagesize($file->getRealPath());
        return $size ? [(int) $size[0], (int) $size[1]] : [null, null];
    }

    private function webpDerivative(string $contents, ?int $width, ?int $height): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring($contents);
        if (! $source) {
            return null;
        }

        $sourceWidth = $width ?: imagesx($source);
        $sourceHeight = $height ?: imagesy($source);
        $targetWidth = min(1600, $sourceWidth);
        $targetHeight = max(1, (int) round($sourceHeight * ($targetWidth / $sourceWidth)));
        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $sourceWidth, $sourceHeight);

        ob_start();
        imagewebp($target, null, 82);
        $webp = ob_get_clean();
        imagedestroy($target);
        imagedestroy($source);

        return $webp ?: null;
    }
}
