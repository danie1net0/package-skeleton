<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\ServiceProvider;
use VendorName\Skeleton\SkeletonServiceProvider;

it('publishes files that exist', function (string $tag): void {
    $paths = ServiceProvider::pathsToPublish(SkeletonServiceProvider::class, $tag);

    expect($paths)->toHaveCount(1)
        ->and(file_exists(array_key_first($paths)))->toBeTrue();
})->with([
    ':package_slug_without_prefix-config',
    ':package_slug_without_prefix-migrations',
    ':package_slug_without_prefix-views',
]);

it('registers the command', function (): void {
    expect(resolve(Kernel::class)->all())->toHaveKey('skeleton');
});
