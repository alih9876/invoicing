<?php

namespace App\Jobs;

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;

class UomsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        \Log::info('Starting fbr:sync-uoms via queue');
        Artisan::call('fbr:sync-uoms');
        \Log::info('fbr:sync-uoms completed', [
            'output' => Artisan::output()
        ]);
    }
}