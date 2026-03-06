@extends('admin.layouts.app')
@section('title', 'Purchase Transaction Details')

@section('content')

<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold m-0 text-dark">Purchase Transaction Details</h3>
        <p class="text-muted small mb-0">Reference ID: <strong>PUR-{{ $id }}</strong> | Logged by Admin</p>
    </div>
    <div class="col-auto d-flex gap-2">
        <a href="{{ route('admin.vendors.purchase.edit', ['id' => $id]) }}" class="btn btn-soft-primary fw-bold shadow-sm">
            <i class="las la-pen me-1"></i> Edit Record
        </a>
        <a href="{{ route('admin.vendors.purchase_history') }}" class="btn btn-light border shadow-sm fw-bold">
            <i class="las la-arrow-left me-1"></i> Back to History
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="cms-card mb-4">
            <div class="cms-card-header bg-light">
                <h5 class="cms-card-title"><i class="las la-info-circle me-1"></i> Transaction Overview</h5>
                <span class="badge bg-success px-3 py-2">Transaction Verified</span>
            </div>
            <div class="cms-card-body">
                <div class="row g-4">
                    <div class="col-md-6 border-end">
                        <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Vendor / Supplier</label>
                        <h5 class="fw-bold mb-1 text-primary">Suresh Carpenter Works</h5>
                        <p class="text-muted small mb-0"><i class="las la-tag me-1"></i> Carpenter Category</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Purchase Date</label>
                        <h5 class="fw-bold mb-0 text-dark">15 Feb 2026</h5>
                    </div>
                    <div class="col-12 mt-4 bg-light p-3 rounded border border-dashed">
                        <label class="text-muted small fw-bold text-uppercase mb-2 d-block">Itemized Description</label>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark">Structural Steel Beams (12 Inch)</span>
                            <span class="badge bg-soft-dark border text-dark fw-bold">Qty: 15</span>
                        </div>
                        <p class="mb-0 text-muted fs-13">High-grade structural steel purchased for the main pavilion foundation. Verified for tensile strength.</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Unit Price</label>
                        <h6 class="fw-bold mb-0">₹ 4,500.00</h6>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Tax (GST 18%)</label>
                        <h6 class="fw-bold mb-0 text-danger">₹ 12,150.00</h6>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Final Payable</label>
                        <h5 class="fw-bold mb-0 text-success">₹ 79,650.00</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="cms-card">
            <div class="cms-card-header">
                <h5 class="cms-card-title"><i class="las la-sticky-note me-1"></i> Internal Remarks</h5>
            </div>
            <div class="cms-card-body">
                <p class="mb-0 text-muted">The delivery was received on site at 10:30 AM. No damages reported. Invoice verified against delivery challan.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cms-card mb-4 border-primary">
            <div class="cms-card-header bg-primary text-white">
                <h5 class="cms-card-title text-white"><i class="las la-wallet me-1"></i> Payment Settlement</h5>
            </div>
            <div class="cms-card-body">
                <div class="settlement-row d-flex justify-content-between mb-3 align-items-center">
                    <span class="text-muted">Status:</span>
                    <span class="badge bg-success fs-12 px-3">FULL PAID</span>
                </div>
                <div class="settlement-row d-flex justify-content-between mb-3 align-items-center">
                    <span class="text-muted">Payment Mode:</span>
                    <span class="fw-bold text-dark"><i class="las la-university me-1"></i> UPI / Net Banking</span>
                </div>
                <div class="settlement-row d-flex justify-content-between align-items-center">
                    <span class="text-muted">Reference ID:</span>
                    <code class="fw-bold text-primary">TXN-4423-BC</code>
                </div>
            </div>
        </div>

        <div class="cms-card mb-4">
            <div class="cms-card-header">
                <h5 class="cms-card-title"><i class="las la-file-invoice me-1"></i> Digital Evidence</h5>
            </div>
            <div class="cms-card-body">
                <div class="text-center p-4 border rounded bg-light border-dashed">
                    <i class="las la-file-pdf fs-1 text-danger mb-2"></i>
                    <h6 class="fw-bold mb-1">steel_invoice_4423.pdf</h6>
                    <small class="text-muted d-block mb-3">1.2 MB | PDF Document</small>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="#" class="btn btn-sm btn-dark px-3 fw-bold"><i class="las la-download me-1"></i> Download</a>
                        <a href="#" class="btn btn-sm btn-outline-dark px-3 fw-bold"><i class="las la-eye me-1"></i> Preview</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
