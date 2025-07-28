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

                    <!-- Invoice Header Section -->
                    <div class="form-section">
                        <h3>Invoice Information</h3>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">BPOS ID</label>
                                <input type="text" name="bpos_id" class="form-control" placeholder="BPOS ID">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Invoice Type*</label>
                                <select name="invoice_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="1">Purchase</option>
                                    <option value="2">Sale</option>
                                    <option value="3">Debit Note</option>
                                    <option value="4">Credit Note</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Invoice Date*</label>
                                <input type="date" name="invoice_date" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">NTN/CNIC*</label>
                                <input type="text" name="ntn_cnic" class="form-control" required>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Buyer/Seller Name*</label>
                                <input type="text" name="buyer_seller_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Destination Address*</label>
                                <textarea name="destination_address" class="form-control" required></textarea>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-3">
                                <label class="form-label">Sale Type*</label>
                                <input type="number" name="sale_type" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Total Sales Tax</label>
                                <input type="number" step="0.01" name="total_sales_tax_applicable" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Total Retail Price*</label>
                                <input type="number" step="0.01" name="total_retail_price" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Total ST Withheld</label>
                                <input type="number" step="0.01" name="total_st_withheld_at_source" class="form-control">
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-3">
                                <label class="form-label">Total Extra Tax</label>
                                <input type="number" step="0.01" name="total_extra_tax" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Total FED Payable</label>
                                <input type="number" step="0.01" name="total_fed_payable" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Total Withholding Tax</label>
                                <input type="number" step="0.01" name="total_withheld_income_tax" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Total CVT</label>
                                <input type="number" step="0.01" name="total_cvt" class="form-control">
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Distributor NTN/CNIC</label>
                                <input type="text" name="distributor_ntn_cnic" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Distributor Name</label>
                                <input type="text" name="distributor_name" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Items Section -->
                    <div class="form-section">
                        <h3>Invoice Items</h3>
                        <div id="items-container">
                            <div class="item-row" data-index="0">
                                <div class="row g-3">
                                    <div class="col-md-2">
                                        <label class="form-label">HS Code*</label>
                                        <input type="text" name="items[0][hs_code]" class="form-control" maxlength="8" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Product Code*</label>
                                        <input type="text" name="items[0][product_code]" class="form-control" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Description*</label>
                                        <input type="text" name="items[0][product_description]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Rate*</label>
                                        <input type="number" step="0.01" name="items[0][rate]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">UoM*</label>
                                        <input type="number" name="items[0][uom]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Quantity*</label>
                                        <input type="number" step="0.01" name="items[0][quantity]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Value Excl. ST*</label>
                                        <input type="number" step="0.01" name="items[0][value_sales_excluding_st]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Sales Tax*</label>
                                        <input type="number" step="0.01" name="items[0][sales_tax_applicable]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Retail Price*</label>
                                        <input type="number" step="0.01" name="items[0][retail_price]" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row g-3 mt-2">
                                    <div class="col-md-2">
                                        <label class="form-label">ST Withheld</label>
                                        <input type="number" step="0.01" name="items[0][st_withheld_at_source]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Extra Tax</label>
                                        <input type="number" step="0.01" name="items[0][extra_tax]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Further Tax</label>
                                        <input type="number" step="0.01" name="items[0][further_tax]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">SRO Schedule No</label>
                                        <input type="number" name="items[0][sro_schedule_no]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">FED Payable</label>
                                        <input type="number" step="0.01" name="items[0][fed_payable]" class="form-control">
                                    </div>
                                </div>

                                <div class="row g-3 mt-2">
                                    <div class="col-md-2">
                                        <label class="form-label">Withholding Tax</label>
                                        <input type="number" step="0.01" name="items[0][withholding_income_tax_applicable]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">WH (IT) 1</label>
                                        <input type="number" step="0.01" name="items[0][wh_it_1]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">WH (IT) 2</label>
                                        <input type="number" step="0.01" name="items[0][wh_it_2]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">WH Section 1</label>
                                        <input type="text" name="items[0][wh_it_section_1]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">WH Section 2</label>
                                        <input type="text" name="items[0][wh_it_section_2]" class="form-control">
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">Total Values*</label>
                                        <input type="number" step="0.01" name="items[0][total_values]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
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
            let itemIndex = 1;
            
            $('#add-item').click(function() {
                const newItem = `
                <div class="item-row" data-index="${itemIndex}">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">HS Code*</label>
                            <input type="text" name="items[${itemIndex}][hs_code]" class="form-control" maxlength="8" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Product Code*</label>
                            <input type="text" name="items[${itemIndex}][product_code]" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Description*</label>
                            <input type="text" name="items[${itemIndex}][product_description]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Rate*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][rate]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">UoM*</label>
                            <input type="number" name="items[${itemIndex}][uom]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Quantity*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][quantity]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Value Excl. ST*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][value_sales_excluding_st]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Sales Tax*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][sales_tax_applicable]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Retail Price*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][retail_price]" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-2">
                            <label class="form-label">ST Withheld</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][st_withheld_at_source]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Extra Tax</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][extra_tax]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Further Tax</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][further_tax]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">SRO Schedule No</label>
                            <input type="number" name="items[${itemIndex}][sro_schedule_no]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">FED Payable</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][fed_payable]" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-2">
                            <label class="form-label">Withholding Tax</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][withholding_income_tax_applicable]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">WH (IT) 1</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][wh_it_1]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">WH (IT) 2</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][wh_it_2]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">WH Section 1</label>
                            <input type="text" name="items[${itemIndex}][wh_it_section_1]" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">WH Section 2</label>
                            <input type="text" name="items[${itemIndex}][wh_it_section_2]" class="form-control">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Total Values*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][total_values]" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">CVT*</label>
                            <input type="number" step="0.01" name="items[${itemIndex}][cvt]" class="form-control" required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove Item</button>
                </div>`;
                $('#items-container').append(newItem);
                itemIndex++;
            });

            $(document).on('click', '.remove-row', function() {
                $(this).closest('.item-row').remove();
            });
        });
    </script>
</body>
</html>