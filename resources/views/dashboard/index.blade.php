@extends('admin.layouts.app')

@section('title', 'Welcome | CRM Dashboard')

@section('content')
<div class="row min-vh-75 align-items-center justify-content-center">
    <div class="col-md-8 text-center">
        <div class="card border-0 shadow-lg p-5 rounded-4">
            <div class="stats-icon bg-primary bg-opacity-10 text-primary mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                <span class="fw-bold fs-3">CRM</span>
            </div>
            <h1 class="fw-bold mb-3">Welcome to CRM Dashboard</h1>
            <p class="text-muted fs-5 mb-4">Hello {{ Auth::user()->name }}, your workspace is ready. You can now explore the different department views using the role-switcher in the top right or the sidebar.</p>
            
            <div class="row g-3 justify-content-center">
                <div class="col-sm-4">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary w-100 py-3 rounded-3 fw-bold">
                        Admin Dashboard
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="{{ route('sales.dashboard') }}" class="btn btn-outline-primary w-100 py-3 rounded-3 fw-bold">
                        Sales View
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
