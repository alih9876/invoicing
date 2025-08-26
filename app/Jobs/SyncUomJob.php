<?php

namespace App\Jobs;

use App\Models\HSCode;
use App\Models\Uom;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncUomJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public HSCode $hsCode;
    public string $secretKey;

    /**
     * Create a new job instance.
     */
    public function __construct(HSCode $hsCode)
    {
        $this->hsCode = $hsCode;
        $this->secretKey = env('FBR_SECRET_KEY');
        // Optional: set per-job timeout
        $this->timeout = 120;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $url = sprintf(
            'https://gw.fbr.gov.pk/pdi/v2/HS_UOM?hs_code=%s&annexure_id=3',
            $this->hsCode->hs_code
        );

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->secretKey,
                'Content-Type: application/json',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 60,
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($error) {
            Log::error("UOM sync error for HS code {$this->hsCode->hs_code}: {$error}");
            return;
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            Log::warning("Unexpected UOM API response for HS code {$this->hsCode->hs_code}: {$response}");
            return;
        }

        // Delete existing UOMs for this HS code
        Uom::where('hs_code_id', $this->hsCode->id)->delete();

        foreach ($data as $item) {
            Uom::create([
                'uom_id'      => $item['uoM_ID'],
                'uom_desc'    => $item['description'],
                'hs_code_id'  => $this->hsCode->id,
            ]);
        }

        Log::info("UOM synced for HS code {$this->hsCode->hs_code}");
    }
}