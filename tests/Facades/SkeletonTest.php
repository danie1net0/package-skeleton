<?php

declare(strict_types=1);

use VendorName\Skeleton\Facades\Skeleton as SkeletonFacade;
use VendorName\Skeleton\Skeleton;

it('resolves the package class', function (): void {
    expect(SkeletonFacade::getFacadeRoot())->toBeInstanceOf(Skeleton::class);
});
