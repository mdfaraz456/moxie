@extends('pages.layouts.app')
@section('title', 'Advanced Lead Management - Sales')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')

@php
/* ===== ALL LEADS DATA ===== */
$allLeads = [
    ['id'=>2041,'date'=>'Today',     'client'=>'Samsung India',   'expo'=>'Tech Expo 2026',      'val'=>'₹ 22.5L','status'=>'Modified Design Shared','status_key'=>'modified_design_shared','person'=>'Mr. Rajesh'],
    ['id'=>2042,'date'=>'Yesterday', 'client'=>'Nestle Ltd',      'expo'=>'FMCG Summit 2026',    'val'=>'₹ 8.2L', 'status'=>'Quotation Pending',       'status_key'=>'quotation_pending',      'person'=>'Ms. Shalini'],
    ['id'=>2043,'date'=>'20 Feb',    'client'=>'Tesla Motors',    'expo'=>'Auto Expo 2026',      'val'=>'₹ 45.0L','status'=>'Design Pending',          'status_key'=>'design_pending',         'person'=>'Mr. Elon'],
    ['id'=>2044,'date'=>'18 Feb',    'client'=>'DLF Group',       'expo'=>'Real Estate Meet',    'val'=>'₹ 12.0L','status'=>'PI Shared',               'status_key'=>'pi_shared',              'person'=>'Mr. Khanna'],
    ['id'=>2045,'date'=>'17 Feb',    'client'=>'Reliance Retail', 'expo'=>'Retail Summit 2026',  'val'=>'₹ 18.0L','status'=>'New Lead',                'status_key'=>'new_lead',               'person'=>'Ms. Priya'],
    ['id'=>2046,'date'=>'15 Feb',    'client'=>'Mahindra Group',  'expo'=>'Auto Expo 2026',      'val'=>'₹ 30.0L','status'=>'Design Prepared',         'status_key'=>'design_prepared',        'person'=>'Mr. Anand'],
    ['id'=>2047,'date'=>'14 Feb',    'client'=>'Tata Motors',     'expo'=>'EV Expo 2026',        'val'=>'₹ 55.0L','status'=>'Work in Process',         'status_key'=>'work_in_process',        'person'=>'Mr. Mehta'],
    ['id'=>2048,'date'=>'10 Feb',    'client'=>'HUL Ltd',         'expo'=>'FMCG Summit 2026',    'val'=>'₹ 9.5L', 'status'=>'Project Completed',       'status_key'=>'project_completed',      'person'=>'Ms. Shalini'],
];

/* ===== STATUS PIPELINE CONFIG ===== */
$pipeline = [
    ['key'=>'all',                    'label'=>'All Leads',               'icon'=>'las la-layer-group',          'color'=>'#6366f1'],
    ['key'=>'new_lead',               'label'=>'New Lead',                'icon'=>'las la-user-plus',             'color'=>'#0ea5e9'],
    ['key'=>'design_pending',         'label'=>'Design Pending',          'icon'=>'las la-drafting-compass',      'color'=>'#8b5cf6'],
    ['key'=>'design_prepared',        'label'=>'Design Prepared',         'icon'=>'las la-paint-brush',           'color'=>'#6d28d9'],
    ['key'=>'design_shared',          'label'=>'Design Shared',           'icon'=>'las la-share-alt',             'color'=>'#0891b2'],
    ['key'=>'modification_required',  'label'=>'Modification Required',   'icon'=>'las la-pencil-ruler',          'color'=>'#f59e0b'],
    ['key'=>'modified_design_shared', 'label'=>'Modified Design Shared',  'icon'=>'las la-check-double',          'color'=>'#d97706'],
    ['key'=>'quotation_pending',      'label'=>'Quotation Pending',       'icon'=>'las la-file-invoice',          'color'=>'#10b981'],
    ['key'=>'quotation_prepared',     'label'=>'Quotation Prepared',      'icon'=>'las la-file-alt',              'color'=>'#059669'],
    ['key'=>'budget_issue',           'label'=>'Budget Issue',            'icon'=>'las la-exclamation-circle',    'color'=>'#ef4444'],
    ['key'=>'revised_quotation',      'label'=>'Revised Quotation',       'icon'=>'las la-redo',                  'color'=>'#f97316'],
    ['key'=>'pi_pending',             'label'=>'PI Pending',              'icon'=>'las la-file-signature',        'color'=>'#14b8a6'],
    ['key'=>'pi_shared',              'label'=>'PI Shared',               'icon'=>'las la-paper-plane',           'color'=>'#0d9488'],
    ['key'=>'work_in_process',        'label'=>'Work in Process',         'icon'=>'las la-tools',                 'color'=>'#2563eb'],
    ['key'=>'project_completed',      'label'=>'Project Completed',       'icon'=>'las la-check-circle',          'color'=>'#16a34a'],
    ['key'=>'closed',                 'label'=>'Closed / Lost',           'icon'=>'las la-times-circle',          'color'=>'#94a3b8'],
];

/* Count per status */
foreach ($pipeline as &$p) {
    if ($p['key'] === 'all') {
        $p['count'] = count($allLeads);
    } else {
        $p['count'] = count(array_filter($allLeads, fn($l) => $l['status_key'] === $p['key']));
    }
}
unset($p);

/* Badge colors for table */
$statusBadge = [
    'new_lead'               => ['bg'=>'#0ea5e9','text'=>'New Lead'],
    'design_pending'         => ['bg'=>'#8b5cf6','text'=>'Design Pending'],
    'design_prepared'        => ['bg'=>'#6d28d9','text'=>'Design Prepared'],
    'design_shared'          => ['bg'=>'#0891b2','text'=>'Design Shared'],
    'modification_required'  => ['bg'=>'#f59e0b','text'=>'Modification Required'],
    'modified_design_shared' => ['bg'=>'#d97706','text'=>'Modified Design Shared'],
    'quotation_pending'      => ['bg'=>'#10b981','text'=>'Quotation Pending'],
    'quotation_prepared'     => ['bg'=>'#059669','text'=>'Quotation Prepared'],
    'budget_issue'           => ['bg'=>'#ef4444','text'=>'Budget Issue'],
    'revised_quotation'      => ['bg'=>'#f97316','text'=>'Revised Quotation'],
    'pi_pending'             => ['bg'=>'#14b8a6','text'=>'PI Pending'],
    'pi_shared'              => ['bg'=>'#0d9488','text'=>'PI Shared'],
    'work_in_process'        => ['bg'=>'#2563eb','text'=>'Work in Process'],
    'project_completed'      => ['bg'=>'#16a34a','text'=>'Project Completed'],
    'closed'                 => ['bg'=>'#94a3b8','text'=>'Closed / Lost'],
];

/* Filter dummy data based on status param */
$activeLabel = 'All Leads';
if (isset($status) && $status !== 'all') {
    $allLeads = array_filter($allLeads, fn($l) => $l['status_key'] === $status);
    foreach ($pipeline as $p) {
        if ($p['key'] === $status) { $activeLabel = $p['label']; break; }
    }
}
@endphp

{{-- PAGE HEADER --}}
<div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0"><i class="las la-layer-group text-primary me-1"></i> {{ $activeLabel }}</h4>
            <p class="text-muted mb-0 fs-13 mt-1">Viewing leads list based on selected status.</p>
        </div>
        <div>
            <a href="{{ route('sales.leads.index') }}" class="btn btn-outline-secondary fw-bold shadow-sm px-3 me-2">
                <i class="las la-arrow-left me-1"></i> Back to Board
            </a>
            <a href="{{ route('sales.followups') }}" class="btn btn-outline-success fw-bold shadow-sm px-3">
                <i class="las la-calendar-check me-1"></i> Follow-up Tracker
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        {{-- Filter Row --}}
        <div class="card-header py-2 border-bottom text-end">
             <div class="d-flex justify-content-between align-items-center p-1">
                 <div class="col-md-4">
                    <input type="text" id="leadSearchInput" class="form-control fs-13" placeholder="🔍 Search client, expo, lead ID...">
                 </div>
                 <div>
                    <button class="btn btn-sm btn-dark fw-bold rounded-pill px-3" onclick="toggleView()">
                        <i class="las la-th-large me-1"></i> Switch View
                    </button>
                 </div>
             </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13" id="leadsTable">
                    <thead class="table-light fs-11 text-uppercase fw-bold text-muted">
                        <tr>
                            <th class="ps-3" style="width:42px;">#</th>
                            <th>Lead ID / Date</th>
                            <th>Client & Exhibition</th>
                            <th>Interaction Logs</th>
                            <th>Deal Value</th>
                            <th>Current Status</th>
                            <th>Remarks</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="leadsTableBody">
                        @foreach($allLeads as $index => $l)
                        @php 
                            $badge = $statusBadge[$l['status_key']] ?? ['bg'=>'#6c757d','text'=>$l['status']]; 
                            // Dummy data for new columns
                            $lastCall = "22 Feb";
                            $nextFollow = "26 Feb";
                            $remark = "Client is interested in premium stall finishing. Needs revised quote.";
                        @endphp
                        <tr class="border-bottom lead-row" data-status="{{ $l['status_key'] }}">
                            <td class="ps-3 text-center fw-bold text-muted fs-12">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold">#{{ $l['id'] }}</div>
                                <small class="text-muted">{{ $l['date'] }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $l['client'] }}</div>
                                <small class="text-muted"><i class="las la-map-marker me-1"></i>{{ $l['expo'] }}</small>
                            </td>
                            <td>
                                <div class="fs-12"><span class="text-muted">Last:</span> <span class="fw-bold text-dark">{{ $lastCall }}</span></div>
                                <div class="fs-11"><span class="text-muted">Next:</span> <span class="badge bg-soft-warning text-warning border-0">{{ $nextFollow }}</span></div>
                            </td>
                            <td class="fw-bold">{{ $l['val'] }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 fw-bold fs-11"
                                      style="background-color:{{ $badge['bg'] }}1a; color:{{ $badge['bg'] }}; border:1px solid {{ $badge['bg'] }}44;">
                                    {{ $badge['text'] }}
                                </span>
                            </td>
                            <td style="max-width: 180px;">
                                <div class="text-truncate fs-12 text-muted" title="{{ $remark }}">{{ $remark }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="javascript:void(0)"
                                       data-bs-toggle="modal" data-bs-target="#assignTeamModal"
                                       class="btn btn-sm btn-outline-secondary" title="Assign Internal Team">
                                        <i class="las la-user-plus"></i>
                                    </a>
                                    <a href="javascript:void(0)"
                                       onclick="openStatusUpdateModal({{ $l['id'] }}, '{{ $l['status'] }}')"
                                       class="btn btn-sm btn-outline-primary" title="Update Status & Add Remark">
                                        <i class="las la-sync"></i>
                                    </a>
                                    <a href="javascript:void(0)"
                                       onclick="openUpdateAmountModal({{ $l['id'] }}, '{{ $l['val'] }}')"
                                       class="btn btn-sm btn-outline-success" title="Update Deal Amount">
                                        <i class="las la-rupee-sign"></i>
                                    </a>
                                    <a href="{{ route('sales.leads.show', $l['id']) }}"
                                       class="btn btn-sm btn-outline-info" title="View Full Intel">
                                        <i class="las la-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('modals')
<!-- Final Project Assets Completion Modal -->
<div class="modal fade" id="completeProjectModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark border-0">
                <h5 class="modal-title fw-bold text-white"><i class="las la-flag-checkered me-1"></i> Close Project: <span id="cp_client" class="text-primary"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="completeProjectForm">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Site Walkthrough Video Link</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-danger"><i class="las la-video fs-18"></i></span>
                            <input type="url" class="form-control bg-body-tertiary border-0 shadow-none fw-bold" placeholder="https://youtube.com/watch?v=...">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Site Photos (ZIP Archive)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-primary"><i class="las la-images fs-18"></i></span>
                            <input type="file" class="form-control bg-body-tertiary border-0 shadow-none">
                        </div>
                        <small class="text-muted fs-11 mt-1">Upload HQ shots of the completed stall/project.</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Final Client Feedback</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-success align-items-start pt-2"><i class="las la-star fs-18"></i></span>
                            <textarea class="form-control bg-body-tertiary border-0 shadow-none fw-bold" rows="3" placeholder="How was the client's experience?"></textarea>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark py-3 fw-bold shadow-sm" data-bs-toggle="tooltip" title="Mark as successful and archive lead">
                            <i class="las la-check-circle me-1"></i> Confirm Project Completion
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Update Status & Remark Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary border-0">
                <h5 class="modal-title fw-bold text-white"><i class="las la-sync-alt me-1"></i> Update Timeline & Logs</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                <form id="updateStatusForm" onsubmit="event.preventDefault(); triggerToast('Status & remarks updated successfully.'); $('#updateStatusModal').modal('hide');">
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Interaction Milestone</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-primary"><i class="las la-map-marker-alt fs-18"></i></span>
                            <select class="form-select bg-body-tertiary border-0 shadow-none fw-bold text-primary" required onchange="handleStatusChange(this)">
                                <option value="">-- Select Status --</option>
                                <option value="positive" class="fw-bold text-success">🟢 Call Done - Positive / Follow-up</option>
                                <option value="negative" class="text-danger">🔴 Call Done - Negative / Not Interested</option>
                                <hr>
                                <option value="design_pending">🎨 Design Pending (Need to write Brief)</option>
                                <option value="quote_pending">💰 Quotation Pending</option>
                                <option value="work_in_process">🏗️ Work in Process (Advance Received)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Call & Followup Logs: ALWAYS VISIBLE -->
                    <div class="card bg-body-tertiary border-0 p-3 rounded-4 mb-4">
                        <h6 class="fw-bold mb-3 font-sm"><i class="las la-clock text-warning me-1"></i> Interaction Logging</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Last Call Date (Actual)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-0 text-info"><i class="las la-phone-volume fs-18"></i></span>
                                    <input type="date" class="form-control bg-white border-0 shadow-none fw-bold" id="callDateInput" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Next Follow-up Set</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-0 text-warning"><i class="las la-bell fs-18"></i></span>
                                    <input type="date" class="form-control bg-white border-0 shadow-none fw-bold" id="followUpInput" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4" id="dynamicMessageAlert" style="display:none;">
                        <div class="alert alert-soft-primary fs-13 py-3 rounded-3 border-0 shadow-none mb-0" id="alertText"></div>
                    </div>

                    <!-- Project Specifics (Dynamic) -->
                    <div id="expoDetailsGroup" class="doc-field mb-4" style="display:none;">
                        <div class="card border border-light p-3 rounded-4 shadow-sm">
                            <h6 class="fw-bold mb-3 font-sm text-primary"><i class="las la-building me-1"></i> Exhibition Specifics</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Client Name <span class="text-danger req-star d-none">*</span></label>
                                    <input type="text" class="form-control border-light shadow-sm fw-bold" id="clientNameInput" placeholder="Samsung">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Exhibition Name <span class="text-danger req-star d-none">*</span></label>
                                    <input type="text" class="form-control border-light shadow-sm fw-bold" id="expoNameInput" placeholder="Auto Expo">
                                </div>
                            </div>
                            <div>
                                <label class="form-label small fw-bold text-secondary">Logistics Details <span class="text-danger req-star d-none">*</span></label>
                                <textarea class="form-control border-light shadow-sm fw-bold" rows="2" id="expoDetailsInput" placeholder="Size, Location, Booth No..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Verification -->
                    <div id="advancePaymentGroup" class="doc-field mb-4" style="display:none;">
                        <div class="card border-primary border-opacity-25 p-3 rounded-4" style="background: rgba(var(--bs-primary-rgb), 0.03);">
                            <h6 class="fw-bold mb-3 text-primary"><i class="las la-wallet me-1"></i> Payment Verification</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Received Amount (₹)</label>
                                    <input type="number" class="form-control border-light shadow-sm fw-bold text-primary" id="advAmountInput" placeholder="0.00">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Mode</label>
                                    <select class="form-select border-light shadow-sm fw-bold" id="advModeInput">
                                        <option value="">-- Select Mode --</option>
                                        <option>NEFT / Bank Transfer</option>
                                        <option>IMPS / UPI</option>
                                        <option>Cheque / Cash</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label small fw-bold text-secondary">Proof of Payment</label>
                                <input type="file" class="form-control border-light shadow-sm" id="advProofInput">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4" id="remarkGroup">
                        <label class="form-label small fw-bold text-secondary" id="remarkLabel">Internal Remarks & Comments</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-muted align-items-start pt-2"><i class="las la-comment-dots fs-18"></i></span>
                            <textarea class="form-control bg-body-tertiary border-0 shadow-none fw-bold" rows="4" required id="remarkField" placeholder="Provide detailed context..."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light fw-bold px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold px-5 rounded-pill shadow-sm">
                            <i class="las la-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Assign Team Modal -->
<div class="modal fade" id="assignTeamModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-dark border-0">
                <h5 class="modal-title fw-bold text-white"><i class="las la-users text-primary me-1"></i> Team Allocation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form onsubmit="event.preventDefault(); triggerToast('Team has been successfully assigned.'); $('#assignTeamModal').modal('hide');">
                    <p class="text-muted small mb-4">Select specialists to handle Design and Accounts processing.</p>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Design Specialist (Studio)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-primary"><i class="las la-palette fs-18"></i></span>
                            <select class="form-select bg-body-tertiary border-0 shadow-none fw-bold" required>
                                <option value="">-- Choose Designer --</option>
                                <option>Vikram Sharma</option>
                                <option>Sana Khan</option>
                                <option>Rahul Design Team</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Accounts / Pricing Manager</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-success"><i class="las la-file-invoice-dollar fs-18"></i></span>
                            <select class="form-select bg-body-tertiary border-0 shadow-none fw-bold" required>
                                <option value="">-- Choose Pricing Person --</option>
                                <option>Priya Verma</option>
                                <option>Amit Singh (Sr. Finance)</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-dark py-3 fw-bold shadow-sm">
                            <i class="las la-save me-1"></i> Save Team Allocation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Deal Value Modal -->
<div class="modal fade" id="updateAmountModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-success border-0">
                <h5 class="modal-title fw-bold text-white"><i class="las la-rupee-sign me-1"></i> Deal Value</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form onsubmit="event.preventDefault(); triggerToast('Deal value updated.'); $('#updateAmountModal').modal('hide');">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Expected Worth</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-0 text-success fw-bold">₹</span>
                            <input type="text" id="dealAmountInput" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-success" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success fw-bold py-2 shadow-sm">
                            <i class="las la-save me-1"></i> Update Value
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Missing Modals: Log Call, Design Brief, etc. (High-End UI) -->
<div class="modal fade" id="logCallModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-dark border-0">
                <h5 class="modal-title fw-bold text-white"><i class="las la-phone-volume me-1"></i> Log Client Call: <small id="lc_client" class="text-primary"></small></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="logCallForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Call Outcome</label>
                        <select class="form-select bg-body-tertiary border-0 shadow-none fw-bold" id="callOutcome" onchange="toggleOutcomeFields()">
                            <option value="positive">🟢 Interested / Next Step</option>
                            <option value="negative">🔴 Busy / Not Interested</option>
                        </select>
                    </div>
                    <div id="positiveFields" class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Follow-up Date</label>
                        <input type="date" class="form-control bg-body-tertiary border-0 shadow-none fw-bold">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Conversation Brief</label>
                        <textarea class="form-control bg-body-tertiary border-0 shadow-none fw-bold" rows="3" placeholder="What was discussed?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2 shadow-sm">Save Call Log</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex w-100 p-2">
            <div class="toast-body fw-bold flex-grow-1" id="toast-msg">Success!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script src="{{ asset('assets/admin/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($('#leadsTable').length) {
            var table = $('#leadsTable').DataTable({
                "pageLength": 10,
                "ordering": false,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search...",
                    "paginate": { "previous": "<i class='las la-angle-left'></i>", "next": "<i class='las la-angle-right'></i>" }
                }
            });
            $('#leadSearchInput').keyup(function(){ table.search($(this).val()).draw(); });
        }
    });

    function toggleView() { triggerToast("Switching to Kanban Board..."); setTimeout(()=> window.location.href="{{ route('sales.leads.index') }}", 500); }

    function openStatusUpdateModal(id, currentStatus) { $('#updateStatusModal').modal('show'); }
    function openUpdateAmountModal(id, currentVal) { $('#dealAmountInput').val(currentVal); $('#updateAmountModal').modal('show'); }
    function openLogCallModal(client) { $('#lc_client').text(client); $('#logCallModal').modal('show'); }

    function handleStatusChange(select) {
        const val = select.value;
        $('.doc-field').hide();
        $('.req-star').addClass('d-none');
        $('#dynamicMessageAlert').hide();

        // Interaction dates are now ALWAYS visible, no need to toggle callDateGroup
        
        if (val === 'positive') {
            $('#expoDetailsGroup').show();
            $('#remarkLabel').text('Positive Interaction Summary');
        } else if (val === 'negative') {
            $('#remarkLabel').text('Reason for Rejection / Negative');
        } else if (val === 'quote_approved') {
            $('#expoDetailsGroup').show();
            $('.req-star').removeClass('d-none');
            $('#remarkLabel').text('Client Final Approval Notes');
        } else if (val === 'work_in_process') {
            $('#expoDetailsGroup').show();
            $('#advancePaymentGroup').show();
            $('.req-star').removeClass('d-none');
            $('#remarkLabel').text('WIP Production Brief');
        } else if (val.includes('design')) {
            $('#alertText').html('<strong>Notify Designer:</strong> Brief will be shared with Studio pipeline.');
            $('#dynamicMessageAlert').show();
            $('#remarkLabel').text('Design Briefing Details');
        }
    }

    function triggerToast(msg) {
        $('#toast-msg').text(msg);
        new bootstrap.Toast(document.getElementById('liveToast')).show();
    }
</script>
@endpush
