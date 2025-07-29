<!DOCTYPE html>
<html>
<head>
    <title>FBR Digital Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                                <select name="invoice_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="1">Purchase</option>
                                    <option value="2">Sale</option>
                                    <option value="3">Debit Note</option>
                                    <option value="4">Credit Note</option>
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
                                    <option value="AZAD JAMMU AND KASHMIR">AZAD JAMMU AND KASHMIR</option>
                                    <option value="BALOCHISTAN">BALOCHISTAN</option>
                                    <option value="CAPITAL TERRITORY">CAPITAL TERRITORY</option>
                                    <option value="FATA/PATA">FATA/PATA</option>
                                     <option value="PUNJAB">PUNJAB</option>
                                      <option value="GILGIT BALTISTAN">GILGIT BALTISTAN</option>
                                       <option value="KHYBER PAKHTUNKHWA">KHYBER PAKHTUNKHWA</option>
                                        <option value="SINDH">SINDH</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Destination Of Supply*</label>
                                 <select name="destination_address" class="form-select" required>
                                    <option value="">Select Destination</option>
                                    <option value="AZAD JAMMU AND KASHMIR">AZAD JAMMU AND KASHMIR</option>
                                    <option value="BALOCHISTAN">BALOCHISTAN</option>
                                    <option value="CAPITAL TERRITORY">CAPITAL TERRITORY</option>
                                    <option value="FATA/PATA">FATA/PATA</option>
                                     <option value="PUNJAB">PUNJAB</option>
                                      <option value="GILGIT BALTISTAN">GILGIT BALTISTAN</option>
                                       <option value="KHYBER PAKHTUNKHWA">KHYBER PAKHTUNKHWA</option>
                                        <option value="SINDH">SINDH</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Sale Type*</label>
                                <select id="sale_type" name="sale_type" class="form-select" required>
                                    <option value="">Select Sale Type</option>
                                    <option value="1">{{__('Goods at standard rate (default)')}}</option>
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
                                          <select name="items[0][hs_code]" class="form-select" required>
                                            <option value="">Select HS Code</option>
                                             @foreach($hsCodes as $code => $desc)
                                                <option value="{{ $code }}">{{ $code }}--{{ $desc }}</option>
                                            @endforeach
                                            </select>
                                    
                                    </div>
                                </div>
                                <br>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Product Code*</label>
                                        <input readonly type="text" name="items[0][product_code]" value="" class="form-control">
                                    </div>
                                </div>
                                <br>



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
                                        <input type="number" step="0.01" name="items[0][rate]" class="form-control" required readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">UoM*</label>
                                        <select name="items[0][uom]" class="form-control">
                                            <option value=""> Select UOM </option>
                                            <option value="U1000003">MT</option>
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
                                            <option value="U1000088">Others</option>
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
                                            <option value="S1000012">FED 1st Schedule</option>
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
                                            <option value="S1000452">ICTO Table I</option>
                                        </select>
                                       
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">CVT*</label>
                                        <input type="number" step="0.01" name="items[0][cvt]" class="form-control" required>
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

    <script>
        $(document).ready(function() {
             // keep track of how many items we’ve got
            let itemIndex = $('#items-container .item-row').length;

               // cache the first row’s HTML as our template
            const $templateRow = $('#items-container .item-row').first().clone();

             // 1) whenever sale_type changes, (de)activate all rate fields
            $('#sale_type').on('change', function() {
                const isStandard = $(this).val() === '1';
                // target any input whose name ends with [rate]
                $('input[name$="[rate]"]').each(function() {
                    if (isStandard) {
                        $(this).val('18.00').prop('readonly', true);
                    } else {
                        $(this).prop('readonly', true).val('');
                    }
                });
            });



            // whenever any hs_code select changes (works for dynamic rows too)
            $(document).on('change', 'select[name$="[hs_code]"]', function() {
                // get the full “CODE--DESC” text
                const fullText = $(this).find('option:selected').text().trim();
                // find the row container
                const $row = $(this).closest('.item-row');
                // set its product_code input to that text
                $row.find('input[name$="[product_code]"]')
                    .val(fullText)
                    .prop('readonly', true);   // keep it read-only
            });


           
          

            // helper to reset all form fields inside a row
            function resetFields($row) {
                $row.find('input').val('');
                $row.find('select').prop('selectedIndex', 0);
                $row.find('input[name$="[product_code]"]').val('');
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


             // 6) if sale_type === "1", force the rate field to 18.00 + readonly
            if ($('#sale_type').val() === '1') {
                $newRow
                  .find('input[name$="[rate]"]')
                  .val('18.00')
                  .prop('readonly', true);
            } else {
                // ensure it's editable otherwise
                $newRow
                  .find('input[name$="[rate]"]')
                  .prop('readonly', false);
            }

            itemIndex++;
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


                 // 6) if sale_type === "1", force the rate field to 18.00 + readonly
                if ($('#sale_type').val() === '1') {
                    $newRow
                      .find('input[name$="[rate]"]')
                      .val('18.00')
                      .prop('readonly', true);
                } else {
                    // ensure it's editable otherwise
                    $newRow
                      .find('input[name$="[rate]"]')
                      .prop('readonly', false);
                }

                itemIndex++;
                updateTotalRetail();
            });


             // finally, kick it off once on page load in case you have existing rows
            updateTotalRetail();

            // $(document).on('click', '.remove-row', function() {
            //     $(this).closest('.item-row').remove();
            // });
            });
    </script>
</body>
</html>