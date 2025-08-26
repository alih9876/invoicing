<?php

namespace App\Http\Controllers;


use App\Models\SaleType;
use App\Models\Rate;
use Carbon\Carbon;
use Illuminate\Http\Request;


class RateController extends Controller
{

     public function index()
    {
        $SaleTypes = SaleType::all();
        if(!$SaleTypes->isEmpty()){
            $checkSaleTypes = 1;
        }
        else{
            $checkSaleTypes = 0;
        }
        $rates = Rate::orderBy('id','ASC')->get();
        return view('rates.index', compact('rates','checkSaleTypes'));
    }

    public function syncRates(Request $request)
    {
        $secretKey = env('FBR_SECRET_KEY');
        $today = Carbon::now()->format('d-M-Y'); // e.g. 05-Aug-2025
     
        $types = SaleType::all();

        foreach ($types as $type) {
               
            $url = "https://gw.fbr.gov.pk/pdi/v2/SaleTypeToRate?date={$today}&transTypeId={$type->type_id}&originationSupplier=5";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPGET, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $secretKey,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($error) {
                Log::error("Rate sync error for type {$type->type_id}: {$error}");
                continue;
            }

            $data = json_decode($response, true);
            if (!is_array($data)) {
                Log::warning("Unexpected API response for type {$type->type_id}: {$response}");
                continue;
            }

            // Clear previous rates for this type (optional)
            Rate::where('sale_type_id', $type->type_id)->delete();

            foreach ($data as $item) {
                Rate::create([
                    'rate_id'                => $item['ratE_ID'],
                    'rate_desc'              => $item['ratE_DESC'],
                    'rate_value'             => $item['ratE_VALUE'],
                    'sale_type_id'    => $type->type_id,
                ]);
            }
        }

        return redirect()->route('rates.index')->with('success', 'Synced successfully!');
        // return response()->json(['message' => 'Rates synchronized successfully']);
    }
}
