<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\HSCode;
use App\Models\Invoice;
use App\Models\Province;
use App\Models\SaleType;
use App\Models\Rate;
use App\Models\Uom;
use Carbon\Carbon;
use App\Models\InvoiceItem;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    private $excel;

    function __construct(Excel $excel)
    {
        $this->excel=$excel;
    }

     // Show list page
    public function index()
    {
      
      
        $invoices = Invoice::latest()->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    public function create(Excel $excel)
    {
        // $allRows = Excel::toArray(null, storage_path('app/HS_Codes_List.xlsx'))[0];
        //   // Remove the header row
        // $dataRows = array_slice($allRows, 1);
       
        // // Build HS Code => Description array
        // $hsCodes = [];
        // foreach ($dataRows as $row) {
        //     if (!empty($row[0]) && !empty($row[1])) {
        //         $hsCodes[trim($row[0])] = trim($row[1]);
        //     }
        // }
      
        $hsCodes = HSCode::orderBy('id','ASC')->get();
        $provinces = Province::orderBy('id','ASC')->get();
        $saleTypes = SaleType::orderBy('id','ASC')->get();
        return view('invoices.create',compact('hsCodes','provinces','saleTypes'));
    }


      public function store(Request $request)
    {
      
        $invoiceTypeGroup = $request->input('invoice_type_group');
    
        if($invoiceTypeGroup == 'Sales'){
            $request->validate([
                'invoice_type' => 'required|in:1,2,3,4',
                'ntn_cnic' => 'required|string',
                'buyer_seller_name' => 'required|string',
                'buyer_type' => 'required|string',
                'destination_address' => 'required|string',
                'sale_province' => 'required|string',
                'sale_type' => 'required|numeric',
                'total_retail_price' => 'required|numeric',
                'invoice_date' => 'required|date',
                'items' => 'required|array',
                'items.*.hs_code' => 'required|numeric',
                'items.*.product_description' => 'required|string',
                'items.*.rate' => 'required|numeric',
                'items.*.uom' => 'required|numeric',
                'items.*.quantity' => 'required|numeric',
                'items.*.value_sales_excluding_st' => 'required|numeric',
                'items.*.sales_tax_applicable' => 'required|numeric',
                'items.*.retail_price' => 'required|numeric',
                'items.*.st_withheld_at_source' => 'nullable|numeric',
                'items.*.extra_tax' => 'nullable|numeric',
                'items.*.further_tax' => 'nullable|numeric',
                'items.*.sro_schedule_no' => 'nullable|numeric',
                'items.*.total_values' => 'required|numeric',
                'items.*.item_sr_no' => 'nullable|numeric',
           
            ]);
        }
        else{
            $request->validate([
                'invoice_type' => 'required|in:1,2,3,4',
                'sellar_ntn_cnic' => 'required|string',
                'seller_name' => 'required|string',
                'seller_type' => 'required|string',
                'purchase_type' => 'required|numeric',
                'destination_address' => 'required|string',
                'sale_province' => 'required|string',
                'total_retail_price' => 'required|numeric',
                'invoice_date' => 'required|date',
                'items' => 'required|array',
                'items.*.hs_code' => 'required|numeric',
                'items.*.product_description' => 'required|string',
                'items.*.rate' => 'required|numeric',
                'items.*.uom' => 'required|numeric',
                'items.*.quantity' => 'required|numeric',
                'items.*.value_sales_excluding_st' => 'required|numeric',
                'items.*.sales_tax_applicable' => 'required|numeric',
                'items.*.retail_price' => 'required|numeric',
                'items.*.st_withheld_at_source' => 'nullable|numeric',
                'items.*.extra_tax' => 'nullable|numeric',
                'items.*.further_tax' => 'nullable|numeric',
                'items.*.sro_schedule_no' => 'nullable|numeric',
                'items.*.total_values' => 'required|numeric',
                'items.*.item_sr_no' => 'nullable|numeric',
           
            ]);
        }
    
        
        
      
        DB::beginTransaction();

        try {
               
            $currentYear = now()->format('y'); // e.g., '25' for 2025
              // Find the last invoice number that matches current year like CT/INV/25/%
            $latestInvoice = Invoice::where('invoice_no', 'like', "CT/INV/{$currentYear}/%")
                ->orderByDesc('id')
                ->first();

                 // Extract last increment (e.g., 01, 02, etc.)
            if ($latestInvoice && preg_match('/CT\/INV\/' . $currentYear . '\/(\d+)/', $latestInvoice->invoice_no, $matches)) {
                $lastIncrement = (int)$matches[1];
            } else {
                $lastIncrement = 0;
            }
        
            $newIncrement = str_pad($lastIncrement + 1, 2, '0', STR_PAD_LEFT);
            $invoiceNo = "CT/INV/{$currentYear}/{$newIncrement}";
            
               // Create invoice
               
            $invoice = Invoice::create($request->only([
                // 'bpos_id',
                'invoice_type',
                'invoice_type_group',
                'invoice_date',
                'ntn_cnic',
                'buyer_seller_name',
                'destination_address',
                'sale_province',
                'sale_type',
                'total_retail_price',
                'total_sales_tax_applicable',
                'total_value_sales_excluding_st'
            ]));

            if($invoiceTypeGroup == 'Sales'){
                $invoice->buyer_seller_type = $request->buyer_type;
                $invoice->ntn_cnic = $request->ntn_cnic;
                $invoice->buyer_seller_name = $request->buyer_seller_name;
                $invoice->buyer_seller_name = $request->buyer_seller_name;
                $getSaleType = SaleType::where('type_id',$request->sale_type)->first();
                if($getSaleType){
                    $SaleTypeID = $getSaleType->id;
                    $SaleTypeName = $getSaleType->Desc;
                }
                else{
                    $SaleTypeID = 0;
                    $SaleTypeName = '';
                }
                $invoice->invoice_no = $invoiceNo;
                $invoice->sale_type = $SaleTypeID;
                $invoice->save();
            }
            else{
                $invoice->buyer_seller_type = $request->seller_type;
                $invoice->ntn_cnic = $request->sellar_ntn_cnic;
                $invoice->buyer_seller_name = $request->seller_name;
                $getPurchaseType = SaleType::where('type_id',$request->purchase_type)->first();
                if($getPurchaseType){
                    $PurchaseTypeID = $getPurchaseType->id;
                    $PurchaseTypeName = $getPurchaseType->Desc;
                }
                else{
                    $PurchaseTypeID = 0;
                    $PurchaseTypeName = '';
                }
                $invoice->invoice_no = $invoiceNo;
                $invoice->sale_type = $PurchaseTypeID;
                $invoice->save();
            }

         
           
            $invoiceID = $invoice->id;
            // Create invoice items
            foreach ($request->items as $item) {
                $invoice->invoice_items()->create($item);
            }
          
        
            // Prepare API data
            $apiData = $this->prepareApiData($invoice);
          
            // dd(json_encode($apiData));
            // Submit to FBR API
            $apiResponse = $this->submitToFbr($apiData);
            
              
            if ($apiResponse['status'] === 200 && $apiResponse['response'] != ""  && $apiResponse['response']) {
                $getInvoice = Invoice::where('id',$invoiceID)->first();
                $getInvoice->status = 1;
                $getInvoice->json_response = json_encode($apiResponse['response']);
                $getInvoice->update();
                DB::commit();
                // return redirect()->route('invoices.index')
                // ->with('status', 'Invoice submitted to FBR and saved successfully.');
                // On success
                return redirect()->route('invoices.index')->with('success', 'Invoice submitted to FBR and saved successfully.');
            } else {
                // DB::rollBack();
                $getInvoice = Invoice::where('id',$invoiceID)->first();
                $getInvoice->status = 0;
                $getInvoice->json_response = json_encode($apiResponse['response']);
                $getInvoice->update();
                 DB::commit();
                return redirect()->route('invoices.index')->with('error', 'FBR API failed: ' . json_encode($apiResponse['response']));
                // return back()->withErrors(['fbr' => 'FBR API failed: ' . json_encode($apiResponse['response'])])
                //              ->withInput();
            }

        //     DB::commit();
        //     // Handle response
        // return back()->with('response', $apiResponse);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()])
                     ->withInput();
        }
     
    }





     private function submitToFbr(array $data)
    {
        $url = 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb';
        // $token = '07eabd29-fb34-3a2a-ab73-1ff4eb282aef'; // Sandbox token
         $token = env('FBR_SECRET_KEY'); // Sandbox token
     
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
            // 'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_VERBOSE, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
      
        return [
            'status' => $httpCode,
            'response_in_json' => $response,
            'response' => json_decode($response, true)
        ];
    }








      private function prepareApiData(Invoice $invoice)
    {
        
     
        if($invoice->invoice_type == 2){
            $invoiceType = 'Sale Invoice';
        }
        else if($invoice->invoice_type == 3){
            $invoiceType = 'Debit Note';
        }
        else if($invoice->invoice_type == 1){
            $invoiceType = 'Purchase Invoice';
        }
        else if($invoice->invoice_type == 4){
            $invoiceType = 'Credit Note';
        }

        if($invoice->invoice_type_group == 'Sales'){
            $sellerNTNCNIC = settings('sellar_ntn');
            $sellerBusinessName = settings('sellar_name');
            $sellerProvince = settings('sellar_province');
            $sellerAddress = settings('sellar_address');
            $buyerNTNCNIC = $invoice->ntn_cnic;
            $buyerBusinessName = $invoice->buyer_seller_name;
            $buyerProvince = $invoice->sale_province;
            $buyerAddress = $invoice->destination_address;
        }
        else{
            $sellerNTNCNIC = $invoice->ntn_cnic;
            $sellerBusinessName = $invoice->buyer_seller_name;
            $sellerProvince = $invoice->sale_province;
            $sellerAddress = $invoice->destination_address;
            $buyerNTNCNIC = settings('buyer_ntn');
            $buyerBusinessName = settings('buyer_name');
            $buyerProvince = settings('buyer_province');
            $buyerAddress = settings('buyer_address');
        }
        $getSaleType = SaleType::where('id',$invoice->sale_type)->first();
        if($getSaleType){
            $SaleTypeData = $getSaleType->Desc;
        }
        else{
            $SaleTypeData = '';
        }
     
        if($invoice->invoice_type_group == 'Sales'){
            return [
                'invoiceType' => $invoiceType,
                // 'invoiceDate' => $invoice->invoice_date->format('Y-m-d'),
                'invoiceDate' => $invoice->invoice_date,
                'sellerNTNCNIC' => $sellerNTNCNIC,
                'sellerBusinessName' => $sellerBusinessName,
                'sellerProvince' => $sellerProvince,
                'sellerAddress' => $sellerAddress,
                'buyerNTNCNIC' => $buyerNTNCNIC,
                'buyerBusinessName' => $buyerBusinessName,
                'buyerProvince' => $buyerProvince,
                'buyerAddress' => $buyerAddress,
                'buyerRegistrationType' => ucfirst(strtolower($invoice->buyer_seller_type)),
                'invoiceRefNo' => "",
                "scenarioId"=> "SN001",
                'items' => $invoice->invoice_items->map(function ($item) use ($SaleTypeData) {
                    $getHsCode = HSCode::where('id',$item->hs_code)->first();
                    if($getHsCode){
                        $HSCode = $getHsCode->hs_code;
                    }
                    else{
                        $HSCode = "";
                    }

                    $getRate = Rate::where('id',(int)$item->rate)->first();
                    if($getRate){
                        $Rate = $getRate->rate_desc;
                    }
                    else{
                        $Rate = "";
                    }


                    $getUom = Uom::where('uom_id',$item->uom)->first();
                    if($getUom){
                        $Uom = $getUom->uom_desc;
                    }
                    else{
                        $Uom = "";
                    }
                     
                    // return [
                    //     'hsCode' => $HSCode,
                    //     'productDescription' => $item->product_description,
                    //     'rate' => $Rate,
                    //     'uoM' => $Uom,
                    //     'quantity' => number_format($item->quantity, 4),
                    //     'totalValues' => $item->total_values,
                    //     'valueSalesExcludingST' => $item->value_sales_excluding_st,
                    //     'fixedNotifiedValueOrRetailPrice' => $item->retail_price,
                    //     'salesTaxApplicable' => $item->sales_tax_applicable,
                    //     'salesTaxWithheldAtSource' => $item->st_withheld_at_source ?? 0.00,
                    //     'extraTax' => $item->extra_tax ?? 0.00,
                    //     'furtherTax' => $item->further_tax ?? 0.00,
                    //     'sroScheduleNo' => $item->sro_schedule_no ?? "",
                    //     'fedPayable' => $item->fed_payable ?? 0.00,
                    //     'discount' => 0.00,
                    //     'saleType' => $SaleTypeData,
                    //     'sroItemSerialNo' => ""
                    // ];
                    return [
                        'hsCode' => $HSCode,
                        'productDescription' => $item->product_description,
                        'rate' => $Rate,
                        'uoM' => $Uom,
                        'quantity' => (int)$item->quantity,
                        'totalValues' => (int)$item->total_values,
                        'valueSalesExcludingST' => (int)$item->value_sales_excluding_st,
                        'fixedNotifiedValueOrRetailPrice' => (int)$item->retail_price,
                        'salesTaxApplicable' => (int)$item->sales_tax_applicable,
                        'salesTaxWithheldAtSource' => (int)$item->st_withheld_at_source ?? 0,
                        'extraTax' => (int)$item->extra_tax ?? 0,
                        'furtherTax' => (int)$item->further_tax ?? 0,
                        'sroScheduleNo' => $item->sro_schedule_no ?? "",
                        'fedPayable' => (int)$item->fed_payable ?? 0,
                        'discount' => 0,
                        'saleType' => $SaleTypeData,
                        'sroItemSerialNo' => ""
                    ];
                })->toArray()
            ];
        }
        else{
             return [
                'invoiceType' => $invoiceType,
                // 'invoiceDate' => $invoice->invoice_date->format('Y-m-d'),
                'invoiceDate' => $invoice->invoice_date,
                'sellerNTNCNIC' => $sellerNTNCNIC,
                'sellerBusinessName' => $sellerBusinessName,
                'sellerProvince' => $sellerProvince,
                'sellerAddress' => $sellerAddress,
                'buyerNTNCNIC' => $buyerNTNCNIC,
                'buyerBusinessName' => $buyerBusinessName,
                'buyerProvince' => $buyerProvince,
                'buyerAddress' => $buyerAddress,
                'sellarRegistrationType' => $invoice->buyer_seller_type,
                'invoiceRefNo' => "",
                "scenarioId"=> "SN001",
                'items' => $invoice->invoice_items->map(function ($item) use ($SaleTypeData) {
                    $getHsCode = HSCode::where('id',$item->hs_code)->first();
                    if($getHsCode){
                        $HSCode = $getHsCode->hs_code;
                    }
                    else{
                        $HSCode = "";
                    }

                    $getRate = Rate::where('id',(int)$item->rate)->first();
                    if($getRate){
                        $Rate = $getRate->rate_desc;
                    }
                    else{
                        $Rate = "";
                    }


                    $getUom = Uom::where('uom_id',$item->uom)->first();
                    if($getUom){
                        $Uom = $getUom->uom_desc;
                    }
                    else{
                        $Uom = "";
                    }

                // return [
                //         'hsCode' => $HSCode,
                //         'productDescription' => $item->product_description,
                //         'rate' => $Rate,
                //         'uoM' => $Uom,
                //         'quantity' => number_format($item->quantity, 4),
                //         'totalValues' => $item->total_values,
                //         'valueSalesExcludingST' => $item->value_sales_excluding_st,
                //         'fixedNotifiedValueOrRetailPrice' => $item->retail_price,
                //         'salesTaxApplicable' => $item->sales_tax_applicable,
                //         'salesTaxWithheldAtSource' => $item->st_withheld_at_source ?? 0.00,
                //         'extraTax' => $item->extra_tax ?? 0.00,
                //         'furtherTax' => $item->further_tax ?? 0.00,
                //         'sroScheduleNo' => $item->sro_schedule_no ?? "",
                //         'fedPayable' => $item->fed_payable ?? 0.00,
                //         'discount' => 0.00,
                //         'saleType' => $SaleTypeData,
                //         'sroItemSerialNo' => ""
                // ];
                    return [
                        'hsCode' => $HSCode,
                        'productDescription' => $item->product_description,
                        'rate' => $Rate,
                        'uoM' => $Uom,
                        'quantity' => (int)$item->quantity,
                        'totalValues' => (int)$item->total_values,
                        'valueSalesExcludingST' => (int)$item->value_sales_excluding_st,
                        'fixedNotifiedValueOrRetailPrice' => (int)$item->retail_price,
                        'salesTaxApplicable' => (int)$item->sales_tax_applicable,
                        'salesTaxWithheldAtSource' => (int)$item->st_withheld_at_source ?? 0,
                        'extraTax' => (int)$item->extra_tax ?? 0,
                        'furtherTax' => (int)$item->further_tax ?? 0,
                        'sroScheduleNo' => $item->sro_schedule_no ?? "",
                        'fedPayable' => (int)$item->fed_payable ?? 0,
                        'discount' => 0,
                        'saleType' => $SaleTypeData,
                        'sroItemSerialNo' => ""
                    ];
                })->toArray()
            ];
        }
    
    }




     public function viewDetail($invoice_id)
    {
        $invoice = Invoice::where('id',$invoice_id)->first();
        return view('invoices.view_detail',compact('invoice'));
    }



    public function getRatesBySaleType($type_id)
    {
        $saleType = SaleType::where('type_id', $type_id)->with('rates')->first();

        if (!$saleType) {
            return response()->json(['success' => false, 'rates' => []]);
        }

        return response()->json([
            'success' => true,
            'rates' => $saleType->rates->map(function($rate) {
                return [
                    'id' => $rate->id,
                    'rate_value' => $rate->rate_value,
                    'rate_desc'  => $rate->rate_desc,
                ];
            }),
        ]);
    }



    public function getUomsByHsCode($id)
    {
        $hsCode = HSCode::with('uoms')->find($id);

        if (!$hsCode) {
            return response()->json(['success' => false, 'uoms' => []]);
        }

        return response()->json([
            'success' => true,
            'uoms' => $hsCode->uoms->map(function($uom) {
                return [
                    'uom_id' => $uom->uom_id,
                    'uom_desc' => $uom->uom_desc,
                ];
            }),
        ]);
    }




    public function getRegistrationType(Request $request)
    {
      
      
        $registrationNo = $request->query('registration_no');
        
        if (!$registrationNo) {
            return response()->json(['success' => false, 'message' => 'Registration number is required']);
        }
    
        $token = env('FBR_SECRET_KEY'); // Sandbox token
        $url = "https://gw.fbr.gov.pk/dist/v1/Get_Reg_Type";
        $payload = json_encode(['Registration_No' => $registrationNo]);
    
       
        // 3. Make GET request with query parameter
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $token,
        ])->get($url, [
            'Registration_No' => $registrationNo,
        ]);

         // 4. Check for HTTP errors
        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'FBR API request failed',
                'status'  => $response->status(),
                'body'    => $response->body(),
            ], 502);
        }


         // 5. Decode & validate
        $data = $response->json();
        if (!isset($data['REGISTRATION_TYPE'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid response from FBR',
                'body'    => $data,
            ], 502);
        }


        // 6. Return success
        return response()->json([
            'success'           => true,
            'registration_type' => $data['REGISTRATION_TYPE'],
        ]);

        
     
        // $ch = curl_init($url);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, [
        //     'Content-Type: application/json',
        //     'Authorization: Bearer ' . $token
        // ]);
        // curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
        // $response = curl_exec($ch);
        // $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // curl_close($ch);
       
        // if ($httpcode !== 200 || !$response) {
        //     return response()->json(['success' => false, 'message' => 'FBR API request failed']);
        // }
    
        // $data = json_decode($response, true);
        // if (!isset($data['REGISTRATION_TYPE'])) {
        //     return response()->json(['success' => false, 'message' => 'Invalid response from FBR']);
        // }
    
        // return response()->json([
        //     'success' => true,
        //     'registration_type' => $data['REGISTRATION_TYPE']
        // ]);
    }





      public function getStatusType(Request $request)
    {
      
        $today = Carbon::now()->format('Y-m-d'); 
        $registrationNo = $request->query('registration_no');
        
        if (!$registrationNo) {
            return response()->json(['success' => false, 'message' => 'Registration number is required']);
        }
    
        $token = env('FBR_SECRET_KEY'); // Sandbox token
        $url = "https://gw.fbr.gov.pk/dist/v1/statl";
        $payload = json_encode(['Registration_No' => $registrationNo]);
    
       
        // 3. Make GET request with query parameter
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $token,
        ])->get($url, [
            'regno' => $registrationNo,
            'date' => $today,
        ]);

      
         // 4. Check for HTTP errors
        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'FBR API request failed',
                'status'  => $response->status(),
                'body'    => $response->body(),
            ], 502);
        }


        
         // 5. Decode & validate
        $data = $response->json();
      
        if (!isset($data['status'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid response from FBR',
                'body'    => $data,
            ], 502);
        }

         
        // 6. Return success
        return response()->json([
            'success'           => true,
            'status' => $data['status'],
        ]);

        
     
     
    }

}
