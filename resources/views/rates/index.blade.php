@extends('layouts.app')

@section('page-title', 'Rates')

@section('content')

<div class="container">

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($checkSaleTypes)
        <form method="POST" action="{{ route('rates.sync') }}" class="mb-3">
            @csrf
            <button class="btn btn-primary">Sync from FBR</button>
        </form>
    @endif
   

    <div class="table-responsive">
        <table id="ratesTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>Rate ID</th>
                    <th>Sale Type</th>
                    <th>Rate Description</th>
                    <th>Rate Value</th>
                      <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rates as $item)
                <tr>
                    <td>{{ $item->rate_id }}</td>
                    <td>{{ $item->saleType?->Desc }}</td>
                    <td style="white-space: pre-line;">{{ $item->rate_desc }}</td>
                    <td>{{ $item->rate_value }}</td>
                    <td>{{ $item->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- <div class="d-flex justify-content-center mt-4">
        {{ $hs_codes->links() }}
    </div> --}}
</div>


 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#ratesTable').DataTable({
            pageLength: 10
        });
    });
</script>


@endsection