@extends('pages.layouts.app')
@section('title', 'Accounts Quotation Queue')

@push('styles')
<style>
    .brief-content { background:#f8f9fa; border-left: 4px solid #10b981; padding:15px; border-radius: 4px; }
    .badge-timer { font-family: monospace; font-size: 14px; background: #212529; color: #10b981; padding: 4px 8px; border-radius: 4px; }
    .upload-zone { border: 2px dashed #ddd; border-radius: 12px; padding: 30px; text-align: center; cursor: pointer; transition: 0.3s; }
    .upload-zone:hover { border-color: #10b981; background: #f0fff4; }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0 text-success"><i class="las la-file-invoice-dollar"></i> Quotation & PI Management</h4>
            <p class="text-muted mb-0 fs-13">Create quotations for new designs, handle revisions, and issue proforma invoices.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-soft-success text-success border border-success rounded-pill px-3 py-2 fs-14 shadow-sm"><i class="las la-check-circle"></i> 3 New Approved Designs to Quote</span>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 border-top border-4 border-success">
            <div class="card-body p-0">
                <ul class="nav nav-pills nav-justified bg-light p-2" id="accountTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold" id="fresh-tab" data-bs-toggle="pill" data-bs-target="#fresh-quotes"><i class="las la-plus-circle me-1"></i> Fresh Quotes Needed (5)</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold" id="revision-tab" data-bs-toggle="pill" data-bs-target="#revision-queue"><i class="las la-redo me-1"></i> Budget Revisions (3)</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold" id="pi-tab" data-bs-toggle="pill" data-bs-target="#pi-queue"><i class="las la-file-signature me-1"></i> PI Pending (2)</button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="tab-content" id="accountTabsContent">
    <!-- Fresh Quotations Tab -->
    <div class="tab-pane fade show active" id="fresh-quotes">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Fresh Design Approval Pipeline</h5>
                <div class="input-group input-group-sm w-25">
                    <span class="input-group-text"><i class="las la-search"></i></span>
                    <input type="text" class="form-control" placeholder="Filter by client...">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="accordion accordion-flush" id="freshQuoteAccordion">
                    @php
                        $fresh_leads = [
                            ['id'=>201, 'client'=>'Apple India', 'expo'=>'Apple Launch 2026', 'val'=>'₹ 45.0L', 'design_ver'=>'V1 Approved', 'designer'=>'Rahul Studio', 'date'=>'Today, 11:00 AM'],
                            ['id'=>202, 'client'=>'Sony Pictures', 'expo'=>'International Film Fest', 'val'=>'₹ 12.5L', 'design_ver'=>'V2 Approved', 'designer'=>'Rahul Studio', 'date'=>'Yesterday'],
                        ];
                    @endphp

                    @foreach($fresh_leads as $lead)
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse" data-bs-target="#fresh{{ $lead['id'] }}">
                                <div class="d-flex justify-content-between w-100 pe-3">
                                    <div>
                                        <span class="fw-bold text-dark">#{{ $lead['id'] }} — {{ $lead['client'] }}</span>
                                        <span class="badge bg-soft-primary text-primary ms-2">{{ $lead['expo'] }}</span>
                                    </div>
                                    <span class="badge bg-soft-info text-info"><i class="las la-paint-brush"></i> {{ $lead['design_ver'] }}</span>
                                </div>
                            </button>
                        </h2>
                        <div id="fresh{{ $lead['id'] }}" class="accordion-collapse collapse" data-bs-parent="#freshQuoteAccordion">
                            <div class="accordion-body bg-light">
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <div class="brief-content">
                                            <h6 class="fw-bold fs-13 text-uppercase mb-2">Designer's Submission Notes:</h6>
                                            <p class="mb-2 fs-14">Used premium glossy finishes and 40sqm LED wall. The structural cost is slightly higher due to the hanging truss design approved by sales.</p>
                                            <div class="d-flex gap-2">
                                                <a href="#" class="btn btn-xs btn-outline-dark fw-bold"><i class="las la-eye"></i> View Approved Design Renders</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Est. Budget given by Sales:</small>
                                            <span class="fw-bold fs-18 text-success">{{ $lead['val'] }}</span>
                                        </div>
                                        <button class="btn btn-success fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadQuoteModal" onclick="setUploadContext('{{ $lead['id'] }}', '{{ $lead['client'] }}')">
                                            <i class="las la-file-upload"></i> Create & Upload Quotation
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Revisions Tab -->
    <div class="tab-pane fade" id="revision-queue">
        <div class="card shadow-sm border-0 border-top border-4 border-warning">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-redo text-warning"></i> Revised Budget Requests</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light fs-12 text-uppercase fw-bold text-muted">
                            <tr>
                                <th class="ps-4">Lead / Project</th>
                                <th>Sales Feedback / Reason</th>
                                <th>Previous Quote</th>
                                <th>Target Budget</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <h6 class="mb-0 fw-bold">Tesla Motors</h6>
                                    <small class="text-muted">Auto Expo 2026</small>
                                </td>
                                <td>
                                    <div class="text-danger p-2 bg-soft-danger rounded border border-dashed fs-12">
                                        <i class="las la-exclamation-triangle"></i> "Client budget is fixed at 40L. Please reduce the structural cost by 10%."
                                    </div>
                                </td>
                                <td class="text-muted">₹ 45,00,000</td>
                                <td class="fw-bold text-primary">₹ 40,00,000</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-dark fw-bold" data-bs-toggle="modal" data-bs-target="#uploadQuoteModal">
                                        <i class="las la-upload"></i> Upload Revised V2
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PI Tab -->
    <div class="tab-pane fade" id="pi-queue">
        <div class="card shadow-sm border-0 border-top border-4 border-info">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-file-signature text-info"></i> Proforma Invoice (PI) Pending</h5>
            </div>
            <div class="card-body p-0">
                 <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light fs-12 text-uppercase fw-bold text-muted">
                            <tr>
                                <th class="ps-4">Client</th>
                                <th>Approved Quote</th>
                                <th>Final Deal Value</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <h6 class="mb-0 fw-bold">Samsung India</h6>
                                    <small class="text-muted">Tech Expo 2026</small>
                                </td>
                                <td><span class="badge bg-soft-success text-success fw-bold">QT-SAMSUNG-V2</span></td>
                                <td class="fw-bold">₹ 20,50,000</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-info fw-bold text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadPIModal">
                                        <i class="las la-cloud-upload-alt"></i> Issue & Upload PI
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="uploadQuoteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="las la-file-alt"></i> Publish Official Quotation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="quoteForm">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="alert alert-soft-success border-success text-success fs-13 py-2">
                                <i class="las la-info-circle"></i> Publishing quotation for: <strong id="modalLeadTitle">Sample Client</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Quotation Ref No.</label>
                            <input type="text" class="form-control" placeholder="e.g. MX-2026-QT-101">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Final Quoted Amount (₹)</label>
                            <input type="number" class="form-control" placeholder="Final Deal Amount">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Upload PDF File <span class="text-danger">*</span></label>
                            <div class="upload-zone" onclick="document.getElementById('fileInput').click()">
                                <i class="las la-cloud-upload-alt fs-1 text-success d-block mb-1"></i>
                                <span id="fileName">Select or Drop Quotation PDF</span>
                                <input type="file" id="fileInput" class="d-none" accept=".pdf" onchange="document.getElementById('fileName').innerText = this.files[0].name">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Internal Remarks for Sales</label>
                            <textarea class="form-control" rows="3" placeholder="Pricing is valid for 7 days. Production time required 15 days..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="quoteForm" class="btn btn-success px-5 fw-bold shadow-sm" onclick="event.preventDefault(); alert('Quotation Published to Sales!'); $('#uploadQuoteModal').modal('hide');">Publish to Sales</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadPIModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold">Publish Proforma Invoice</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="piForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">PI Reference No.</label>
                        <input type="text" class="form-control" placeholder="MX-PI-101">
                    </div>
                    <div class="mb-3">
                         <label class="form-label fw-bold small">Upload PI PDF <span class="text-danger">*</span></label>
                         <input type="file" class="form-control" accept=".pdf">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-info px-4 fw-bold text-white w-100" onclick="event.preventDefault(); alert('PI Published!'); $('#uploadPIModal').modal('hide');">Submit PI to Sales</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function setUploadContext(id, client) {
        document.getElementById('modalLeadTitle').innerText = '#' + id + ' — ' + client;
    }
</script>
@endpush
