<?php

namespace Stevengrant\PlanningCenterSdk\Commands;

use Illuminate\Console\Command;

class PlanningCenterSdkCommand extends Command
{
    public $signature = 'planning-center-sdk';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
