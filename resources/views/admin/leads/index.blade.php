@extends('admin.layouts.app')

@section('title', 'Master Lead Directory')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<style>
    /* Professional Table Adjustments */
    .table thead th {
        border-bottom: 1px solid var(--bs-border-color) !important;
        vertical-align: middle;
    }
    .table tbody td {
        border-bottom: 1px solid var(--bs-border-color);
        color: var(--bs-body-color);
    }
    
    .status-badge-soft {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        display: inline-block;
        border: 1px solid transparent;
    }

    .search-pill {
        border-radius: 20px;
        padding-left: 15px;
        background-color: var(--bs-tertiary-bg);
        border: 1px solid var(--bs-border-color);
        color: var(--bs-body-color);
    }
    
    .search-pill:focus {
        background-color: var(--bs-body-bg);
        border-color: var(--bs-primary);
        box-shadow: none;
    }

    .action-btn-circle {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .action-btn-circle:hover {
        transform: translateY(-2px);
    }

    /* Standard Statistics Bar */
    .stats-bar {
        background-color: var(--bs-tertiary-bg);
        border-bottom: 1px solid var(--bs-border-color);
    }

    /* Fixed Pagination for Theme Consistency */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0px !important;
        margin-left: 0px !important;
        border: none !important;
    }
    .page-link {
        border-radius: 8px !important;
        margin: 0 3px;
        font-weight: 600;
        font-size: 13px;
        border: 1px solid var(--bs-border-color);
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
    }
    .page-item.active .page-link {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="page-title fw-bold text-body">Master Lead Directory</h2>
        <p class="text-secondary mb-0 fs-14">Import, assign, and monitor leads across all categories and sales teams.</p>
    </div>
    <div class="col-auto">
        <div class="d-flex gap-2">
            <button class="btn btn-soft-success fw-bold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#importExcelModal" title="Upload leads via Excel or CSV file">
                Import Leads
            </button>
            <a href="{{ route('admin.leads.create') }}" class="btn btn-primary fw-bold rounded-pill px-3 shadow-sm text-white" title="Create a new lead manually">
                Add Manual Entry
            </a>
        </div>
    </div>
</div>

<!-- Filters Row -->
<div class="cms-card mb-4 shadow-sm border-0">
    <div class="cms-card-body p-4">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary">Filter Category</label>
                <select class="form-select border-light shadow-none rounded-3 bg-body-tertiary text-body" title="Select category to filter leads">
                    <option value="">All Categories</option>
                    <option>FMCG</option>
                    <option>Entertainment</option>
                    <option>Technology</option>
                    <option>Real Estate</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary">Sales Person</label>
                <select class="form-select border-light shadow-none rounded-3 bg-body-tertiary text-body" title="Filter leads by assigned sales person">
                    <option value="">All Team</option>
                    <option>Rahul J.</option>
                    <option>Amit K.</option>
                    <option>Sonia G.</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-secondary">Quick Status Filter</label>
                <div class="d-flex">
                    <button class="btn btn-outline-primary btn-sm w-100 fw-bold rounded-3 py-2" title="Show leads generated for today only">Today's Leads</button>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-dark w-100 fw-bold rounded-3 shadow-none" title="Apply selected filters to database">Apply Filter</button>
            </div>
        </div>
    </div>
</div>

<div class="cms-card" id="list-view-section">
    <div class="cms-card-header py-3">
        <h5 class="cms-card-title text-body">Lead Pipeline Database</h5>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-sm btn-soft-secondary dropdown-toggle fw-bold rounded-pill px-3" data-bs-toggle="dropdown" title="Perform actions on multiple selected rows">Bulk Action</button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 bg-body">
                    <li><a class="dropdown-item text-body fs-13" href="#" title="Download selected leads as Excel">Export Selected</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger fs-13" href="#" title="Remove selected leads permanently">Delete Selected</a></li>
                </ul>
            </div>
            <button class="btn btn-sm btn-soft-primary border-0 rounded-circle action-btn-circle" onclick="location.reload()" title="Refresh database view">R</button>
        </div>
    </div>
    
    <div class="cms-card-body p-0">
        {{-- Table Statistics Bar --}}
        <div class="px-4 py-3 stats-bar d-flex justify-content-between align-items-center">
            <div class="d-flex gap-4">
                <div>
                    <small class="text-secondary fs-10 fw-bold text-uppercase d-block mb-1">Total Pipeline</small>
                    <h6 class="mb-0 fw-bold text-body">₹ 4.2Cr</h6>
                </div>
                <div class="vr opacity-25"></div>
                <div>
                    <small class="text-secondary fs-10 fw-bold text-uppercase d-block mb-1">Conversion Ratio</small>
                    <h6 class="mb-0 fw-bold text-success">22%</h6>
                </div>
                <div class="vr opacity-25"></div>
                <div>
                    <small class="text-secondary fs-10 fw-bold text-uppercase d-block mb-1">Critical Priority</small>
                    <h6 class="mb-0 fw-bold text-danger">08 Leads</h6>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="leads-table" class="table table-hover align-middle mb-0 fs-13">
                <thead>
                    <tr>
                        <th class="ps-4" width="60">S.N.</th>
                        <th>Client / Exhibition</th>
                        <th>Category</th>
                        <th>Sales Team</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $leads = [
                            ['id' => '2041', 'client' => 'Samsung India', 'event' => 'Tech Expo 2026', 'cat' => 'Technology', 'member' => 'Rahul Sharma', 'status' => 'Design Pending', 'color' => '#8b5cf6', 'time' => 'Today'],
                            ['id' => '2042', 'client' => 'Nestle Ltd', 'event' => 'FMCG Summit 2026', 'cat' => 'FMCG', 'member' => 'Sonia Gandhi', 'status' => 'Quotation Prepared', 'color' => '#059669', 'time' => 'Yesterday'],
                            ['id' => '2043', 'client' => 'Tesla Motors', 'event' => 'Auto Expo 2026', 'cat' => 'Automotive', 'member' => 'Rajesh Kumar', 'status' => 'Follow-up Missed', 'color' => '#ef4444', 'time' => '2 days ago'],
                            ['id' => '2044', 'client' => 'Red Bull India', 'event' => 'Music Festival', 'cat' => 'Entertainment', 'member' => 'Kavita Reddy', 'status' => 'New Lead', 'color' => '#0ea5e9', 'time' => 'Today'],
                            ['id' => '2045', 'client' => 'DLF Group', 'event' => 'Real Estate Summit', 'cat' => 'Real Estate', 'member' => 'Rahul Sharma', 'status' => 'PI Shared', 'color' => '#0d9488', 'time' => '3 days ago'],
                            ['id' => '2046', 'client' => 'LG Electronics', 'event' => 'Tech Park Meet', 'cat' => 'Technology', 'member' => 'Amit K.', 'status' => 'Work in Process', 'color' => '#2563eb', 'time' => '5 days ago'],
                            ['id' => '2047', 'client' => 'PepsiCo India', 'event' => 'FMCG Expo', 'cat' => 'FMCG', 'member' => 'Sonia G.', 'status' => 'Design Shared', 'color' => '#0891b2', 'time' => '1 day ago'],
                            ['id' => '2048', 'client' => 'Tata Motors', 'event' => 'EV Summit', 'cat' => 'Automotive', 'member' => 'Rahul J.', 'status' => 'Modification Required', 'color' => '#f59e0b', 'time' => 'Today'],
                            ['id' => '2049', 'client' => 'Amazon India', 'event' => 'Cloud Meet', 'cat' => 'Technology', 'member' => 'Amit K.', 'status' => 'Quotation Pending', 'color' => '#10b981', 'time' => 'Yesterday'],
                            ['id' => '2050', 'client' => 'HUL Ltd', 'event' => 'Retail Fair', 'cat' => 'FMCG', 'member' => 'Sonia G.', 'status' => 'Project Completed', 'color' => '#16a34a', 'time' => '10 days ago'],
                            ['id' => '2051', 'client' => 'Sony India', 'event' => 'Audio Meet', 'cat' => 'Technology', 'member' => 'Rahul J.', 'status' => 'Budget Issue', 'color' => '#ef4444', 'time' => '2 days ago'],
                            ['id' => '2052', 'client' => 'Maruti Suzuki', 'event' => 'Auto Show', 'cat' => 'Automotive', 'member' => 'Rajesh K.', 'status' => 'PI Pending', 'color' => '#14b8a6', 'time' => '4 days ago'],
                        ];
                    @endphp
                    @foreach($leads as $index => $lead)
                    <tr>
                        <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                        <td>
                            <div>
                                <h6 class="mb-0 fw-bold text-body fs-14">{{ $lead['client'] }}</h6>
                                <small class="text-secondary">{{ $lead['event'] }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge border py-1 px-2 fw-medium text-body bg-body-tertiary">
                                {{ $lead['cat'] }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-body">{{ $lead['member'] }}</div>
                            <small class="text-secondary fs-11">Senior Executive</small>
                        </td>
                        <td>
                            <span class="status-badge-soft" style="background-color: {{ $lead['color'] }}1a; color: {{ $lead['color'] }}; border-color: {{ $lead['color'] }}33;">
                                {{ $lead['status'] }}
                            </span>
                            <div class="mt-1 fs-10 text-secondary">{{ $lead['time'] }}</div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.leads.show', ['id' => $lead['id']]) }}" class="btn btn-sm btn-soft-info action-btn-circle" data-bs-toggle="tooltip" title="View">V</a>
                                <a href="{{ route('admin.leads.edit', ['id' => $lead['id']]) }}" class="btn btn-sm btn-soft-primary action-btn-circle" data-bs-toggle="tooltip" title="Edit">E</a>
                                <button class="btn btn-sm btn-soft-danger action-btn-circle" onclick="deleteLead({{ $lead['id'] }})" data-bs-toggle="tooltip" title="Delete">D</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Import Excel Modal -->
<div class="modal fade" id="importExcelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 bg-body">
            <div class="modal-header bg-success text-white py-3 border-0">
                <h5 class="modal-title fw-bold">Bulk Import Client Data</h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="importExcelForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-body">Lead Category / Source <span class="text-danger">*</span></label>
                        <select class="form-select border-0 shadow-none bg-body-tertiary text-body" required>
                            <option value="">-- Choose Category --</option>
                            <option>FMCG</option>
                            <option>Entertainment</option>
                            <option>Technology</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-body">Select Excel File (.xlsx, .csv)</label>
                        <div class="border-2 border-dashed rounded-3 p-4 text-center bg-body-tertiary">
                            <!-- Icon Removed -->
                            <input type="file" class="form-control bg-transparent border-0 shadow-none text-center" accept=".xlsx, .csv" required>
                            <p class="text-secondary fs-12 mt-2 mb-0">Drag & drop or click to browse</p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="#" class="text-success text-decoration-none fw-bold fs-13">Download Template</a>
                        <span class="fs-12 text-secondary">Max size: 10MB</span>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 p-3 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold shadow-none" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="importExcelForm" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">Start Importing</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/admin/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/dataTables.bootstrap5.min.js') }}"></script>

<!-- Data Export Scripts -->
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

<script>
    $(document).ready(function() {
        if ($('#leads-table').length) {
            $('#leads-table').DataTable({
                "pageLength": 10,
                "ordering": true,
                "info": true,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search Client, Expo, Status...",
                    "paginate": { 
                        "previous": "Prev", 
                        "next": "Next" 
                    }
                },
                "dom": '<"row align-items-center bg-transparent mx-0 py-3 px-2 border-bottom border-theme"<"col-md-6"B><"col-md-6"f>>rt<"row align-items-center bg-transparent mx-0 p-2 border-top border-theme"<"col-md-6"i><"col-md-6"p>>',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: 'Export to Excel',
                        className: 'btn btn-sm btn-white border fw-bold px-3 rounded-pill text-success shadow-none',
                        titleAttr: 'Download as Excel'
                    }
                ],
                "initComplete": function() {
                    $('.dataTables_filter input').addClass('form-control form-control-sm search-pill').css('width', '280px');
                    $('.dt-buttons').addClass('text-md-start text-center');
                }
            });
        }
    });

    function deleteLead(id) {
        if(confirm('Are you sure you want to delete this lead?')) {
            toastr.success('Lead deleted successfully');
        }
    }
</script>
@endpush



