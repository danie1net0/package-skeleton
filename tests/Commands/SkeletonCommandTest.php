<?php

declare(strict_types=1);

use Illuminate\Console\Command;

it('runs successfully', function (): void {
    $this->artisan('skeleton')
        ->expectsOutput('All done')
        ->assertExitCode(Command::SUCCESS);
});
