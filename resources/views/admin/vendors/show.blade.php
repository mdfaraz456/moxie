@extends('admin.layouts.app')
@section('title', 'Vendor Profile Details')

@section('content')

<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold m-0 text-dark">Vendor Profile Details</h3>
        <p class="text-muted small mb-0">Member ID: <strong>VEND-{{ $id }}</strong> | Status: <span class="badge bg-success px-2">Active</span></p>
    </div>
    <div class="col-auto d-flex gap-2">
        <a href="{{ route('admin.vendors.edit', ['id' => $id]) }}" class="btn btn-soft-primary fw-bold shadow-sm" data-bs-toggle="tooltip" title="Modify profile information">
            <i class="las la-pen me-1"></i> Edit Profile
        </a>
        <a href="{{ route('admin.vendors.index') }}" class="btn btn-light border shadow-sm fw-bold" data-bs-toggle="tooltip" title="Return to directory">
            <i class="las la-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<div class="row text-start">
    <div class="col-lg-4">
        <div class="cms-card mb-4 text-center p-4">
            <div class="avatar-container mb-3">
                <div class="bg-soft-primary rounded-circle mx-auto d-flex align-items-center justify-content-center border border-primary-subtle" style="width: 100px; height: 100px;">
                    <i class="las la-store text-primary fs-1"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-1">Suresh Carpenter Works</h4>
            <span class="badge bg-soft-primary text-primary px-3 mb-3">Carpenter / Interior</span>
            <hr>
            <div class="text-start">
                <div class="mb-3 d-flex align-items-center gap-2">
                    <div class="icon-box-sm bg-soft-info text-info"><i class="las la-user-tie"></i></div>
                    <div>
                        <small class="text-muted d-block fs-10 fw-bold text-uppercase">Primary Contact</small>
                        <span class="fw-bold">Suresh Kumar</span>
                    </div>
                </div>
                <div class="mb-3 d-flex align-items-center gap-2">
                    <div class="icon-box-sm bg-soft-success text-success"><i class="las la-phone"></i></div>
                    <div>
                        <small class="text-muted d-block fs-10 fw-bold text-uppercase">Mobile Number</small>
                        <span class="fw-bold">+91 98765 43210</span>
                    </div>
                </div>
                <div class="mb-0 d-flex align-items-center gap-2">
                    <div class="icon-box-sm bg-soft-secondary text-secondary"><i class="las la-envelope"></i></div>
                    <div>
                        <small class="text-muted d-block fs-10 fw-bold text-uppercase">Email Address</small>
                        <span class="fw-bold">suresh.works@example.com</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="cms-card border-danger shadow-sm">
            <div class="cms-card-header bg-danger text-white">
                <h5 class="cms-card-title text-white fs-14 fw-bold"><i class="las la-file-invoice-dollar me-1"></i> Financial Summary</h5>
            </div>
            <div class="cms-card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Lifetime Acquisitions:</span>
                    <span class="fw-bold text-dark">₹ 4.35L</span>
                </div>
                <div class="d-flex justify-content-between mb-0">
                    <span class="text-muted small">Pending Payouts:</span>
                    <span class="fw-bold text-danger">₹ 12,450.00</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="cms-card mb-4">
            <div class="cms-card-header bg-light">
                <h5 class="cms-card-title"><i class="las la-map-marker me-1"></i> Location & Identity</h5>
            </div>
            <div class="cms-card-body">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Office / Workshop Address</label>
                        <p class="fw-medium text-dark mb-0">Plot 45, Industrial Area Phase 2, Near Main Gate, Delhi, 110020</p>
                    </div>
                    <div class="col-md-5 ps-md-4 mt-3 mt-md-0">
                        <div class="mb-3">
                            <label class="text-muted small fw-bold text-uppercase mb-1 d-block">GSTIN Number</label>
                            <code class="fw-bold fs-14 text-dark">07AAAAA0000A1Z5</code>
                        </div>
                        <div>
                            <label class="text-muted small fw-bold text-uppercase mb-1 d-block">PAN Number</label>
                            <code class="fw-bold fs-14 text-dark">AAAAA0000A</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cms-card">
            <div class="cms-card-header d-flex justify-content-between align-items-center">
                <h5 class="cms-card-title"><i class="las la-history me-1 text-primary"></i> Recent Transactions</h5>
                <a href="{{ route('admin.vendors.purchase_history') }}" class="btn btn-sm btn-link text-primary fw-bold text-decoration-none p-0">View Ledger <i class="las la-arrow-right"></i></a>
            </div>
            <div class="cms-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="fs-10 text-uppercase fw-bold text-muted border-0 ps-3">Date</th>
                                <th class="fs-10 text-uppercase fw-bold text-muted border-0">Item / Detail</th>
                                <th class="fs-10 text-uppercase fw-bold text-muted border-0">Amount</th>
                                <th class="fs-10 text-uppercase fw-bold text-muted border-0 text-end pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-3 fw-bold small">15 Feb 2026</td>
                                <td class="small">12mm Plywood Sheets (50 Qty)</td>
                                <td class="fw-bold text-dark small">₹ 38,350</td>
                                <td class="text-end pe-3"><span class="badge bg-soft-success text-success px-2 py-1">Paid</span></td>
                            </tr>
                            <tr>
                                <td class="ps-3 fw-bold small">05 Feb 2026</td>
                                <td class="small">Adhesive & Nails (Consumables)</td>
                                <td class="fw-bold text-dark small">₹ 5,400</td>
                                <td class="text-end pe-3"><span class="badge bg-soft-warning text-warning px-2 py-1 border border-warning">Advance</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-box-sm {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
</style>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush
