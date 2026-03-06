@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link href="{{ asset('assets/admin/css/pages/dashboard.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')

<div class="section-fade">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">{{ isset($persona) ? $persona . "'s " : "" }}Admin Dashboard</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0 text-uppercase" style="font-size: 11px; letter-spacing: 1px;">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">CRM DASHBOARD</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="card dash-card shadow-sm border-0 border-top border-4 border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="dash-icon-box bg-soft-primary text-primary">
                            <!-- Icon Removed -->
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1 counter-value fw-bold">124</h5>
                            <p class="text-muted mb-0 fs-13">New Enquiries</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card dash-card shadow-sm border-0 border-top border-4 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="dash-icon-box bg-soft-info text-info">
                            <!-- Icon Removed -->
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1 counter-value fw-bold">42</h5>
                            <p class="text-muted mb-0 fs-13">Design Revision</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card dash-card shadow-sm border-0 border-top border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="dash-icon-box bg-soft-warning text-warning">
                            <!-- Icon Removed -->
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1 counter-value fw-bold">15</h5>
                            <p class="text-muted mb-0 fs-13">Budget Issues</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card dash-card shadow-sm border-0 border-top border-4 border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="dash-icon-box bg-soft-success text-success">
                            <!-- Icon Removed -->
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1 counter-value fw-bold">18</h5>
                            <p class="text-muted mb-0 fs-13">Work In Process</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sections Removed to simplify dashboard -->

    <!-- Team Portal Quick Access -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark text-uppercase fs-12" style="letter-spacing: 1px;">Team Portal Quick Access</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2 col-6">
                            <a href="{{ url('/sales/dashboard') }}" class="btn btn-outline-primary w-100 py-3 fw-bold shadow-sm">
                                Sales
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="{{ url('/designer/dashboard') }}" class="btn btn-outline-info w-100 py-3 fw-bold shadow-sm">
                                Design
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="{{ url('/accounts/dashboard') }}" class="btn btn-outline-warning w-100 py-3 fw-bold shadow-sm text-dark">
                                Accounts
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="{{ url('/operations/dashboard') }}" class="btn btn-outline-secondary w-100 py-3 fw-bold shadow-sm">
                                Operations
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="{{ url('/vendor/dashboard') }}" class="btn btn-outline-dark w-100 py-3 fw-bold shadow-sm">
                                Vendor
                            </a>
                        </div>
                        <div class="col-md-2 col-6">
                            <a href="{{ url('/admin/users') }}" class="btn btn-dark w-100 py-3 fw-bold shadow-sm text-white">
                                Team List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section removed for simplicity -->

@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/js/pages/dashboard.js') }}"></script>
@endpush
