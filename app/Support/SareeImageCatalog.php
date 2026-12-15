<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Shared editorial imagery for every saree storefront template.
 *
 * The catalog deliberately returns relative public paths so it can be used by
 * templates whose existing assets live in either /storefront or /templates/*.
 */
final class SareeImageCatalog
{
    /** @var list<string> */
    private const FILES = [
        'saree-01.avif',
        'saree-02.avif',
        'saree-03.avif',
        'saree-04.avif',
        'saree-05.avif',
        'saree-06.avif',
        'saree-07.avif',
        'saree-08.avif',
        'saree-09.avif',
        'saree-10.avif',
        'saree-11.jpg',
        'saree-12.jpg',
        'saree-13.jpg',
        'saree-14.jpg',
        'saree-15.jpg',
        'saree-16.jpg',
        'saree-17.jpg',
        'saree-18.jpg',
    ];

    /** @var array<string, list<int>> */
    private const CATEGORY_INDICES = [
        'bridal' => [0, 3, 8, 13, 16],
        'silk' => [1, 4, 9, 14, 17],
        'festive' => [2, 5, 10, 15],
        'pastel' => [6, 11],
        'handloom' => [7, 12],
    ];

    /**
     * Return paths rooted at /public, suitable for asset().
     *
     * @return list<string>
     */
    public static function rootFiles(): array
    {
        return array_map(static fn (string $file): string => 'templates/saree-collection/'.$file, self::FILES);
    }

    /**
     * Return paths relative to a template's existing asset directory.
     *
     * `storefront` is /storefront, while `template` is /templates/{template}.
     * Keeping the paths relative lets the current template markup stay intact.
     *
     * @return list<string>
     */
    public static function relativeFiles(string $context = 'root'): array
    {
        $prefix = match ($context) {
            'storefront' => '../templates/saree-collection/',
            'template' => '../saree-collection/',
            default => 'templates/saree-collection/',
        };

        return array_map(static fn (string $file): string => $prefix.$file, self::FILES);
    }

    public static function forIndex(int $index = 0, string $context = 'root'): string
    {
        $files = self::relativeFiles($context);

        return $files[$index % count($files)];
    }

    public static function forCategory(?string $category, int $index = 0, string $context = 'root'): string
    {
        $files = self::relativeFiles($context);
        $indices = self::CATEGORY_INDICES[self::categoryKey($category)] ?? range(0, count($files) - 1);
        $fileIndex = $indices[$index % count($indices)];

        return $files[$fileIndex];
    }

    public static function categoryKey(?string $category): string
    {
        $value = Str::lower((string) $category);

        return match (true) {
            Str::contains($value, ['bridal', 'wedding', 'zari', 'banarasi', 'kanjivaram']) => 'bridal',
            Str::contains($value, ['silk', 'tissue', 'satin', 'chanderi']) => 'silk',
            Str::contains($value, ['festive', 'party', 'occasion', 'celebration']) => 'festive',
            Str::contains($value, ['pastel', 'organza', 'chiffon', 'georgette']) => 'pastel',
            Str::contains($value, ['cotton', 'handloom', 'daily', 'everyday', 'linen']) => 'handloom',
            default => 'festive',
        };
    }

    /** @return array<string, list<string>> */
    public static function categoryManifest(): array
    {
        $files = self::rootFiles();

        return array_map(
            static fn (array $indices): array => array_map(static fn (int $index): string => $files[$index], $indices),
            self::CATEGORY_INDICES,
        );
    }
}
