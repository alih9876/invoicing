<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Province;

class ProvinceController extends Controller
{
    // Show list with Sync button
    public function index()
    {
        $provinces = Province::orderBy('Code')->get();
        return view('provinces.index', compact('provinces'));
    }

    // Fetch & sync from FBR API
    public function sync()
    {
        $secretKey = env('FBR_SECRET_KEY');
    
        $url = 'https://gw.fbr.gov.pk/pdi/v1/provinces';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET'); // It's a GET request
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $secretKey
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);
        if ($httpCode === 200 && is_array($result)) {
            foreach ($result as $item) {
                Province::updateOrCreate(
                    ['Code' => $item['stateProvinceCode']],
                    ['Desc' => $item['stateProvinceDesc']]
                );
            }

            return redirect()->route('provinces.index')->with('success', 'Provinces synced successfully.');
        }

        return redirect()->route('provinces.index')->with('error', 'Failed to sync provinces.');
    }
}