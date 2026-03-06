@extends('pages.layouts.app')
@section('title', 'Vendor Partner Dashboard')

@push('styles')
<style>
    .vendor-stat { padding: 25px; border-radius: 12px; transition: transform 0.2s; position: relative; overflow: hidden; background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white;}
    .vendor-stat-2 { background: linear-gradient(135deg, #10b981, #059669); }
    .vendor-stat-3 { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-icon { position: absolute; right: -20px; bottom: -20px; font-size: 110px; opacity: 0.1; transform: rotate(-15deg); }
</style>
@endpush

@section('content')
<div class="row mb-4 bg-white p-3 rounded mx-1 shadow-sm border-start border-4" style="border-color:#7c3aed !important">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1" style="color:#4f46e5"><i class="las la-store-alt"></i> Vendor Partner Portal ({{ $persona ?? 'Ravi Woodworks' }})</h4>
            <p class="text-muted mb-0 fs-13">Welcome back. View active assignments, submit bills, and track payment status.</p>
        </div>
        <div>
            <a href="{{ route('vendor.invoices') }}" class="btn fw-bold shadow-sm text-white px-4" style="background:#4f46e5">
                <i class="las la-file-invoice-dollar fs-5 align-middle"></i> Submit New Bill
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card vendor-stat shadow border-0 h-100">
            <i class="las la-hammer bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75">Active Site Assignments</h6>
            <div class="fs-1 fw-bold mb-1">2</div>
            <div class="fs-13 fw-bold bg-white text-dark rounded px-2 py-1 mt-2 d-inline-block">Mumbai & Delhi</div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card vendor-stat vendor-stat-3 shadow border-0 h-100">
            <i class="las la-hourglass-half bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75">CRM Outstanding (Unpaid)</h6>
            <div class="fs-1 fw-bold mb-1">₹ 45,000</div>
            <div class="fs-13 fw-bold opacity-75"><i class="las la-exclamation-circle"></i> Pending Accounts Clearance</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card vendor-stat vendor-stat-2 shadow border-0 h-100">
            <i class="las la-wallet bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75">Payments Received (MTD)</h6>
            <div class="fs-1 fw-bold mb-1">₹ 1,15,000</div>
            <div class="fs-13 fw-bold opacity-75 text-white">Last credit: 12 Feb 2026</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Quick Actions / Navigation -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white pb-3 pt-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Quick Navigation</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush fs-14">
                    <a href="{{ route('vendor.works') }}" class="list-group-item list-group-item-action p-3 d-flex align-items-center border-bottom">
                        <div class="bg-soft-primary text-primary p-2 rounded me-3 fs-3"><i class="las la-tools"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0 text-dark">Active Job Cards</h6>
                            <p class="fs-12 text-muted mb-0">Upload site photos & view target deadlines.</p>
                        </div>
                        <i class="las la-angle-right fs-4 text-muted"></i>
                    </a>
                    
                    <a href="{{ route('vendor.invoices') }}" class="list-group-item list-group-item-action p-3 d-flex align-items-center border-bottom">
                        <div class="bg-soft-success text-success p-2 rounded me-3 fs-3"><i class="las la-file-invoice-dollar"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0 text-dark">My Bills & Transactions</h6>
                            <p class="fs-12 text-muted mb-0">Check if CRM Accounts has cleared your payment.</p>
                        </div>
                        <i class="las la-angle-right fs-4 text-muted"></i>
                    </a>

                    <a href="#" class="list-group-item list-group-item-action p-3 d-flex align-items-center border-bottom bg-light">
                        <div class="bg-soft-dark text-dark p-2 rounded me-3 fs-3"><i class="las la-file-pdf"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0 text-dark">Download POs</h6>
                            <p class="fs-12 text-muted mb-0">View official CRM Purchase Orders.</p>
                        </div>
                        <i class="las la-angle-right fs-4 text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Assignments Alert -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100 border-top border-4" style="border-color:#4f46e5 !important">
            <div class="card-header bg-white pb-3 pt-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-bullhorn text-primary"></i> Urgent Tasks Assigned by CRM Ops</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 w-100 fs-13">
                        <thead class="bg-light">
                            <tr class="text-uppercase text-muted fw-bold fs-11">
                                <th class="ps-3">Target Project</th>
                                <th>Assigned Work Summary</th>
                                <th>Strict Deadline</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-3 fw-bold text-dark">
                                    <h6 class="mb-0 fw-bold fs-14">Retail India Expo</h6>
                                    <span class="fs-11 text-muted fw-normal">Reliance Retail</span>
                                </td>
                                <td>
                                    <div class="text-danger fw-bold"><i class="las la-exclamation-triangle"></i> Fabrication of 4x Podiums</div>
                                    <div class="fs-12 text-muted">Need gloss PU polish on 18mm ply.</div>
                                </td>
                                <td>
                                    <span class="badge bg-danger shadow-sm fs-12 border border-danger fw-bold text-white px-3 py-2">TOMORROW<br>10:00 AM</span>
                                </td>
                            </tr>
                            <tr class="bg-soft-light">
                                <td class="ps-3 fw-bold text-dark">
                                    <h6 class="mb-0 fw-bold fs-14">Tech Expo 2026</h6>
                                    <span class="fs-11 text-muted fw-normal">Samsung Automation</span>
                                </td>
                                <td>
                                    <div class="text-dark fw-bold">Platform Base & Carpet Supply</div>
                                    <div class="fs-12 text-muted">40ft x 20ft area. Blue generic carpet.</div>
                                </td>
                                <td>
                                    <span class="badge bg-light shadow-sm fs-12 border border-dark text-dark fw-bold px-3 py-2">In 4 Days</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-white border-top text-end">
                    <button class="btn btn-sm btn-dark fw-bold shadow-sm px-4">Acknowledge Read</button>
                    <a href="{{ route('vendor.works') }}" class="btn btn-sm text-white fw-bold shadow-sm px-4 ms-2" style="background:#4f46e5">Go to Job Cards</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
