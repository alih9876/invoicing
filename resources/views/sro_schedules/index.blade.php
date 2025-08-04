@extends('layouts.app')

@section('page-title', 'Sro Schedules')

@section('content')

<div class="container">

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('sro_schedule.sync') }}" class="mb-3">
        @csrf
        <button class="btn btn-primary">Sync from FBR</button>
    </form>

    <div class="table-responsive">
        <table id="sroSchedulesTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>Sro ID</th>
                    <th>Description</th>
                      <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sro_schedules as $item)
                <tr>
                    <td>{{ $item->sro_id }}</td>
                    <td style="white-space: pre-line;">{{ $item->Desc }}</td>
                    <td>{{ $item->updated_at->diffForHumans() }}</td>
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
        $('#sroSchedulesTable').DataTable({
            pageLength: 10
        });
    });
</script>


@endsection