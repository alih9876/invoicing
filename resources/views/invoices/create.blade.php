<!DOCTYPE html>
<html>
<head>
    <title>FBR Digital Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- HEAD -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-section h3 {
            margin-bottom: 20px;
            color: #0d6efd;
        }
        .item-row {
            margin-bottom: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h1 class="h3">Create Digital Invoice</h1>
            </div>

            <div class="card-body">
              @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
            
                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Error!</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif  

            @if(session('response'))
               <div class="alert alert-info">
                   <h3>API Response:</h3>
                   <pre>{{ print_r(session('response'), true) }}</pre>
               </div>
            @endif


                <form method="POST" action="{{ route('invoices.store') }}">
                    @csrf

                    
                            {{-- <div class="col-md-3">
                                <label class="form-label">BPOS ID</label>
                                <input type="text" name="bpos_id" class="form-control" placeholder="BPOS ID">
                            </div> --}}
                           
                    <!-- Invoice Header Section -->
                    <div class="form-section">

                        <div class="text-center mb-4">
                            <label class="fw-bold me-3">Type:</label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="invoice_type_group" id="radioPurchases" value="Purchases">
                                <label class="form-check-label" for="radioPurchases">Purchases</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="invoice_type_group" id="radioSales" value="Sales" checked>
                                <label class="form-check-label" for="radioSales">Sales</label>
                            </div>
                        
                           
                        </div>



                        <h3>Invoice Information</h3>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Buyer Registration No.*</label>
                                <input type="text" name="ntn_cnic" class="form-control" required>
                            </div>

                          

                            <div class="col-md-4">
                                <label class="form-label">Buyer Name*</label>
                                <input type="text" name="buyer_seller_name" class="form-control" required>
                            </div>


                       
                             <div class="col-md-4">
                                <label class="form-label">Invoice Type*</label>
                                <select name="invoice_type" id="invoice_type_select" class="form-select" required>
                                        <option value="">Select Type</option>
                                        <option value="2">Sales Invoice</option>
                                        <option value="3">Debit Note</option>
                                </select>
                            </div>

                          

                        
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Invoice Date*</label>
                                <input type="date" name="invoice_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sale Origination Province Of Supplier*</label>
                                <select name="sale_province" class="form-select" required>
                                    <option value="">Select Province</option>
                                    @foreach($provinces as $key => $province)
                                        <option value="{{ $province->Desc }}">{{ $province->Desc }}</option>
                                    @endforeach
                               
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Destination Of Supply*</label>
                                <input type="text" name="destination_address" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Sale Type*</label>
                                <select id="sale_type" name="sale_type" class="form-select" required>
                                    <option value="">Select Sale Type</option>
                                    @foreach($saleTypes as $key => $saleType)
                                        <option value="{{ $saleType->Desc }}">{{ $saleType->Desc }}</option>
                                    @endforeach
                                    {{-- <option value="1">{{__('Goods at standard rate (default)')}}</option> --}}
                                </select>
                            </div>


                      
                        </div>

                     
                        <input type="hidden" name="total_retail_price" id="total_retail_price">
                    </div>

                    <!-- Invoice Items Section -->
                    <div class="form-section">
                        <h3>Invoice Items</h3>
                        <div id="items-container">
                            <div class="item-row" data-index="0">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">HS Code Description*</label>
                                          <select name="items[0][hs_code]" class="form-select hs-code-select" required>
                                            <option value="">Select HS Code</option>
                                                @foreach($hsCodes as $code => $hscode)
                                                       <option value="{{ $hscode->hs_code }}">{{ $hscode->hs_code }} -- {{ $hscode->description }}</option>
                                                @endforeach
                                            </select>
                                    
                                    </div>
                                </div>
                                <br>

                                <div id="item-template" class="d-none">
                                    <div class="item-row" data-index="__INDEX__">
                                        <select name="items[__INDEX__][hs_code]" class="form-select hs-code-select" required>
                                            <option value="">Select HS Code</option>
                                            @foreach($hsCodes as $code => $hscode)
                                                <option value="{{ $hscode->hs_code }}">{{ $hscode->hs_code }} -- {{ $hscode->description }}</option>
                                            @endforeach
                                        </select>
                                        <!-- Add other inputs here as needed -->
                                    </div>
                                </div>

                                {{-- <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Product Code*</label>
                                        <input readonly type="text" name="items[0][product_code]" value="" class="form-control">
                                    </div>
                                </div>
                                <br> --}}



                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Product Description*</label>
                                         <input type="text" name="items[0][product_description]" class="form-control" required>
                                    </div>
                                </div>
                                <br>



                                <div class="row g-3">
                                 
                                    <div class="col-md-4">
                                        <label class="form-label">Rate (%)*</label>
                                        {{-- <input type="number" step="0.01" name="items[0][rate]" class="form-control" required readonly> --}}
                                        <select name="items[0][rate]" class="form-select rate-select" required>
                                            <option value="">Select Rate</option>
                                            <!-- Add more if needed -->
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">UoM*</label>
                                        <select name="items[0][uom]" class="form-control">
                                            <option value=""> Select UOM </option>
                                            {{-- <option value="U1000003">MT</option>
                                            <option value="U1000005">SET</option>
                                            <option value="U1000006">KWH</option>
                                            <option value="U1000008">40KG</option>
                                            <option value="U1000009">Liter</option>
                                            <option value="U1000011">Sq Yard</option>
                                            <option value="U1000012">Bag</option>
                                            <option value="U1000013">KG</option>
                                            <option value="U1000046">MMBTU</option>
                                            <option value="U1000048">Meter</option>
                                            <option value="U1000053">Carat</option>
                                            <option value="U1000055">Cubic Metre</option>
                                            <option value="U1000057">Dozen</option>
                                            <option value="U1000059">Gram</option>
                                            <option value="U1000061">Gallon</option>
                                            <option value="U1000063">Kilogram</option>
                                            <option value="U1000065">Pound</option>
                                            <option value="U1000067">Timber Logs</option>
                                            <option value="U1000069">Pieces</option>
                                            <option value="U1000071">Packs</option>
                                            <option value="U1000073">Pair</option>
                                            <option value="U1000075">Square Foot</option>
                                            <option value="U1000077">Square Metre</option>
                                            <option value="U1000079">Thousand Unit</option>
                                            <option value="U1000081">Mega Watt</option>
                                            <option value="U1000083">Foot</option>
                                            <option value="U1000085">Barrels</option>
                                            <option value="U1000087">Number</option>
                                            <option value="U1000004">Bill of lading</option>
                                            <option value="U1000088">Others</option> --}}
                                        </select>
                                      
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Quantity/ Electricity Units*</label>
                                        <input type="number" step="0.01" name="items[0][quantity]" class="form-control" required>
                                    </div>
                                </div>
                                <br>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Value Excl. ST*</label>
                                        <input type="number" step="0.01" name="items[0][value_sales_excluding_st]" class="form-control" required>
                                    </div>

                               

                                    <div class="col-md-4">
                                        <label class="form-label">Sales Tax*</label>
                                        <input type="number" step="0.01" name="items[0][sales_tax_applicable]" class="form-control" required readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Retail Price*</label>
                                        <input type="number" step="0.01" name="items[0][retail_price]" class="form-control" required readonly>
                                    </div>
                                </div>
                                  <br>

                                <div class="row g-3 mt-2">
                                    <div class="col-md-4">
                                        <label class="form-label">ST Withheld</label>
                                        <input type="number" step="0.01" name="items[0][st_withheld_at_source]" class="form-control" readonly>
                                    </div>

                               

                                    <div class="col-md-4">
                                        <label class="form-label">Extra Tax</label>
                                        <input type="number" step="0.01" name="items[0][extra_tax]" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Further Tax</label>
                                        <input type="number" step="0.01" name="items[0][further_tax]" class="form-control">
                                    </div>

                                    
                                </div>
                                  <br>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-4">
                                        <label class="form-label">Total Values*</label>
                                        <input type="number" step="0.01" name="items[0][total_values]" value="0" class="form-control" required readonly>
                                    </div>


                                    <div class="col-md-4">
                                        <label class="form-label">SRO/Schedule No</label>
                                        <select name="items[0][sro_schedule_no]" class="form-control">
                                            <option value=""> Select SRO/Schedule No</option>
                                            {{-- <option value="S1000012">FED 1st Schedule</option>
                                            <option value="S1000047">946(I)/2013</option>
                                            <option value="S1000055">572(I)/2014</option>
                                            <option value="S1000056">898(I)/2013</option>
                                            <option value="S1000058">549(I)/2008</option>
                                            <option value="S1000059">646(I)/2005</option>
                                            <option value="S1000061">863(I)/2007</option>
                                            <option value="S1000062">Zero Rated Elec.</option>
                                            <option value="S1000063">Zero Rated Gas</option>
                                            <option value="S1000065">Section 4(b)</option>
                                            <option value="S1000066">670(I)/2013</option>
                                            <option value="S1000067">1007(I)/2005</option>
                                            <option value="S1000068">164(I)/2010</option>
                                            <option value="S1000069">172(I)/2006</option>
                                            <option value="S1000070">326(I)/2008</option>
                                            <option value="S1000071">408(I)/2012</option>
                                            <option value="S1000072">539(I)/2008</option>
                                            <option value="S1000073">542(I)/2008</option>
                                            <option value="S1000074">551(I)/2008</option>
                                            <option value="S1000075">727(I)/2011</option>
                                            <option value="S1000076">76(I)/2008</option>
                                            <option value="S1000077">880(I)/2007</option>
                                            <option value="S1000080">FED 3rd Schedule Table I</option>
                                            <option value="S1000081">FED 3rd Schedule Table II</option>
                                            <option value="S1000082">525(I)/2008</option>
                                            <option value="S1000083">811(I)/2009</option>
                                            <option value="S1000084">802(I)/2009</option>
                                            <option value="S1000085">678(I)/2004</option>
                                            <option value="S1000086">760(I)/2012</option>
                                            <option value="S1000087">499(I)/2013</option>
                                            <option value="S1000088">501(I)/2013</option>
                                            <option value="S1000089">896(I)/2013</option>
                                            <option value="S1000090">DTRE</option>
                                            <option value="S1000095">342(I)/2002</option>
                                            <option value="S1000096">188(I)/2015</option>
                                            <option value="S1000100">213(I)/2013</option>
                                            <option value="S1000106">327(I)/2008</option>
                                            <option value="S1000107">484(I)/2015</option>
                                            <option value="S1000118">1180(I)/2016</option>
                                            <option value="S1000119">21(I)/2017</option>
                                            <option value="S1000120">91(I)/2017</option>
                                            <option value="S1000121">125(I)/2017</option>
                                            <option value="S1000122">223(I)/2017</option>
                                            <option value="S1000123">408(I)/2017</option>
                                            <option value="S1000124">581(I)/2017</option>
                                            <option value="S1000126">608(I)/2012</option>
                                            <option value="S1000127">79(I)/2012</option>
                                            <option value="S1000128">657(I)/2013</option>
                                            <option value="S1000130">398(I)/2015</option>
                                            <option value="S1000335">292(I)/2017</option>
                                            <option value="S1000345">867(I)/2017</option>
                                            <option value="S1000346">757(I)/2017</option>
                                            <option value="S1000347">713(I)/2017</option>
                                            <option value="S1000349">984(I)/2017</option>
                                            <option value="S1000350">641(I)/2017</option>
                                            <option value="S1000352">781(I)2018</option>
                                            <option value="S1000353">777(I)2018</option>
                                            <option value="S1000358">1167(I)/2018</option>
                                            <option value="S1000359">1308(I)/2018</option>
                                            <option value="S1000360">1125(I)/2011</option>
                                            <option value="S1000362">253(I)/2019</option>
                                            <option value="S1000371">8th Schedule Table II</option>
                                            <option value="S1000383">6th Schedule Table I</option>
                                            <option value="S1000384">6th Schedule Table II</option>
                                            <option value="S1000387">5th Schedule</option>
                                            <option value="S1000390">495(I)/2016</option>
                                            <option value="S1000394">3rd Schedule</option>
                                            <option value="S1000395">590(I)/2017</option>
                                            <option value="S1000396">Section 49</option>
                                            <option value="S1000397">587(I)/2017</option>
                                            <option value="S1000398">237(I)/2020</option>
                                            <option value="S1000399">6th Schedule Table III</option>
                                            <option value="S1000404">1450(I)/2021</option>
                                            <option value="S1000408">1579(1)/2021</option>
                                            <option value="S1000412">1604(I)/2021</option>
                                            <option value="S1000416">01(I)/2022</option>
                                            <option value="S1000420">88(I)/2022</option>
                                            <option value="S1000424">183(I)/2022</option>
                                            <option value="S1000429">321(I)/2022</option>
                                            <option value="S1000431">ICTO Table II</option>
                                            <option value="S1000433">1212(I)/2018</option>
                                            <option value="S1000441">1636(1)/2022</option>
                                            <option value="S1000446">9th Schedule</option>
                                            <option value="S1000449">297(I)/2023-Table-II</option>
                                            <option value="S1000450">297(I)/2023-Table-I</option>
                                            <option value="S1000451">8th Schedule Table I</option>
                                            <option value="S1000452">ICTO Table I</option> --}}
                                        </select>
                                       
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Item Sr.No.</label>
                                            <select name="items[0][item_sr_no]" class="form-control">
                                                <option value=""> Select Item Sr.No.</option>
                                            </select>
                                        {{-- <input type="number" step="0.01" name="items[0][cvt]" class="form-control" required> --}}
                                    </div>
                                </div>

                           
                                <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove Item</button>
                            </div>
                        </div>
                        <button type="button" id="add-item" class="btn btn-secondary mt-3">Add Another Item</button>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Submit to FBR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {

           

            const $invoiceTypeSelect = $('#invoice_type_select');

            const salesOptions = [
                { value: '2', text: 'Sales Invoice' },
                { value: '3', text: 'Debit Note' }
            ];

            const purchaseOptions = [
                { value: '1', text: 'Purchase Invoice' },
                { value: '4', text: 'Credit Note' }
            ];


            function updateInvoiceTypeOptions(mode) {
                $invoiceTypeSelect.empty().append('<option value="">Select Type</option>');

                const options = mode === 'Purchases' ? purchaseOptions : salesOptions;

                $.each(options, function (i, opt) {
                    $invoiceTypeSelect.append($('<option>', {
                        value: opt.value,
                        text: opt.text
                    }));
                });
            }

            // Initial set on page load
            const defaultMode = $('input[name="invoice_type_group"]:checked').val();
            updateInvoiceTypeOptions(defaultMode);

            // When radio changes
            $('input[name="invoice_type_group"]').on('change', function () {
                const selectedMode = $(this).val();
                updateInvoiceTypeOptions(selectedMode);
            });


             // 0) Cache originals
            const $invoiceInfo    = $('.form-section').first();              // the whole “Invoice Information” section
            const origInvoiceInfo = $invoiceInfo.html();                     // its original HTML
            const $firstRow       = $('#items-container .item-row').first(); // the very first item‑row
            const origFirstRow    = $firstRow.clone();                       // clone for later


             // keep track of how many items we’ve got
            let itemIndex = $('#items-container .item-row').length;

               // cache the first row’s HTML as our template
            // const $templateRow = $('#items-container .item-row').first().clone();
            const $templateRow = $('#items-container .item-row').clone();

            $('.hs-code-select').select2({
                placeholder: "Select HS Code",
                allowClear: true,
                width: '100%'
            });


             // 1) whenever sale_type changes, (de)activate all rate fields
            $('#sale_type').on('change', function () {
                const saleType = $(this).val();

                $('.rate-select').each(function () {
                    const $select = $(this);
                
                    if (saleType === '1') {
                        // Remove if already exists (to avoid duplicates), then add
                        $select.find('option[value="18.00"]').remove();
                        $select.append('<option value="18.00">18%</option>');
                    } else {
                        // Clear and remove 18% if not applicable
                        $select.val('');
                        $select.find('option[value="18.00"]').remove();
                    }
                
                    // Make sure it's always enabled
                    $select.prop('disabled', false);
                });
            });



            // whenever any hs_code select changes (works for dynamic rows too)
            $(document).on('change', 'select[name$="[hs_code]"]', function() {
                // get the full “CODE--DESC” text
                const fullText = $(this).find('option:selected').text().trim();
                // find the row container
                const $row = $(this).closest('.item-row');
                // set its product_description input to that text
                $row.find('input[name$="[product_description]"]')
                    .val(fullText);
                    // .prop('readonly', true);   // keep it read-only
            });


           
          

            // helper to reset all form fields inside a row
            function resetFields($row) {
                $row.find('input').val('');
                $row.find('select').prop('selectedIndex', 0);
              
              
                // $row.find('input[name$="[product_code]"]').val('');
                $row.find('input[name$="[total_values]"]').val(0);
            }


            // “Add Another Item” handler
        $('#add-item').click(function() {
          
            // clone the template
            const $newRow = $templateRow.clone();

            // update its data-index
            $newRow.attr('data-index', itemIndex);

            // re‑map all name="items[0][...]" → "items[itemIndex][...]"
            $newRow.find('[name]').each(function() {
                const oldName = $(this).attr('name');
                // replace the first numeric index in the name
                const newName = oldName.replace(/items\[\d+\]/, `items[${itemIndex}]`);
                $(this).attr('name', newName);
            });

             // Clear values
            $newRow.find('input, select').val('');
             // clear values & unlock rate by default
            $newRow.find('input, select').each(function() {
                $(this).val('');
                if ($(this).attr('name').endsWith('[rate]')) {
                    $(this).prop('readonly', false);
                }
            });

            // clear any values
            resetFields($newRow);

          
            // append and increment
            $('#items-container').append($newRow);
                // Re-initialize select2 for new row
            $newRow.find('.hs-code-select').select2({
                placeholder: "Select HS Code",
                allowClear: true,
                width: '100%'
            });


             // 6) if sale_type === "1", force the rate field to 18.00 + readonly
            const $rateSelect = $newRow.find('select[name$="[rate]"]');

            if ($('#sale_type').val() === '1') {
                $rateSelect.find('option[value="18.00"]').remove();
                $rateSelect.append('<option value="18.00">18%</option>');
            } else {
                $rateSelect.find('option[value="18.00"]').remove();
            }


        

            itemIndex++;

            if ($('input[name="invoice_type_group"]:checked').val() === 'Purchases') {
                    toPurchases();
            } else {
                    toSales();
            } 

        });


         // “Remove Item” handler (delegated so it works on cloned rows)
        $('#items-container').on('click', '.remove-row', function() {
            // if there's only one left, don’t remove
            if ($('#items-container .item-row').length > 1) {
                $(this).closest('.item-row').remove();
            }
        });

        

         // 5) Value Excl. ST → Sales Tax & Retail Price
            // $(document).on('input', 'input[name$="[value_sales_excluding_st]"]', function() {
           
            //     const $row = $(this).closest('.item-row');
            //     const valueExcl = parseFloat($(this).val()) || 0;
                    
            //     const rate = parseFloat($row.find('input[name$="[rate]"]').val()) || 0;
            
            //     // compute
            //     const salesTax = rate > 0 ? +(valueExcl / rate).toFixed(2) : 0;
            //     const retail  = +(valueExcl + salesTax).toFixed(2);
            
            //     // populate
            //     $row.find('input[name$="[sales_tax_applicable]"]')
            //         .val(salesTax.toFixed(2));
            //     $row.find('input[name$="[retail_price]"]')
            //         .val(retail.toFixed(2))
            //         .prop('readonly', true);
            // });



            $(document).on('input change', 'input[name$="[value_sales_excluding_st]"], input[name$="[rate]"]', function() {
                const $row      = $(this).closest('.item-row');
                const valueExcl = parseFloat($row.find('input[name$="[value_sales_excluding_st]"]').val()) || 0;
                const rate      = parseFloat($row.find('input[name$="[rate]"]').val()) || 0;

                // CORRECT tax calculation (value * rate / 100)
                const salesTax = rate > 0
                    ? parseFloat((valueExcl * rate / 100).toFixed(2))
                    : 0;

                // Retail = value + tax
                const retail = parseFloat((valueExcl + salesTax).toFixed(2));

                // populate back into row
                $row.find('input[name$="[sales_tax_applicable]"]')
                    .val(salesTax.toFixed(2));
                $row.find('input[name$="[retail_price]"]')
                    .val(retail.toFixed(2))
                    .prop('readonly', true);
            });




             // 6) Grand Total of all retail_price fields → #total_retail_price
            function updateTotalRetail() {
                let sum = 0;
                $('input[name$="[retail_price]"]').each(function() {
                    const v = parseFloat($(this).val()) || 0;
                    sum += v;
                });
                // 2 decimal places
                $('#total_retail_price').val(sum.toFixed(2));
            }



            // Extend your existing 'Value Excl. ST → Sales Tax & Retail Price' listener:
            $(document).off('input change', 'input[name$="[value_sales_excluding_st]"], input[name$="[rate]"]') // remove old
        $(document).on('input change', 'input[name$="[value_sales_excluding_st]"], input[name$="[rate]"]', function() {
                const $row      = $(this).closest('.item-row');
                const valueExcl = parseFloat($row.find('input[name$="[value_sales_excluding_st]"]').val()) || 0;
                const rate      = parseFloat($row.find('input[name$="[rate]"]').val()) || 0;

                // CORRECT tax calculation (value * rate / 100)
                const salesTax = rate > 0
                    ? parseFloat((valueExcl * rate / 100).toFixed(2))
                    : 0;

                // Retail = value + tax
                const retail = parseFloat((valueExcl + salesTax).toFixed(2));

                // populate back into row
                $row.find('input[name$="[sales_tax_applicable]"]')
                    .val(salesTax.toFixed(2));
                $row.find('input[name$="[retail_price]"]')
                    .val(retail.toFixed(2))
                    .prop('readonly', true);
             updateTotalRetail();
        });





             // also recalc if someone manually removes a row
            $(document).off('click', '.remove-row');
            $(document).on('click', '.remove-row', function() {
                $(this).closest('.item-row').remove();
                updateTotalRetail();
            });




            // and after adding a new row, make sure total updates (new row has blank retail so sum unchanged)
            $('#add-item').off('click');
            $('#add-item').on('click', function() {
                
                // your existing clone logic here…
                  // clone the template
                const $newRow = $templateRow.clone();

                // update its data-index
                $newRow.attr('data-index', itemIndex);

                // re‑map all name="items[0][...]" → "items[itemIndex][...]"
                $newRow.find('[name]').each(function() {
                    const oldName = $(this).attr('name');
                    // replace the first numeric index in the name
                    const newName = oldName.replace(/items\[\d+\]/, `items[${itemIndex}]`);
                    $(this).attr('name', newName);
                });

                 // Clear values
                $newRow.find('input, select').val('');

                 // clear values & unlock rate by default
                $newRow.find('input, select').each(function() {
                    $(this).val('');
                    if ($(this).attr('name').endsWith('[rate]')) {
                        $(this).prop('readonly', false);
                    }
                });

                // clear any values
                resetFields($newRow);

                // append and increment
                $('#items-container').append($newRow);

                $newRow.find('.hs-code-select').select2({
                    placeholder: "Select HS Code",
                    allowClear: true,
                    width: '100%'
                });

                 // 6) if sale_type === "1", force the rate field to 18.00 + readonly
                const $rateSelect = $newRow.find('select[name$="[rate]"]');

                if ($('#sale_type').val() === '1') {
                    $rateSelect.find('option[value="18.00"]').remove();
                    $rateSelect.append('<option value="18.00">18%</option>');
                } else {
                    $rateSelect.find('option[value="18.00"]').remove();
                }
                itemIndex++;
                if ($('input[name="invoice_type_group"]:checked').val() === 'Purchases') {
                    toPurchases();
                } else {
                    toSales();
                    updateTotalRetail();
                } 
            });


             // finally, kick it off once on page load in case you have existing rows
            updateTotalRetail();

            // $(document).on('click', '.remove-row', function() {
            //     $(this).closest('.item-row').remove();
            // });
            });



              // 0) Cache all the “purchase-only” snippets:
        const tplSellerReg = `
          <div class="col-md-4 purchase-field" data-pur="reg">
            <label class="form-label">Seller Registration No.*</label>
            <input type="text" name="sellar_ntn_cnic" class="form-control" required>
          </div>`;
        const tplSellerName = `
          <div class="col-md-4 purchase-field" data-pur="name">
            <label class="form-label">Seller Name*</label>
            <input type="text" name="seller_name" class="form-control" required>
          </div>`;
        const tplPurchaseType = `
          <div class="col-md-6 purchase-field" data-pur="type">
            <label class="form-label">Purchase Type*</label>
            <select id="purchase_type" name="purchase_type" class="form-select" required>
              <option value=\"\">Select Purchase Type</option>
              <option value=\"1\">Goods at standard rate (default)</option>
            </select>
          </div>`;
        const tplValuePurchases = idx => `
          <div class="col-md-4 purchase-field" data-pur="value">
            <label class="form-label">Value of Purchases*</label>
            <input type="number" step="0.01" name="items[${idx}][value_of_purchases]" class="form-control" required>
          </div>`;
        const tplSTAgent = idx => `
          <div class="col-md-4 purchase-field" data-pur="st">
            <label class="form-label">ST Withheld As WH Agent</label>
            <input type="number" step="0.01" name="items[${idx}][st_withheld_as_wh_agent]" class="form-control" readonly>
          </div>`;
        const tplInputCredit = idx => `
          <div class="col-md-4 purchase-field" data-pur="credit">
            <label class="form-label">Input Credit Not Allowed</label>
            <input type="number" step="0.01" name="items[${idx}][input_credit_not_allowed]" class="form-control">
          </div>`;
        const tplFedCharged = idx => `
          <div class="col-md-4 purchase-field" data-pur="fed">
            <label class="form-label">Fed Charged*</label>
            <input type="number" step="0.01" name="items[${idx}][fed_charged]" value="0" class="form-control" required readonly>
          </div>`;



            // 1) Swapper functions
            function toPurchases() {
              // HEADER:
              // 1a) Buyer Reg → hide
              const $bReg = $('input[name="ntn_cnic"]').closest('.col-md-4');
              $bReg.hide().find('input').prop('required', false);
              if (!$bReg.next('.purchase-field[data-pur="reg"]').length) {
                $bReg.after(tplSellerReg);
              }
          
              // 1b) Buyer Name → hide
              const $bName = $('input[name="buyer_seller_name"]').closest('.col-md-4');
              $bName.hide().find('input').prop('required', false);
              if (!$bName.next('.purchase-field[data-pur="name"]').length) {
                $bName.after(tplSellerName);
              }
          
              // 1c) Sale Type → hide
              const $sType = $('#sale_type').closest('.col-md-6');
              $sType.hide().find('select').prop('required', false);
              if (!$sType.next('.purchase-field[data-pur="type"]').length) {
                $sType.after(tplPurchaseType);
              }
          
              // ITEMS: for each row swap the item‑specific fields
              $('.item-row').each(function() {
                const $row = $(this);
                const idx = $row.data('index');
            
                // Value Excl → hide, insert Value of Purchases
                const $val = $row.find('input[name$="[value_sales_excluding_st]"]')
                                 .closest('.col-md-4');
                $val.hide().find('input').prop('required', false);
                if (!$val.next('.purchase-field[data-pur="value"]').length) {
                  $val.after(tplValuePurchases(idx));
                }
            
                // ST Withheld → hide, insert ST Agent
                const $st = $row.find('input[name$="[st_withheld_at_source]"]')
                                .closest('.col-md-4');
                $st.hide();
                if (!$st.next('.purchase-field[data-pur="st"]').length) {
                  $st.after(tplSTAgent(idx));
                }
            
                // Further Tax → hide, insert Input Credit
                const $ft = $row.find('input[name$="[further_tax]"]').closest('.col-md-4');
                $ft.hide();
                if (!$ft.next('.purchase-field[data-pur="credit"]').length) {
                  $ft.after(tplInputCredit(idx));
                }
            
                // Total Values → hide, insert Fed Charged
                const $tv = $row.find('input[name$="[total_values]"]').closest('.col-md-4');
                $tv.hide();
                if (!$tv.next('.purchase-field[data-pur="fed"]').length) {
                  $tv.after(tplFedCharged(idx));
                }
            
                // SRO/Schedule No → simply hide
                $row.find('select[name$="[sro_schedule_no]"]').closest('.col-md-4').hide();
                $row.find('select[name$="[item_sr_no]"]').closest('.col-md-4').hide();
                // CVT → hide
                // $row.find('input[name$="[cvt]"]').closest('.col-md-4').hide();
              });
            }



            function toSales() {
                // HEADER: show original, remove purchase fields
                $('input[name="ntn_cnic"]').closest('.col-md-4')
                  .show().find('input').prop('required', true);
                $('.purchase-field[data-pur="reg"]').remove();
            
                $('input[name="buyer_seller_name"]').closest('.col-md-4')
                  .show().find('input').prop('required', true);
                $('.purchase-field[data-pur="name"]').remove();
            
                $('#sale_type').closest('.col-md-6')
                  .show().find('select').prop('required', true);
                $('.purchase-field[data-pur="type"]').remove();
            
                // ITEMS: revert each row
                $('.item-row').each(function() {
                const $row = $(this);
                // Value Excl
                $row.find('input[name$="[value_sales_excluding_st]"]').closest('.col-md-4')
                    .show().find('input').prop('required', true);
                $row.find('.purchase-field[data-pur="value"]').remove();
                
                // ST Withheld
                $row.find('input[name$="[st_withheld_at_source]"]').closest('.col-md-4').show();
                $row.find('.purchase-field[data-pur="st"]').remove();
                
                // Further Tax
                $row.find('input[name$="[further_tax]"]').closest('.col-md-4').show();
                $row.find('.purchase-field[data-pur="credit"]').remove();
                
                // Total Values
                $row.find('input[name$="[total_values]"]').closest('.col-md-4').show();
                $row.find('.purchase-field[data-pur="fed"]').remove();
                
                // SRO/Schedule
                $row.find('select[name$="[sro_schedule_no]"]').closest('.col-md-4').show();
                $row.find('select[name$="[item_sr_no]"]').closest('.col-md-4').show();
                
                // CVT
                // $row.find('input[name$="[cvt]"]').closest('.col-md-4').show();
              });
            }



             // 2) On radio change:
            $('input[name="invoice_type_group"]').on('change', function() {
              if ($(this).val() === 'Purchases') {
                toPurchases();
              } else {
                toSales();
              }
            });



        

    </script>




<!-- Before closing </body> -->

</body>
</html>