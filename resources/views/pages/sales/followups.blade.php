@extends('pages.layouts.app')
@section('title', 'Follow-up Tracker — Sales')

@push('styles')
<style>
    /* ===== FOLLOW-UP TRACKER — DARK/LIGHT AWARE STYLES ===== */
    .tracker-badge { font-size: 11px; letter-spacing: 0.5px; }

    /* Remark box — Light mode */
    .remark-box {
        border-left: 4px solid;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 13px;
        max-width: 340px;
        line-height: 1.6;
        background-color: var(--bs-tertiary-bg, #f8f9fa);
        color: var(--bs-body-color, #212529);
    }
    .remark-box.danger  { border-color: #dc3545; }
    .remark-box.warning { border-color: #ffc107; }
    .remark-box.success { border-color: #198754; }

    /* Table header — uses CSS variable so it adapts to dark mode */
    .tracker-thead {
        background-color: var(--bs-tertiary-bg, #f0f4ff) !important;
    }
    .tracker-thead th {
        color: var(--bs-secondary-color, #6c757d) !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border-bottom: 1px solid var(--bs-border-color, #dee2e6) !important;
    }

    /* Table rows — danger rows dark-mode aware */
    tr.row-danger {
        background-color: rgba(220, 53, 69, 0.08) !important;
    }
    [data-bs-theme="dark"] tr.row-danger {
        background-color: rgba(220, 53, 69, 0.18) !important;
    }

    /* Serial number cell */
    .sn-cell {
        font-size: 12px;
        font-weight: 700;
        color: var(--bs-secondary-color, #6c757d);
        width: 40px;
        text-align: center;
    }

    /* KPI cards dark mode fix */
    [data-bs-theme="dark"] .card {
        background-color: var(--bs-body-bg);
        border-color: var(--bs-border-color);
    }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0"><i class="las la-calendar-check text-success me-1"></i> Follow-up Tracker</h4>
            <p class="text-muted mb-0 fs-13 mt-1">Track every client conversation. Sorted by urgency of Next Follow-up.</p>
        </div>
        <button class="btn btn-success fw-bold shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#addRemarkModal">
            <i class="las la-plus me-1"></i> Add Remark
        </button>
    </div>
</div>

{{-- Summary KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-danger">
            <div class="card-body py-3">
                <p class="text-uppercase fs-11 fw-bold text-muted mb-1">Due Today / Urgent</p>
                <h3 class="fw-bold mb-0 text-danger">2</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-warning">
            <div class="card-body py-3">
                <p class="text-uppercase fs-11 fw-bold text-muted mb-1">Due This Week</p>
                <h3 class="fw-bold mb-0 text-warning">2</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body py-3">
                <p class="text-uppercase fs-11 fw-bold text-muted mb-1">Scheduled</p>
                <h3 class="fw-bold mb-0 text-success">1</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body py-3">
                <p class="text-uppercase fs-11 fw-bold text-muted mb-1">Total Active Leads</p>
                <h3 class="fw-bold mb-0 text-primary">5</h3>
            </div>
        </div>
    </div>
</div>

{{-- Main Table --}}
@php
    $followups = [
        ['id' => 2043, 'client' => 'Tesla Motors',    'expo' => 'Auto Expo 2026',       'last_call' => 'Yesterday, 3:00 PM', 'last_remark' => 'Discussed stall layout. Client wants an open 3-side structure with large LED wall at back.',                      'next_call' => 'Today, 3:00 PM',     'urgency' => 'danger',  'urgency_label' => 'Due Today'],
        ['id' => 2041, 'client' => 'Samsung India',   'expo' => 'Tech Expo 2026',       'last_call' => 'Today, 10:30 AM',    'last_remark' => 'Client approved budget outline tentatively. Wants 3D VR renders before issuing advance PO.',                  'next_call' => 'Tomorrow, 11:00 AM', 'urgency' => 'danger',  'urgency_label' => 'Urgent'],
        ['id' => 2042, 'client' => 'Nestle Ltd',      'expo' => 'FMCG Summit 2026',     'last_call' => '20 Feb, 9:00 AM',   'last_remark' => 'Quotation V1 sent via email. Client is reviewing with procurement head and CFO.',                              'next_call' => '24 Feb, 10:00 AM',   'urgency' => 'warning', 'urgency_label' => 'This Week'],
        ['id' => 2044, 'client' => 'DLF Group',       'expo' => 'Real Estate Meet',     'last_call' => '18 Feb, 2:00 PM',   'last_remark' => 'Client asked for revised layout with more branding space at the entrance façade.',                             'next_call' => '25 Feb, 12:00 PM',   'urgency' => 'warning', 'urgency_label' => 'This Week'],
        ['id' => 2045, 'client' => 'Reliance Retail', 'expo' => 'Retail Summit Mumbai', 'last_call' => '17 Feb, 11:00 AM',  'last_remark' => 'First introductory call done. Client interested in premium stall with backlit LED facade.',                    'next_call' => '28 Feb, 11:00 AM',   'urgency' => 'success', 'urgency_label' => 'Scheduled'],
    ];
@endphp

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="tracker-thead">
                    <tr>
                        <th class="ps-3 sn-cell">#</th>
                        <th style="min-width:200px;">Client / Lead</th>
                        <th style="min-width:150px;"><i class="las la-calendar-check me-1"></i> Last Remark On</th>
                        <th style="min-width:310px;">Last Remark / Discussion</th>
                        <th style="min-width:170px;"><i class="las la-calendar-alt me-1"></i> Next Follow-up</th>
                        <th class="text-center" style="min-width:120px;">Priority</th>
                        <th class="text-end pe-4" style="min-width:140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($followups as $index => $f)
                    <tr class="border-bottom {{ $f['urgency'] === 'danger' ? 'row-danger' : '' }}">
                        <td class="ps-3 sn-cell">{{ $index + 1 }}</td>
                        <td class="py-3">
                            <div class="fw-bold">#{{ $f['id'] }} &mdash; {{ $f['client'] }}</div>
                            <small class="text-muted"><i class="las la-map-marker me-1"></i>{{ $f['expo'] }}</small>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $f['last_call'] }}</div>
                            <small class="text-muted fs-11">Logged by Sales</small>
                        </td>
                        <td>
                            <div class="remark-box {{ $f['urgency'] }}">
                                {{ $f['last_remark'] }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-{{ $f['urgency'] }}">
                                <i class="las la-calendar-alt me-1"></i>{{ $f['next_call'] }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $f['urgency'] }} tracker-badge px-3 py-2 rounded-pill fw-bold">
                                @if($f['urgency'] === 'danger') <i class="las la-fire me-1"></i>
                                @elseif($f['urgency'] === 'warning') <i class="las la-clock me-1"></i>
                                @else <i class="las la-check me-1"></i>
                                @endif
                                {{ $f['urgency_label'] }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-dark fw-bold px-3 shadow-sm"
                                data-bs-toggle="modal" data-bs-target="#addRemarkModal"
                                onclick="setRemarkTarget('{{ $f['id'] }}', '{{ $f['client'] }}')">
                                <i class="las la-comment-alt me-1"></i> Add Remark
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Remark Modal --}}
<div class="modal fade" id="addRemarkModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold"><i class="las la-comment-alt text-success"></i> Add Follow-up Remark</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form onsubmit="event.preventDefault(); remarkSaved();">
                    <p class="fs-13 text-muted mb-4">
                        Adding remark for lead: <strong id="remarkClientName">— Select from table —</strong>
                    </p>
                    <input type="hidden" id="remarkLeadId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold font-sm">Last Talk / Discussion Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold font-sm">Next Follow-up Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold font-sm">What was discussed? (Remark) <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="4"
                                placeholder="E.g., Client confirmed budget verbally. Requested revised design with wider entrance. Next talk planned after weekend..." required></textarea>
                            <small class="text-muted fs-11 mt-1 d-block">Be specific — this will update the tracker and appear as the latest discussion note.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold font-sm">Urgency Level</label>
                            <select class="form-select">
                                <option value="danger">🔴 Urgent — Must follow up ASAP</option>
                                <option value="warning" selected>🟡 This Week</option>
                                <option value="success">🟢 Scheduled — No rush</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary px-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success px-4 fw-bold shadow"><i class="las la-save me-1"></i> Save Remark & Update Tracker</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function setRemarkTarget(leadId, clientName) {
        document.getElementById('remarkLeadId').value = leadId;
        document.getElementById('remarkClientName').textContent = '#' + leadId + ' — ' + clientName;
    }

    function remarkSaved() {
        $('#addRemarkModal').modal('hide');
        if (typeof bootstrap !== 'undefined' && document.getElementById('liveToast')) {
            var toastEl = document.getElementById('liveToast');
            var msgEl = document.getElementById('toast-msg');
            if (msgEl) msgEl.textContent = 'Remark saved! Follow-up tracker has been updated successfully.';
            new bootstrap.Toast(toastEl).show();
        } else {
            alert('Remark saved! Follow-up tracker updated.');
        }
    }
</script>
@endpush
