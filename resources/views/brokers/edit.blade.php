@extends('layouts.app')

@section('title', 'Edit Broker')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Edit Broker</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('brokers.update', $broker->id) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Registration Type <span class="text-danger">*</span></label>
                        <select name="registration_type" class="form-select @error('registration_type') is-invalid @enderror" required>
                            <option value="firm" {{ $broker->registration_type === 'firm' ? 'selected' : '' }}>Firm</option>
                            <option value="individual" {{ $broker->registration_type === 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                        @error('registration_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $broker->company_name) }}" required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address', $broker->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" value="{{ old('contact_number', $broker->contact_number) }}" required>
                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $broker->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Account Details</label>
                    <textarea name="account_details" class="form-control" rows="3">{{ old('account_details', $broker->account_details) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst" class="form-control" value="{{ old('gst', $broker->gst) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">RERA Registration Number</label>
                        <input type="text" name="rera_reg_no" class="form-control" value="{{ old('rera_reg_no', $broker->rera_reg_no) }}">
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('brokers.show', $broker->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Broker</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

