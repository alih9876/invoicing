<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Invoice;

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
}
