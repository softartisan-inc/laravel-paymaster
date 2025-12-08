<?php

namespace Softartisan\LaravelPaymaster\Commands;

use Illuminate\Console\Command;

class LaravelPaymasterCommand extends Command
{
    public $signature = 'laravel-paymaster';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
