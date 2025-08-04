<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Imports\HsCodesImport;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalInvoices'      => Invoice::count(),
            'totalRevenue'       => Invoice::sum('total_retail_price'),
            'pendingInvoices'    => Invoice::where('status', 0)->count(),
            'successfulInvoices' => Invoice::where('status', 1)->count(),
        ]);
    }


     public function showUploadForm()
    {
        return view('hs_codes.upload');
    }


     /**
     * Handle the uploaded Excel and import.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        Excel::import(new HsCodesImport, $request->file('file'));

        return redirect()->back()->with('success', 'HS codes imported successfully!');
    }


}
