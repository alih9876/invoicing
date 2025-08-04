<?php

namespace App\Http\Controllers;

use App\Models\HSCode;
use Illuminate\Http\Request;

class HsCodeController extends Controller
{
    public function index()
    {
        $hs_codes = HSCode::all();
        return view('hs_codes.index', compact('hs_codes'));
    }

    public function sync(Request $request)
    {
        $secretKey = env('FBR_SECRET_KEY');
        $url = 'https://gw.fbr.gov.pk/pdi/v1/itemdesccode';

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
                HSCode::updateOrCreate(
                    ['hs_code' => $item['hS_CODE']],
                    ['description' => $item['description']]
                );
            }
            return redirect()->route('hs_codes.index')->with('success', 'Synced successfully!');
        } else {
            return back()->with('error', 'Failed to sync. HTTP Status: ' . $httpCode);
        }
    }

}