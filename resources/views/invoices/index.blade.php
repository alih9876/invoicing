@extends('layouts.app')

@section('content')
<div class="container">
    <h1>FBR Invoices</h1>
    <a href="{{ route('invoices.create') }}" class="btn btn-success mb-3">Create FBR Invoice</a>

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

    @if(session('status'))
    <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    <table class="table table-bordered">
      <thead>
        <tr>
        <th>Sr No.</th>
        <th>Invoice Type</th>
        <th>Invoice Date</th>
        <th>Destination Address</th>
        <th>Sale Type</th>
        <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($invoices as $key=> $inv)
          <tr>
            <td>{{$key + 1}}</td>
            @php
                if($inv->invoice_type == 1){
                    $invoiceType = 'Purchase';
                }
                else if($inv->invoice_type == 2){
                    $invoiceType = 'Sale';
                }
                else if($inv->invoice_type == 3){
                    $invoiceType = 'Debit Note';
                }
                else if($inv->invoice_type == 4){
                    $invoiceType = 'Credit Note';
                }
            @endphp
            <td>{{ 
                $invoiceType;
             }}</td>
            <td>{{ $inv->invoice_date }}</td>
            <td>{{ $inv->destination_address }}</td>
            <td>{{ $inv->sale_type }}</td>

         

            <td> 
                @if($inv->status == 1)
                    <span class="badge bg-success">Success</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    {{ $invoices->links() }}
</div>
@endsection