@extends('pages.layouts.app')
@section('title', 'Sales Performance Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Sales Dashboard</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0 fs-11 text-uppercase fw-bold" style="letter-spacing: 1px;">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">CRM</a></li>
                    <li class="breadcrumb-item active">Sales</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card bg-primary border-0 shadow-primary rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8 text-white">
                        <h3 class="fw-bold mb-1">Welcome Back, {{ $persona ?? 'Sales Executive' }}! 👋</h3>
                        <p class="mb-0 opacity-75 fs-15">You have <span class="fw-bold">4 high-priority leads</span> waiting for your response. Let's close some deals today!</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('sales.leads.index') }}" class="btn btn-light px-4 fw-bold text-primary shadow-sm rounded-pill">
                            <i class="las la-envelope-open-text me-1"></i> View My Leads
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-soft-primary rounded-circle p-2 text-primary">
                        <i class="las la-funnel-dollar fs-24"></i>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-soft-success text-success">+12%</span>
                    </div>
                </div>
                <h4 class="fw-bold mb-1">₹ 24.5L</h4>
                <p class="text-muted mb-0 fs-13 fw-medium">Pipeline Value</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-soft-info rounded-circle p-2 text-info">
                        <i class="las la-users fs-24"></i>
                    </div>
                    <div class="ms-auto text-muted small">Total: 45</div>
                </div>
                <h4 class="fw-bold mb-1">12</h4>
                <p class="text-muted mb-0 fs-13 fw-medium">Active Leads</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-soft-warning rounded-circle p-2 text-warning">
                        <i class="las la-handshake fs-24"></i>
                    </div>
                    <div class="ms-auto badge bg-warning text-white">Low %</div>
                </div>
                <h4 class="fw-bold mb-1">₹ 8.2L</h4>
                <p class="text-muted mb-0 fs-13 fw-medium">Closed Deals (MTD)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-soft-danger rounded-circle p-2 text-danger">
                        <i class="las la-clock fs-24"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1">04</h4>
                <p class="text-muted mb-0 fs-13 fw-medium">Overdue Follow-ups</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="las la-list-alt me-1 text-primary"></i> Recent Priority Leads</h5>
                    <a href="{{ route('sales.leads.index') }}" class="btn btn-sm btn-link text-primary text-decoration-none p-0 fw-bold">View Pipeline <i class="las la-arrow-right"></i></a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 border-0 text-muted small text-uppercase fw-bold">Project Name</th>
                                <th class="border-0 text-muted small text-uppercase fw-bold">Est. Value</th>
                                <th class="border-0 text-muted small text-uppercase fw-bold">Status</th>
                                <th class="border-0 text-muted small text-uppercase fw-bold text-end pe-4">Next Step</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $leads = [
                                    ['name' => 'Tech Park Office Interior', 'client' => 'Samsung India', 'value' => '₹ 8.5L', 'status' => 'Proposal Sent', 'status_bg' => 'bg-soft-info text-info', 'step' => 'Follow up tomorrow'],
                                    ['name' => 'FMCG Summit Stall', 'client' => 'Nestle Ltd', 'value' => '₹ 4.2L', 'status' => 'Briefing', 'status_bg' => 'bg-soft-primary text-primary', 'step' => 'Create Rough Sketch'],
                                    ['name' => 'Retail Chain Branding', 'client' => 'Reliance Retail', 'value' => '₹ 12.0L', 'status' => 'Negotiation', 'status_bg' => 'bg-soft-warning text-warning', 'step' => 'Meet Manager'],
                                    ['name' => 'Auto Expo Pavilion', 'client' => 'Tesla Motors', 'value' => '₹ 15.5L', 'status' => 'Pending Approval', 'status_bg' => 'bg-soft-danger text-danger', 'step' => 'Send Revised CAD'],
                                ];
                            @endphp
                            @foreach($leads as $lead)
                            <tr>
                                <td class="ps-4 py-3">
                                    <h6 class="mb-0 fw-bold text-dark">{{ $lead['name'] }}</h6>
                                    <small class="text-muted">{{ $lead['client'] }}</small>
                                </td>
                                <td class="fw-bold">{{ $lead['value'] }}</td>
                                <td><span class="badge {{ $lead['status_bg'] }} rounded-pill px-3">{{ $lead['status'] }}</span></td>
                                <td class="text-end pe-4">
                                    <p class="mb-0 small fw-medium text-dark">{{ $lead['step'] }}</p>
                                    <i class="las la-calendar-check text-muted fs-12"></i>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
