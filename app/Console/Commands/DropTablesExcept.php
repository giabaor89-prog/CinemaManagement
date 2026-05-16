<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:drop-tables-except')]
#[Description('Command description')]
class DropTablesExcept extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
