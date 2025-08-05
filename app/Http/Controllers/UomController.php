<?php

namespace App\Http\Controllers;


use App\Models\HSCode;
use App\Models\Uom;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Jobs\SyncUomJob;


class UomController extends Controller
{

     public function index()
    {
        $HSCodes = HSCode::all();
        if(!$HSCodes->isEmpty()){
            $checkHsCodes = 1;
        }
        else{
            $checkHsCodes = 0;
        }
        $uoms = Uom::orderBy('id','ASC')->get();
        return view('uoms.index', compact('uoms','checkHsCodes'));
    }

    // public function syncUoms(Request $request)
    // {
    //     $secretKey = env('FBR_SECRET_KEY');
    //     $today = Carbon::now()->format('d-M-Y'); // e.g. 05-Aug-2025
     
    //     $hsCodes = HSCode::all();

    //     foreach ($hsCodes as $type) {
    //         $url = "https://gw.fbr.gov.pk/pdi/v2/HS_UOM?hs_code={$type->hs_code}&annexure_id=3";
         
    //         // $url = "https://gw.fbr.gov.pk/pdi/v2/SaleTypeToRate?date={$today}&transTypeId={$type->type_id}&originationSupplier=5";
    //         $ch = curl_init();
    //         curl_setopt($ch, CURLOPT_URL, $url);
    //         curl_setopt($ch, CURLOPT_HTTPGET, true);
    //         curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //             'Authorization: Bearer ' . $secretKey,
    //             'Content-Type: application/json',
    //         ]);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //         curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    //         $response = curl_exec($ch);
    //         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //         $error = curl_error($ch);
    //         curl_close($ch);

    //         if ($error) {
    //             Log::error("Uom sync error for type {$type->uom_id}: {$error}");
    //             continue;
    //         }

            
    //         $data = json_decode($response, true);
             
    //         if (!is_array($data)) {
    //             Log::warning("Unexpected API response for type {$type->uom_id}: {$response}");
    //             continue;
    //         }

    //         // Clear previous rates for this type (optional)
    //         Uom::where('hs_code_id', $type->id)->delete();

    //         foreach ($data as $item) {
    //             Uom::create([
    //                 'uom_id'                => $item['uoM_ID'],
    //                 'uom_desc'              => $item['description'],
    //                 'hs_code_id'    => $type->id,
    //             ]);
    //         }
    //     }

    //     return redirect()->route('uom.index')->with('success', 'Synced successfully!');
    //     // return response()->json(['message' => 'Rates synchronized successfully']);
    // }


    public function syncUoms(Request $request)
    {
        $hsCodes = HSCode::all();

        foreach ($hsCodes as $hsCode) {
            SyncUomJob::dispatch($hsCode)->onQueue('low');
        }

        return redirect()->route('uom.index')->with('success', 'FBR UOM sync jobs dispatched successfully.');
    }

}
