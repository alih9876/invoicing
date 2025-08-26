@extends('layouts.app')

@section('page-title', 'Settings')

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('settings.update') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Sellar NTN / CNIC (Sale Case)</label>
        <input type="text" name="sellar_ntn" class="form-control" value="{{ $settings['sellar_ntn'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Sellar Business Name (Sale Case)</label>
        <input type="text" name="sellar_name" class="form-control" value="{{ $settings['sellar_name'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Sellar Address (Sale Case)</label>
        <textarea name="sellar_address" class="form-control">{{ $settings['sellar_address'] ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Sellar Province (Sale Case)</label>
        <select name="sellar_province" class="form-control">
            <option value="">Select Province</option>
            @foreach($provinces as $province)
                <option value="{{ $province->Desc }}" {{ ($settings['sellar_province'] ?? '') === $province->Desc ? 'selected' : '' }}>
                    {{ $province->Desc }}
                </option>
            @endforeach
        </select>
    </div>




    <div class="mb-3">
        <label class="form-label">Buyer NTN / CNIC (Purchase Case)</label>
        <input type="text" name="buyer_ntn" class="form-control" value="{{ $settings['buyer_ntn'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Buyer Business Name (Purchase Case)</label>
        <input type="text" name="buyer_name" class="form-control" value="{{ $settings['buyer_name'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Buyer Address (Purchase Case)</label>
        <textarea name="buyer_address" class="form-control">{{ $settings['buyer_address'] ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Buyer Province (Purchase Case)</label>
        <select name="buyer_province" class="form-control">
            <option value="">Select Province</option>
            @foreach($provinces as $province)
                <option value="{{ $province->Desc }}" {{ ($settings['buyer_province'] ?? '') === $province->Desc ? 'selected' : '' }}>
                    {{ $province->Desc }}
                </option>
            @endforeach
        </select>
    </div>


    <button type="submit" class="btn btn-primary">Save Settings</button>
</form>
@endsection