@extends('pages.layouts.app')
@section('title', 'Advanced Lead Management - Sales')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<style>
    /* ===== STATUS PIPELINE CARDS ===== */
    .pipeline-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        padding-bottom: 12px;
    }

    .status-card {
        border-radius: 12px;
        padding: 14px 16px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.22s ease;
        position: relative;
        overflow: hidden;
        background: var(--bs-body-bg);
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }
    .status-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 4px;
        border-radius: 12px 12px 0 0;
        background: var(--sc-color);
    }
    .status-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.13);
        border-color: var(--sc-color);
    }
    .status-card.active {
        border-color: var(--sc-color);
        background: color-mix(in srgb, var(--sc-color) 10%, var(--bs-body-bg));
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    .status-card .sc-count {
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
        color: var(--sc-color);
    }
    .status-card .sc-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--bs-secondary-color, #6c757d);
        margin-top: 4px;
        line-height: 1.3;
    }
    .status-card .sc-icon {
        position: absolute;
        bottom: 8px; right: 10px;
        font-size: 26px;
        opacity: 0.08;
        color: var(--sc-color);
    }

    /* ===== LEADS PANEL ===== */
    #leadsPanel { display: none; }
    #leadsPanel.show { display: block; }
    .panel-status-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 20px;
        border: 2px solid;
    }
</style>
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
@endphp

{{-- PAGE HEADER --}}
<div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0"><i class="las la-bullseye text-primary me-1"></i> My Lead Pipeline</h4>
            <p class="text-muted mb-0 fs-13 mt-1">Click any status card to view leads. Track every lead from assignment to project completion.</p>
        </div>
        <a href="{{ route('sales.followups') }}" class="btn btn-outline-success fw-bold shadow-sm px-3">
            <i class="las la-calendar-check me-1"></i> Follow-up Tracker
        </a>
    </div>
</div>

{{-- STATUS PIPELINE CARDS --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="pipeline-grid">
            @foreach($pipeline as $p)
            <a href="{{ route('sales.leads.list', $p['key']) }}" class="status-card {{ $p['key'] === 'all' ? 'active' : '' }} text-decoration-none"
                 style="--sc-color: {{ $p['color'] }}; display: block;"
                 id="card_{{ $p['key'] }}" title="Click to view {{ $p['label'] }}">
                <div class="sc-count" style="color: inherit;">{{ $p['count'] }}</div>
                <div class="sc-label" style="color: inherit;">{{ $p['label'] }}</div>
                <i class="{{ $p['icon'] }} sc-icon" style="color: inherit;"></i>
            </a>
            @endforeach
        </div>
    </div>
</div>

@endsection
