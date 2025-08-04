<?php

namespace App\Http\Controllers;

use App\Models\SroSchedule;
use Illuminate\Http\Request;

class SROScheduleController extends Controller
{
    public function index()
    {
        $sro_schedules = SroSchedule::all();
        return view('sro_schedules.index', compact('sro_schedules'));
    }

    public function sync(Request $request)
    {
        $secretKey = env('FBR_SECRET_KEY');
        $url = 'https://gw.fbr.gov.pk/pdi/v1/SroSchedule?rate_id=280&date=4-Aug-2025';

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
        dd($response);
        if ($httpCode == 200) {
            $data = json_decode($response, true);
            foreach ($data as $item) {
                SaleType::updateOrCreate(
                    ['sro_id' => $item['srO_ID']],
                    ['Desc' => $item['srO_DESC']]
                );
            }
            return redirect()->route('sro_schedule.index')->with('success', 'Synced successfully!');
        } else {
            return back()->with('error', 'Failed to sync. HTTP Status: ' . $httpCode);
        }
    }

}