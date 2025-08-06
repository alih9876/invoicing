<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HSCode;
use App\Models\Invoice;
use App\Models\Province;
use App\Models\SaleType;
use App\Models\InvoiceItem;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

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
      
       
        $request->validate([
            'invoice_type' => 'required|in:1,2,3,4',
            'ntn_cnic' => 'required|string',
            'buyer_seller_name' => 'required|string',
            'destination_address' => 'required|string',
            'sale_type' => 'required|integer',
            'total_retail_price' => 'required|numeric',
            'invoice_date' => 'required|date',

            // 'bpos_id' => 'required|string',
            // 'total_sales_tax_applicable' => 'nullable|numeric',
            // 'total_st_withheld_at_source' => 'nullable|numeric',
            // 'total_extra_tax' => 'nullable|numeric',
            // 'total_fed_payable' => 'nullable|numeric',
            // 'total_withheld_income_tax' => 'nullable|numeric',
            // 'total_cvt' => 'nullable|numeric',
            // 'distributor_ntn_cnic' => 'nullable|string',
            // 'distributor_name' => 'nullable|string',

            
            'items' => 'required|array',
            'items.*.hs_code' => 'required|string',
            'items.*.product_code' => 'required|string',
            'items.*.product_description' => 'required|string',
            'items.*.rate' => 'required|numeric',
            'items.*.uom' => 'required|string',
            'items.*.quantity' => 'required|numeric',
            'items.*.value_sales_excluding_st' => 'required|numeric',
            'items.*.sales_tax_applicable' => 'required|numeric',
            'items.*.retail_price' => 'required|numeric',
            'items.*.st_withheld_at_source' => 'nullable|numeric',
            'items.*.extra_tax' => 'nullable|numeric',
            'items.*.further_tax' => 'nullable|numeric',
            'items.*.sro_schedule_no' => 'nullable|string',
            'items.*.total_values' => 'required|numeric',
            'items.*.cvt' => 'nullable|numeric',
            // 'items.*.fed_payable' => 'nullable|numeric',
           
            // 'items.*.wh_it_1' => 'nullable|numeric',
            // 'items.*.wh_it_2' => 'nullable|numeric',
            // 'items.*.wh_it_section_1' => 'nullable|string',
            // 'items.*.wh_it_section_2' => 'nullable|string',
           
        ]);

        
      
        DB::beginTransaction();

        try {
        
            
               // Create invoice
            $invoice = Invoice::create($request->only([
                // 'bpos_id',
                'invoice_type',
                'invoice_date',
                'ntn_cnic',
                'buyer_seller_name',
                'destination_address',
                'sale_province',
                'sale_type',
                'total_retail_price',
                //    'total_sales_tax_applicable',
                // 'total_st_withheld_at_source',
                // 'total_extra_tax',
                // 'total_fed_payable',
                // 'total_withheld_income_tax',
                // 'total_cvt',
                // 'distributor_ntn_cnic',
                // 'distributor_name'
            ]));

             
            $invoiceID = $invoice->id;
            // Create invoice items
            foreach ($request->items as $item) {
                $invoice->invoice_items()->create($item);
            }

           
            // Prepare API data
            $apiData = $this->prepareApiData($invoice);
            // Submit to FBR API
            $apiResponse = $this->submitToFbr($apiData);
           
             
            if ($apiResponse['status'] === 200) {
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
        $url = 'https://esp.fbr.gov.pk:8244/DigitalInvoicing/v1/PostInvoiceData_v1';
        $token = '07eabd29-fb34-3a2a-ab73-1ff4eb282aef'; // Sandbox token

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'response' => json_decode($response, true)
        ];
    }








      private function prepareApiData(Invoice $invoice)
    {
        
        return [
            'bposId' => $invoice->bpos_id,
            'invoiceType' => (string)$invoice->invoice_type,
            // 'invoiceDate' => $invoice->invoice_date->format('Y-m-d'),
             'invoiceDate' => $invoice->invoice_date,
            'ntN_CNIC' => $invoice->ntn_cnic,
            'buyerSellerName' => $invoice->buyer_seller_name,
            'destinationAddress' => $invoice->destination_address,
            'saleType' => $invoice->sale_type,
            'totalSalesTaxApplicable' => $invoice->total_sales_tax_applicable,
            'totalRetailPrice' => $invoice->total_retail_price,
            'totalSTWithheldAtSource' => $invoice->total_st_withheld_at_source,
            'totalExtraTax' => $invoice->total_extra_tax,
            'totalFEDPayable' => $invoice->total_fed_payable,
            'totalWithheldIncomeTax' => $invoice->total_withheld_income_tax,
            'totalCVT' => $invoice->total_cvt,
            'distributor_NTN_CNIC' => $invoice->distributor_ntn_cnic,
            'distributorName' => $invoice->distributor_name,
            'invoiceItemDetails' => $invoice->invoice_items->map(function ($item) {
                return [
                    'hscode' => $item->hs_code,
                    'productCode' => $item->product_code,
                    'productDescription' => $item->product_description,
                    'rate' => $item->rate,
                    'uoM' => $item->uom,
                    'quantity' => $item->quantity,
                    'valueSalesExcludingST' => $item->value_sales_excluding_st,
                    'salesTaxApplicable' => $item->sales_tax_applicable,
                    'retailPrice' => $item->retail_price,
                    'stWithheldAtSource' => $item->st_withheld_at_source,
                    'extraTax' => $item->extra_tax,
                    'furtherTax' => $item->further_tax,
                    'sroScheduleNo' => $item->sro_schedule_no,
                    'fedPayable' => $item->fed_payable,
                    'cvt' => $item->cvt,
                    'whiT_1' => $item->wh_it_1,
                    'whiT_2' => $item->wh_it_2,
                    'whiT_Section_1' => $item->wh_it_section_1,
                    'whiT_Section_2' => $item->wh_it_section_2,
                    'totalValues' => $item->total_values
                ];
            })->toArray()
        ];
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
    
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
       
        if ($httpcode !== 200 || !$response) {
            return response()->json(['success' => false, 'message' => 'FBR API request failed']);
        }
    
        $data = json_decode($response, true);
        if (!isset($data['REGISTRATION_TYPE'])) {
            return response()->json(['success' => false, 'message' => 'Invalid response from FBR']);
        }
    
        return response()->json([
            'success' => true,
            'registration_type' => $data['REGISTRATION_TYPE']
        ]);
    }


}
