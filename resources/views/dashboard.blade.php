<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>
<div class="row g-4">
    <div class="col-md-3">
        <div class="card card-hover text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Invoices</h5>
                <p class="card-text fs-3">{{ number_format($totalInvoices) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-hover text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Revenue</h5>
                <p class="card-text fs-3">PKR {{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-hover text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Pending Invoices</h5>
                <p class="card-text fs-3">{{ number_format($pendingInvoices) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-hover text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Successful Invoices</h5>
                <p class="card-text fs-3">{{ number_format($successfulInvoices) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection