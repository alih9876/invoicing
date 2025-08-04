@extends('layouts.app')

@section('page-title', 'Provinces')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    {{-- <h1>Provinces</h1> --}}
    <form method="POST" action="{{ route('provinces.sync') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Sync Provinces</button>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Code</th>
            <th>Description</th>
            <th>Updated At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($provinces as $prov)
        <tr>
            <td>{{ $prov->Code }}</td>
            <td>{{ $prov->Desc }}</td>
            <td>{{ $prov->updated_at->diffForHumans() }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection