@extends('pages.layouts.app')
@section('title', 'My Bill Submissions & Payments')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<style>
    .vendor-theme { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white;}
    .border-vendor { border-color: #4f46e5 !important; }
    .text-vendor { color: #4f46e5 !important; }
    .bg-soft-vendor { background-color: rgba(79, 70, 229, 0.1) !important; color: #4f46e5 !important;}
</style>
@endpush

@section('content')
<div class="row mb-4 bg-light p-3 rounded mx-1 shadow-sm border-start border-4 border-vendor">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-vendor"><i class="las la-file-invoice-dollar"></i> My Invoices & Payments (Ravi Woodworks)</h4>
            <p class="text-muted mb-0 fs-13">Submit your bills for completed jobs, and track when CRM Accounts clears your payment via NEFT.</p>
        </div>
        <div>
            <button class="btn vendor-theme fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#submitBillModal">
                <i class="las la-plus-circle fs-5 align-middle"></i> Upload New Bill for Clearance
            </button>
        </div>
    </div>
</div>

<div class="row pt-1">
    
    <!-- Overall Financials Summary -->
    <div class="col-lg-3 mb-4">
        <div class="card shadow-sm border-0 h-100 border-top border-4 border-vendor bg-white">
            <div class="card-header bg-white border-bottom pt-3 pb-2 text-center">
                <h6 class="fw-bold text-dark mb-0"><i class="las la-chart-pie text-vendor"></i> My Account Status</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4 border-bottom pb-4">
                    <span class="d-block text-muted text-uppercase fs-12 fw-bold mb-2">Total CRM Unpaid To Me</span>
                    <h2 class="text-danger fw-bold mb-0">₹ 45,000</h2>
                    <span class="fs-11 text-muted">1 Bill Pending Clearance</span>
                </div>
                
                <div class="text-center">
                    <span class="d-block text-muted text-uppercase fs-12 fw-bold mb-2">Total Paid (This FY)</span>
                    <h3 class="text-success fw-bold mb-0">₹ 8,30,000</h3>
                    <a href="#" class="fs-12 text-primary fw-bold mt-2 d-inline-block">Download Ledger 2026</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bill Tracking Table -->
    <div class="col-lg-9 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white pb-3 pt-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-list"></i> Submissions History & Real-Time Status</h5>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover w-100 fs-13">
                        <thead class="bg-light text-uppercase text-muted fw-bold fs-11">
                            <tr>
                                <th class="ps-4">Submitted Date</th>
                                <th>My Bill No.</th>
                                <th>Linked CRM Project</th>
                                <th>Amt (with GST)</th>
                                <th>Live Clearing Status</th>
                                <th class="text-end pe-4">Payment UTR</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Pending Status -->
                            <tr class="border-bottom border-start border-4 border-warning bg-soft-light">
                                <td class="ps-4">
                                    <div class="text-dark fw-bold">Today, 10:00 AM</div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold fs-14 text-dark">#RW-501</h6>
                                    <div class="fs-12 text-muted mt-1"><i class="las la-file-pdf text-danger"></i> PDF Uploaded</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Retail India Expo</div>
                                </td>
                                <td>
                                    <div class="fs-14 fw-bold text-danger">₹ 45,000</div>
                                </td>
                                <td>
                                    <span class="badge bg-soft-warning text-dark border border-warning fw-bold px-2 py-1"><i class="las la-spinner"></i> Waiting for CRM Accounts</span>
                                </td>
                                <td class="text-end pe-4 text-muted fw-bold">
                                    Pending...
                                </td>
                            </tr>

                            <!-- Cleared Status -->
                            <tr class="border-bottom border-start border-4 border-success">
                                <td class="ps-4">
                                    <div class="text-dark fw-bold">12 Feb 2026</div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold fs-14 text-dark">#RW-488</h6>
                                    <div class="fs-12 text-muted mt-1"><i class="las la-file-pdf text-danger"></i> PDF Uploaded</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Tech Summit Mumbai</div>
                                </td>
                                <td>
                                    <div class="fs-14 fw-bold text-dark">₹ 1,15,000</div>
                                </td>
                                <td>
                                    <span class="badge bg-soft-success text-success border border-success fw-bold px-2 py-1"><i class="las la-check-double"></i> Cleared / Paid</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="fw-bold text-success border border-success px-2 py-1 rounded bg-light fs-11 text-uppercase text-end d-inline-block">UTR: HDFC12908X...</div>
                                </td>
                            </tr>
                            
                            <!-- Cleared Status -->
                            <tr class="border-bottom border-start border-4 border-success">
                                <td class="ps-4">
                                    <div class="text-dark fw-bold">01 Feb 2026</div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold fs-14 text-dark">#RW-472</h6>
                                    <div class="fs-12 text-muted mt-1"><i class="las la-file-pdf text-danger"></i> PDF Uploaded</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Auto Expo 2026</div>
                                </td>
                                <td>
                                    <div class="fs-14 fw-bold text-dark">₹ 35,000</div>
                                </td>
                                <td>
                                    <span class="badge bg-soft-success text-success border border-success fw-bold px-2 py-1"><i class="las la-check-double"></i> Cleared / Paid</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="fw-bold text-success border border-success px-2 py-1 rounded bg-light fs-11 text-uppercase text-end d-inline-block">UTR: N4829J...</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- ================= MODALS & FORMS AREA ================= -->

<!-- Submit Bill Modal -->
<div class="modal fade" id="submitBillModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-3 vendor-theme">
                <h5 class="modal-title fw-bold text-white"><i class="las la-upload fs-3 align-middle"></i> Upload Commercial Bill / Tax Invoice</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-white pt-4">
                <form id="vBillForm" onsubmit="event.preventDefault(); triggerToast('Bill Uploaded. Sent to CRM Operations for Verification & Accounts for Payout.'); $('#submitBillModal').modal('hide');">
                    <div class="row g-3">
                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Select CRM Project Handled <span class="text-danger">*</span></label>
                            <select class="form-select border-dark bg-light fw-bold" required>
                                <option value="">-- Choose Job Card --</option>
                                <option>Retail India Expo (Reliance Podiums)</option>
                                <option>Tech Expo 2026 (Samsung Platform)</option>
                            </select>
                            <div class="form-text fs-12 text-muted">CRM pays bills only against specific projects allocated to you.</div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Your Bill / Invoice Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control fw-bold border-dark text-uppercase" placeholder="E.g. RW-502" required>
                        </div>
                        
                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Date on Your Invoice <span class="text-danger">*</span></label>
                            <input type="date" class="form-control border-dark" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold text-danger">Total Final Amount (incl GST) <span class="text-danger">*</span></label>
                            <div class="input-group border-danger">
                                <span class="input-group-text bg-white fw-bold text-danger border-danger border-end-0">₹</span>
                                <input type="number" class="form-control text-danger fw-bold fs-5 border-danger border-start-0 ps-1" required>
                            </div>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label class="form-label fw-bold"><i class="las la-file-pdf text-danger"></i> Upload Clear Image / PDF of Bill <span class="text-danger">*</span></label>
                            <input type="file" class="form-control py-3 border-dark bg-light" accept=".pdf,image/*" required>
                            <div class="form-text fs-12 text-danger mt-1 fw-bold"><i class="las la-exclamation-triangle mt-1"></i> Blurry images will be rejected by Accounts resulting in delayed payouts.</div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-top p-3 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-dark px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="vBillForm" class="btn fw-bold text-white shadow px-5 vendor-theme"><i class="las la-paper-plane"></i> Submit Bill to CRM Server</button>
            </div>
        </div>
    </div>
</div>

<!-- Global Simple Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex w-100 p-2">
            <div class="toast-body fw-bold flex-grow-1" id="toast-msg">
                Action Completed!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function triggerToast(msg) {
        $('#toast-msg').text(msg);
        var t = new bootstrap.Toast(document.getElementById('liveToast'));
        t.show();
    }
</script>
@endpush
