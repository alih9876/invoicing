<?php

namespace App\Http\Controllers;

use App\Models\SaleType;
use Illuminate\Http\Request;

class SaleTypeController extends Controller
{
    public function index()
    {
        $sale_types = SaleType::all();
        return view('sale_types.index', compact('sale_types'));
    }

    public function sync(Request $request)
    {
        $secretKey = env('FBR_SECRET_KEY');
        $url = 'https://gw.fbr.gov.pk/pdi/v1/transtypecode';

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

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200) {
            $data = json_decode($response, true);
            foreach ($data as $item) {
                SaleType::updateOrCreate(
                    ['type_id' => $item['transactioN_TYPE_ID']],
                    ['Desc' => $item['transactioN_DESC']]
                );
            }
            return redirect()->route('sales_type.index')->with('success', 'Synced successfully!');
        } else {
            return back()->with('error', 'Failed to sync. HTTP Status: ' . $httpCode);
        }
    }

}