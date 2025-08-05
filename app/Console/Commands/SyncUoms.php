<?php

namespace App\Console\Commands;

use App\Jobs\SyncUomJob;
use App\Models\HSCode;
use Illuminate\Console\Command;

class SyncUoms extends Command
{
    protected $signature = 'fbr:sync-uoms';
    protected $description = 'Dispatch jobs to sync UOMs for all HS codes via FBR API';

    public function handle()
    {
        $this->info('Starting UOM sync...');

        HSCode::chunk(50, function ($batch) {
            foreach ($batch as $hsCode) {
                SyncUomJob::dispatch($hsCode)->onQueue('low');
                $this->line("Dispatched job for HS code: {$hsCode->hs_code}");
            }
        });

        $this->info('All jobs dispatched.');
        return 0;
    }
}