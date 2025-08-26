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

    
}
