@extends('layouts.app')

@section('page-title', 'Uoms')

@section('content')

<div class="container">

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($checkHsCodes)
        <h5>Sync Command: (php:artisan fbr:sync-uoms)</h5>
        {{-- <form method="POST" action="{{ route('uom.sync') }}" class="mb-3">
            @csrf
            <button class="btn btn-primary">Sync from FBR</button>
        </form> --}}
    @endif
   

    <div class="table-responsive">
        <table id="uomsTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>Uom ID</th>
                    <th>Hs Code</th>
                    <th>Uom Description</th>
                      <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($uoms as $item)
                <tr>
                    <td>{{ $item->uom_id }}</td>
                    <td>{{ $item->hsCode?->hs_code.' '.$item->hsCode?->description }}</td>
                    <td style="white-space: pre-line;">{{ $item->uom_desc }}</td>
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
        $('#uomsTable').DataTable({
            pageLength: 10
        });
    });
</script>


@endsection