@extends('pages.layouts.app')
@section('title', 'Accounts Dashboard — Finance Control Center')

@push('styles')
<style>
    .widget-box {
        padding: 22px 24px;
        border-radius: 12px;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }
    .widget-box:hover { transform: translateY(-3px); box-shadow: 0 10px 22px rgba(0,0,0,0.13); }
    .widget-bg-icon {
        position: absolute; right: -18px; bottom: -18px;
        font-size: 100px; opacity: 0.1; transform: rotate(-15deg);
    }
    .stat-val { font-size: 28px; font-weight: 800; }

    /* Lead info card inside expand */
    .brief-card {
        background: var(--bs-tertiary-bg, #f8f9fa);
        border-radius: 8px;
        border-left: 4px solid #10b981;
        padding: 14px 16px;
        font-size: 13px;
    }
    .brief-card.budget-issue { border-left-color: #ef4444; }

    /* Status pill */
    .status-pill {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 700; letter-spacing: 0.4px;
        text-transform: uppercase;
        padding: 4px 12px; border-radius: 20px; border: 1.5px solid;
    }

    /* Expand row */
    .lead-expand { display: none; }
    .lead-expand.open { display: table-row; }

    /* Upload zone */
    .upload-zone {
        border: 2px dashed var(--bs-border-color, #dee2e6);
        border-radius: 10px;
        padding: 28px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
    }
    .upload-zone:hover {
        border-color: #10b981;
        background: rgba(16,185,129,0.04);
    }
    .upload-zone.has-file {
        border-color: #10b981;
        background: rgba(16,185,129,0.06);
    }
    .download-btn {
        display: inline-flex; gap: 6px; align-items: center;
        font-size: 13px; font-weight: 700;
        padding: 7px 18px; border-radius: 8px;
        text-decoration: none;
        background: rgba(16,185,129,0.12);
        color: #10b981;
        border: 1.5px solid rgba(16,185,129,0.3);
        transition: all 0.2s;
    }
    .download-btn:hover {
        background: #10b981; color: #fff;
        box-shadow: 0 4px 12px rgba(16,185,129,0.3);
    }
</style>
@endpush

@section('content')

@php
/* ===== ACCOUNTS DATA ===== */
$quotation_pending = [
    [
        'id'         => 2042,
        'client'     => 'Nestle Ltd',
        'expo'       => 'FMCG Summit 2026',
        'expo_date'  => '15 Mar 2026',
        'stall_size' => '9×6 metres (54 sqm)',
        'budget'     => '₹ 8.2L',
        'sales'      => 'Ms. Shalini',
        'requested'  => 'Yesterday, 11:30 AM',
        'urgency'    => 'warning',
        'brief'      => 'Client wants an L-shaped stall with branding panels on 2 sides. Requires LED screen at reception, carpet flooring, and 2 meeting pods inside.',
    ],
    [
        'id'         => 2045,
        'client'     => 'Reliance Retail',
        'expo'       => 'Retail Summit Mumbai',
        'expo_date'  => '20 Mar 2026',
        'stall_size' => '12×8 metres (96 sqm)',
        'budget'     => '₹ 14.5L',
        'sales'      => 'Ms. Priya',
        'requested'  => 'Today, 9:00 AM',
        'urgency'    => 'danger',
        'brief'      => 'Urgent — Stall with premium backlit façade, high-gloss white panels, product display counters, and demo area with 65" screen. Brand colour: Reliance Blue + White.',
    ],
];

$quotation_prepared = [
    [
        'id'          => 2041,
        'client'      => 'Samsung India',
        'expo'        => 'Tech Expo 2026',
        'stall_size'  => '10×8 metres',
        'budget'      => '₹ 22.5L',
        'sales'       => 'Mr. Rajesh',
        'uploaded_on' => 'Today, 10:00 AM',
        'quote_ref'   => 'QT-2041-V1',
        'status'      => 'Quotation Prepared',
        'revisions'   => 0,
    ],
    [
        'id'          => 2043,
        'client'      => 'Tesla Motors',
        'expo'        => 'Auto Expo 2026',
        'stall_size'  => '15×12 metres',
        'budget'      => '₹ 45.0L',
        'sales'       => 'Mr. Elon',
        'uploaded_on' => 'Yesterday, 5:00 PM',
        'quote_ref'   => 'QT-2043-V2',
        'status'      => 'Revised Quotation Prepared',
        'revisions'   => 2,
    ],
];

$pi_pending = [
    [
        'id'     => 2044,
        'client' => 'DLF Group',
        'expo'   => 'Real Estate Meet',
        'budget' => '₹ 12.0L',
        'sales'  => 'Mr. Khanna',
        'quote_ref' => 'QT-2044-V1',
    ],
];
@endphp

{{-- PAGE HEADER --}}
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1"><i class="las la-file-invoice-dollar text-success me-1"></i> Finance & Accounts Control Center</h4>
        <p class="text-muted mb-0 fs-13">Manage quotations, PIs, and financial documents. Download and coordinate with Sales for offline client deals.</p>
    </div>
</div>

{{-- KPI ROW --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card widget-box border-0 bg-success text-white shadow-sm">
            <i class="las la-wallet widget-bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75 fs-11">Liquid Cash / Bank</h6>
            <div class="stat-val mb-1">₹ 24,50,000</div>
            <div class="fs-12 fw-bold opacity-85"><i class="las la-arrow-up"></i> Collected this week</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card widget-box border-0 bg-primary text-white shadow-sm">
            <i class="las la-hand-holding-usd widget-bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75 fs-11">Total Receivables</h6>
            <div class="stat-val mb-1">₹ 35,40,000</div>
            <div class="fs-12 fw-bold bg-white text-primary rounded px-2 py-1 mt-2 d-inline-block">Due Closely: ₹ 8L</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card widget-box border-0 shadow-sm" style="background:linear-gradient(135deg,#f59e0b,#d97706); color:#fff;">
            <i class="las la-file-invoice widget-bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75 fs-11">Quotations Pending</h6>
            <div class="stat-val mb-1">{{ count($quotation_pending) }}</div>
            <div class="fs-12 fw-bold opacity-85"><i class="las la-clock"></i> Awaiting upload</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card widget-box border-0 bg-dark text-white shadow-sm">
            <i class="las la-percentage widget-bg-icon"></i>
            <h6 class="text-uppercase fw-bold mb-2 opacity-75 fs-11">Project Gross Margin</h6>
            <div class="stat-val mb-1">42.5%</div>
            <div class="fs-12 fw-bold text-success mt-2">+2.1% from last quarter</div>
        </div>
    </div>
</div>

{{-- ======================================================
     SECTION 1: QUOTATION PENDING — Accounts must act here
     ====================================================== --}}
<div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden border-start border-4 border-warning">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="fw-bold mb-0"><i class="las la-file-alt text-warning me-1"></i> Quotation Pending
                <span class="badge bg-warning text-dark ms-2 fs-11 rounded-pill">{{ count($quotation_pending) }} leads</span>
            </h5>
            <small class="text-muted fs-12">Sales team is waiting. Create &amp; upload official quotation PDF for each lead below.</small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead>
                    <tr class="text-uppercase text-muted fw-bold fs-11">
                        <th class="ps-3" style="width:40px;">#</th>
                        <th>Lead / Client</th>
                        <th>Sales Person</th>
                        <th>Exhibition & Date</th>
                        <th>Stall / Budget</th>
                        <th>Requested</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($quotation_pending as $i => $q)
                    <tr class="border-bottom {{ $q['urgency'] === 'danger' ? 'table-danger' : '' }}" id="qrow_{{ $q['id'] }}">
                        <td class="ps-3 text-muted fw-bold text-center">{{ $i+1 }}</td>
                        <td>
                            <div class="fw-bold">#{{ $q['id'] }} — {{ $q['client'] }}</div>
                            <span class="status-pill" style="color:#f59e0b; border-color:#f59e0b; background:rgba(245,158,11,0.10);">
                                <i class="las la-clock"></i> Quotation Pending
                            </span>
                        </td>
                        <td>
                            <div class="fw-medium"><i class="las la-user-tie text-primary me-1"></i>{{ $q['sales'] }}</div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $q['expo'] }}</div>
                            <small class="text-muted"><i class="las la-calendar me-1"></i>{{ $q['expo_date'] }}</small>
                        </td>
                        <td>
                            <div class="fw-medium fs-12">{{ $q['stall_size'] }}</div>
                            <div class="fw-bold text-success fs-13">{{ $q['budget'] }}</div>
                        </td>
                        <td><small class="text-muted">{{ $q['requested'] }}</small></td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-sm btn-outline-info fw-bold"
                                    onclick="toggleLeadBrief('brief_{{ $q['id'] }}')" title="View Lead Info & Brief">
                                    <i class="las la-eye"></i> View Brief
                                </button>
                                <button class="btn btn-sm btn-warning fw-bold text-dark shadow-sm"
                                    onclick="openUploadModal({{ $q['id'] }}, '{{ $q['client'] }}', '{{ $q['expo'] }}')"
                                    data-bs-toggle="modal" data-bs-target="#uploadQuoteModal">
                                    <i class="las la-cloud-upload-alt me-1"></i> Upload Quotation
                                </button>
                            </div>
                        </td>
                    </tr>
                    {{-- EXPANDABLE LEAD BRIEF ROW --}}
                    <tr class="lead-expand" id="brief_{{ $q['id'] }}">
                        <td colspan="7" class="px-4 pb-3 pt-2">
                            <div class="brief-card">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <p class="text-muted fs-11 text-uppercase fw-bold mb-1">Client Name</p>
                                        <p class="fw-bold mb-0">{{ $q['client'] }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="text-muted fs-11 text-uppercase fw-bold mb-1">Exhibition</p>
                                        <p class="fw-bold mb-0">{{ $q['expo'] }} <small class="fw-normal text-muted">({{ $q['expo_date'] }})</small></p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="text-muted fs-11 text-uppercase fw-bold mb-1">Stall Size & Budget</p>
                                        <p class="fw-bold mb-0">{{ $q['stall_size'] }} &nbsp;|&nbsp; <span class="text-success">{{ $q['budget'] }}</span></p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="text-muted fs-11 text-uppercase fw-bold mb-1">Assigned Sales</p>
                                        <p class="fw-bold mb-0"><i class="las la-user-tie text-primary me-1"></i>{{ $q['sales'] }}</p>
                                    </div>
                                    <div class="col-12">
                                        <p class="text-muted fs-11 text-uppercase fw-bold mb-1"><i class="las la-comment-dots me-1"></i>Design Brief (for reference)</p>
                                        <p class="mb-0 fs-13" style="line-height:1.7;">{{ $q['brief'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ======================================================
     SECTION 2: QUOTATION PREPARED — Sales can download here
     ====================================================== --}}
<div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden border-start border-4 border-success">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="fw-bold mb-0"><i class="las la-check-circle text-success me-1"></i> Quotation Prepared — Ready for Sales
                <span class="badge bg-success ms-2 fs-11 rounded-pill">{{ count($quotation_prepared) }} ready</span>
            </h5>
            <small class="text-muted fs-12">Quotation uploaded. Sales person will download and share offline with the client.</small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead>
                    <tr class="text-uppercase text-muted fw-bold fs-11">
                        <th class="ps-3" style="width:40px;">#</th>
                        <th>Lead / Client</th>
                        <th>Sales Person</th>
                        <th>Exhibition</th>
                        <th>Quote Ref</th>
                        <th>Status</th>
                        <th>Uploaded On</th>
                        <th class="text-end pe-3">Download / Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($quotation_prepared as $i => $qp)
                    <tr class="border-bottom">
                        <td class="ps-3 text-muted fw-bold text-center">{{ $i+1 }}</td>
                        <td>
                            <div class="fw-bold">#{{ $qp['id'] }} — {{ $qp['client'] }}</div>
                            <small class="text-muted">Budget: {{ $qp['budget'] }}</small>
                        </td>
                        <td>
                            <div class="fw-medium"><i class="las la-user-tie text-primary me-1"></i>{{ $qp['sales'] }}</div>
                        </td>
                        <td>
                            <div>{{ $qp['expo'] }}</div>
                            <small class="text-muted">{{ $qp['stall_size'] }}</small>
                        </td>
                        <td>
                            <span class="badge bg-soft-primary text-primary px-2 rounded fw-bold fs-11">{{ $qp['quote_ref'] }}</span>
                            @if($qp['revisions'] > 0)
                            <span class="badge bg-soft-warning text-warning border border-warning ms-1 fs-11">Rev {{ $qp['revisions'] }}</span>
                            @endif
                        </td>
                        <td>
                            @if(str_contains($qp['status'], 'Revised'))
                                <span class="status-pill" style="color:#f97316; border-color:#f97316; background:rgba(249,115,22,0.10);">
                                    <i class="las la-redo"></i> {{ $qp['status'] }}
                                </span>
                            @else
                                <span class="status-pill" style="color:#10b981; border-color:#10b981; background:rgba(16,185,129,0.10);">
                                    <i class="las la-check"></i> {{ $qp['status'] }}
                                </span>
                            @endif
                        </td>
                        <td><small class="text-muted">{{ $qp['uploaded_on'] }}</small></td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-2">
                                {{-- Download button (accounts can also download for records) --}}
                                <a href="#" class="download-btn" title="Download Quotation PDF"
                                   onclick="event.preventDefault(); triggerToast('Downloading {{ $qp['quote_ref'] }}.pdf — Forward to Sales for client sharing.')">
                                    <i class="las la-file-pdf"></i> Download PDF
                                </a>
                                {{-- Revise button --}}
                                <button class="btn btn-sm btn-outline-warning fw-bold"
                                    onclick="openUploadModal({{ $qp['id'] }}, '{{ $qp['client'] }}', '{{ $qp['expo'] }}')"
                                    data-bs-toggle="modal" data-bs-target="#uploadQuoteModal"
                                    title="Upload revised quotation">
                                    <i class="las la-redo"></i> Revise
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ======================================================
     SECTION 3: PI PENDING
     ====================================================== --}}
<div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden border-start border-4 border-info">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="fw-bold mb-0"><i class="las la-file-signature text-info me-1"></i> PI Pending — Proforma Invoice Required
                <span class="badge bg-info ms-2 fs-11 rounded-pill text-dark">{{ count($pi_pending) }} leads</span>
            </h5>
            <small class="text-muted fs-12">Quotation approved by client. Create &amp; upload Proforma Invoice (PI).</small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead>
                    <tr class="text-uppercase text-muted fw-bold fs-11">
                        <th class="ps-3" style="width:40px;">#</th>
                        <th>Lead / Client</th>
                        <th>Sales Person</th>
                        <th>Quote Ref</th>
                        <th>Budget</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($pi_pending as $i => $pi)
                    <tr class="border-bottom">
                        <td class="ps-3 text-muted fw-bold text-center">{{ $i+1 }}</td>
                        <td>
                            <div class="fw-bold">#{{ $pi['id'] }} — {{ $pi['client'] }}</div>
                            <small class="text-muted">{{ $pi['expo'] }}</small>
                        </td>
                        <td>
                            <div class="fw-medium"><i class="las la-user-tie text-primary me-1"></i>{{ $pi['sales'] }}</div>
                        </td>
                        <td>
                            <span class="badge bg-soft-primary text-primary px-2 fw-bold fs-11">{{ $pi['quote_ref'] }}</span>
                        </td>
                        <td class="fw-bold text-success">{{ $pi['budget'] }}</td>
                        <td class="text-end pe-3">
                            <button class="btn btn-sm btn-info fw-bold text-dark shadow-sm"
                                data-bs-toggle="modal" data-bs-target="#uploadPIModal"
                                onclick="openPIModal({{ $pi['id'] }}, '{{ $pi['client'] }}')">
                                <i class="las la-cloud-upload-alt me-1"></i> Upload PI
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================================================================
     MODAL: Upload Quotation (Accounts)
     ================================================================ --}}
<div class="modal fade" id="uploadQuoteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">
                    <i class="las la-file-invoice text-warning"></i> Upload Quotation PDF
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info border-0 fs-13 mb-3 py-2">
                    <i class="las la-info-circle me-1"></i>
                    Uploading for Lead: <strong id="uploadLeadInfo">—</strong>
                    &nbsp;|&nbsp; Once uploaded, Sales will be notified and can download the PDF to share offline with the client.
                </div>
                <form id="uploadQuoteForm" onsubmit="event.preventDefault(); submitQuote();">
                    <div class="row g-3">
                        {{-- Quote details --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs-13">Quotation Reference No. <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="quoteRefNo" placeholder="E.g., QT-2042-V1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs-13">Quotation Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs-13">Total Quoted Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" placeholder="e.g., 820000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs-13">Payment Terms</label>
                            <select class="form-select">
                                <option>50% Advance + 50% before delivery</option>
                                <option>100% Advance</option>
                                <option>30-60-10 milestone</option>
                                <option>Custom (mentioned in PDF)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs-13">Upload Quotation PDF <span class="text-danger">*</span></label>
                            <div class="upload-zone" id="quoteDropZone" onclick="document.getElementById('quoteFileInput').click()">
                                <i class="las la-file-pdf fs-1 text-danger d-block mb-2"></i>
                                <div class="fw-bold fs-14" id="quoteFileLabel">Click to select PDF or drag & drop here</div>
                                <div class="text-muted fs-12 mt-1">Only PDF files accepted. Max size: 10 MB</div>
                                <input type="file" id="quoteFileInput" accept=".pdf" class="d-none" required
                                       onchange="handleFileSelect(this, 'quoteFileLabel', 'quoteDropZone')">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs-13">Remark for Sales Team <span class="text-muted fw-normal fs-12">(optional)</span></label>
                            <textarea class="form-control" rows="2"
                                placeholder="E.g., Pricing based on standard fabrication rates. LED wall quoted separately if client wants to upgrade..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary px-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success px-4 fw-bold shadow">
                            <i class="las la-cloud-upload-alt me-1"></i> Publish Quotation to Sales
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ================================================================
     MODAL: Upload PI (Accounts)
     ================================================================ --}}
<div class="modal fade" id="uploadPIModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">
                    <i class="las la-file-signature text-info"></i> Upload Proforma Invoice (PI)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info border-0 fs-13 mb-3 py-2">
                    <i class="las la-info-circle me-1"></i>
                    Uploading PI for: <strong id="piLeadInfo">—</strong>
                </div>
                <form onsubmit="event.preventDefault(); submitPI();">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs-13">PI Reference No. <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="E.g., PI-2044-001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs-13">PI Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs-13">Upload PI PDF <span class="text-danger">*</span></label>
                            <div class="upload-zone" onclick="document.getElementById('piFileInput').click()">
                                <i class="las la-file-pdf fs-1 text-info d-block mb-2"></i>
                                <div class="fw-bold fs-14" id="piFileLabel">Click to select PDF</div>
                                <input type="file" id="piFileInput" accept=".pdf" class="d-none" required
                                       onchange="handleFileSelect(this, 'piFileLabel', null)">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs-13">Remarks <span class="text-muted fw-normal fs-12">(optional)</span></label>
                            <textarea class="form-control" rows="2" placeholder="Any notes for the Sales team..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary px-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info fw-bold px-4 shadow text-dark">
                            <i class="las la-cloud-upload-alt me-1"></i> Publish PI to Sales
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    /* Toggle lead brief expand row */
    function toggleLeadBrief(rowId) {
        var row = document.getElementById(rowId);
        if (!row) return;
        row.classList.toggle('open');
    }

    /* Set modal context for Quotation upload */
    function openUploadModal(leadId, client, expo) {
        document.getElementById('uploadLeadInfo').textContent = '#' + leadId + ' — ' + client + ' | ' + expo;
        document.getElementById('quoteRefNo').value = 'QT-' + leadId + '-V1';
    }

    /* Set modal context for PI upload */
    function openPIModal(leadId, client) {
        document.getElementById('piLeadInfo').textContent = '#' + leadId + ' — ' + client;
    }

    /* File select handler */
    function handleFileSelect(input, labelId, zoneId) {
        if (input.files.length) {
            document.getElementById(labelId).textContent = '✅ ' + input.files[0].name + ' selected';
            if (zoneId) document.getElementById(zoneId).classList.add('has-file');
        }
    }

    /* Submit Quotation */
    function submitQuote() {
        $('#uploadQuoteModal').modal('hide');
        triggerToast('✅ Quotation published! Sales team has been notified and can now download the PDF to share with the client.');
    }

    /* Submit PI */
    function submitPI() {
        $('#uploadPIModal').modal('hide');
        triggerToast('✅ Proforma Invoice uploaded! Sales person has been notified to share PI with the client.');
    }

    /* Toast helper */
    function triggerToast(msg) {
        var el = document.getElementById('toast-msg');
        if (el) el.textContent = msg;
        var toastEl = document.getElementById('liveToast');
        if (toastEl) new bootstrap.Toast(toastEl).show();
        else alert(msg);
    }

    /* Drag & drop on upload zone */
    document.getElementById('quoteDropZone').addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#10b981';
    });
    document.getElementById('quoteDropZone').addEventListener('drop', function(e) {
        e.preventDefault();
        var file = e.dataTransfer.files[0];
        if (file && file.type === 'application/pdf') {
            document.getElementById('quoteFileInput').files = e.dataTransfer.files;
            document.getElementById('quoteFileLabel').textContent = '✅ ' + file.name + ' dropped';
            this.classList.add('has-file');
        }
    });
</script>
@endpush
