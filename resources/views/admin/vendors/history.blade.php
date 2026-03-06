@extends('admin.layouts.app')
@section('title', 'Purchase Transaction History')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<style>
    .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 0; margin-left: 2px; }
    .dataTables_wrapper .dataTables_filter { margin-bottom: 0; }
    #vendors-history-table { border-collapse: separate; border-spacing: 0; }
    #vendors-history-table thead th { 
        background-color: #f8f9fa; 
        text-transform: uppercase; 
        font-size: 11px; 
        font-weight: 700; 
        color: #4b5563; 
        padding: 12px 15px;
        border-bottom: 1px solid #e5e7eb;
    }
    #vendors-history-table tbody td { 
        padding: 12px 15px; 
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }
    .dataTables_info, .dataTables_paginate { padding: 10px 15px !important; }
    .dataTables_length, .dataTables_filter { padding: 10px 15px !important; }
</style>
@endpush

@section('content')

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="page-title">Purchase History</h2>
        <p class="text-muted mb-0">Complete audit trail of vendor acquisitions and payments.</p>
    </div>
    <div class="col-auto">
        <div class="d-flex gap-2">
            <button class="btn btn-soft-success d-flex align-items-center gap-1 shadow-none" data-bs-toggle="tooltip" title="Download Excel Report">
                <i class="las la-file-export fs-18"></i> Export
            </button>
            <a href="{{ route('admin.vendors.purchase.add') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
                <i class="las la-plus fs-18"></i> New Purchase
            </a>
        </div>
    </div>
</div>

<div class="row mb-4 g-3 section-fade text-start">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-soft-primary p-3 h-100">
            <h3 class="fw-bold mb-0">₹45.30L</h3>
            <small class="text-uppercase fw-bold text-primary fs-10">Total Acquisitions</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-soft-success p-3 h-100">
            <h3 class="fw-bold mb-0">₹8.45L</h3>
            <small class="text-uppercase fw-bold text-success fs-10">Monthly Payout</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-soft-info p-3 h-100">
            <h3 class="fw-bold mb-0">342</h3>
            <small class="text-uppercase fw-bold text-info fs-10">Invoices Logged</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-soft-warning p-3 h-100">
            <h3 class="fw-bold mb-0">24</h3>
            <small class="text-uppercase fw-bold text-warning fs-10">Active Suppliers</small>
        </div>
    </div>
</div>

<div id="list-view-section" class="section-fade">
    <div class="cms-card border-0 shadow-sm">
        <div class="cms-card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="cms-card-title m-0"><i class="las la-history me-1 text-primary"></i> Transaction Ledger</h5>
            <span class="badge bg-soft-primary text-primary border-primary-subtle px-3 py-2">Real-time Data</span>
        </div>
        <div class="cms-card-body p-0">
            <div class="table-responsive">
                <table id="vendors-history-table" class="table table-hover mb-0 w-100 align-middle">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">S.N.</th>
                            <th width="12%">Date</th>
                            <th width="20%">Vendor Identity</th>
                            <th width="20%">Item / Service</th>
                            <th width="10%">Category</th>
                            <th width="13%">Amount (Final)</th>
                            <th width="10%">Status</th>
                            <th width="10%" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $history = [
                                ['id' => 101, 'date' => '2026-02-15', 'date_text' => '15 Feb 2026', 'vendor' => 'Suresh Carpenter Works', 'item' => '50 Plywood Sheets', 'cat' => 'Carpenter', 'amt' => '38350', 'amt_text' => '₹38,350', 'status' => 'Paid', 'mode' => 'UPI'],
                                ['id' => 102, 'date' => '2026-02-12', 'date_text' => '12 Feb 2026', 'vendor' => 'Modern Fabricators Ltd', 'item' => 'Steel Structure', 'cat' => 'Fabricator', 'amt' => '450000', 'amt_text' => '₹4,50,000', 'status' => 'Paid', 'mode' => 'Bank'],
                                ['id' => 103, 'date' => '2026-02-10', 'date_text' => '10 Feb 2026', 'vendor' => 'Jai Hind Printers', 'item' => 'Vinyl Printing 5000sqft', 'cat' => 'Printer', 'amt' => '45200', 'amt_text' => '₹45,200', 'status' => 'Unpaid', 'mode' => 'Cash'],
                                ['id' => 104, 'date' => '2026-02-05', 'date_text' => '05 Feb 2026', 'vendor' => 'Suresh Carpenter Works', 'item' => 'Adhesive & Nails', 'cat' => 'Carpenter', 'amt' => '5400', 'amt_text' => '₹5,400', 'status' => 'Advance', 'mode' => 'UPI'],
                            ];
                        @endphp
                        @foreach($history as $index => $h)
                        <tr>
                            <td class="text-center align-middle fw-bold text-muted">{{ $index + 1 }}</td>
                            <td class="align-middle">
                                <div class="fw-bold text-dark">{{ $h['date_text'] }}</div>
                            </td>
                            <td class="align-middle">
                                <div class="fw-bold text-primary mb-0">{{ $h['vendor'] }}</div>
                                <div class="text-muted fs-10 text-uppercase tracking-wider">ID: VEND-{{ 100 + $index }}</div>
                            </td>
                            <td class="align-middle">
                                <div class="text-dark small fw-bold">{{ $h['item'] }}</div>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-soft-primary text-primary border-primary-subtle px-2">{{ $h['cat'] }}</span>
                            </td>
                            <td class="align-middle" data-sort="{{ $h['amt'] }}">
                                <div class="fw-bold text-dark mb-0">{{ $h['amt_text'] }}</div>
                                <div class="text-muted fs-10">{{ $h['mode'] }} Channel</div>
                            </td>
                            <td class="align-middle">
                                <span class="badge {{ $h['status'] == 'Paid' ? 'bg-success' : ($h['status'] == 'Unpaid' ? 'bg-danger' : 'bg-warning') }} border-0 px-2 py-1 w-100 text-center">{{ $h['status'] }}</span>
                            </td>
                            <td class="text-end pe-4 align-middle">
                                <div class="btn-group shadow-none">
                                    <a href="{{ route('admin.vendors.purchase.show', ['id' => $h['id']]) }}" class="btn btn-sm btn-soft-info border-info-subtle" data-bs-toggle="tooltip" title="Audit Details"><i class="las la-eye"></i></a>
                                    <a href="{{ route('admin.vendors.purchase.edit', ['id' => $h['id']]) }}" class="btn btn-sm btn-soft-primary border-primary-subtle" data-bs-toggle="tooltip" title="Update Entry"><i class="las la-pen"></i></a>
                                    <button class="btn btn-sm btn-soft-danger border-danger-subtle" data-bs-toggle="tooltip" title="Remove Record"><i class="las la-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/admin/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($('#vendors-history-table').length) {
            var table = $('#vendors-history-table').DataTable({
                "pageLength": 10,
                "order": [[1, "desc"]],
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search ledger...",
                    "paginate": { 
                        "previous": "<i class='las la-angle-left'></i>", 
                        "next": "<i class='las la-angle-right'></i>" 
                    }
                },
                "dom": '<"row align-items-center bg-light border-bottom mx-0"<"col-md-4"l><"col-md-4 text-center"B><"col-md-4"f>>rt<"row align-items-center bg-light border-top mx-0"<"col-md-6"i><"col-md-6"p>>',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="las la-file-excel me-1"></i> Excel',
                        className: 'btn btn-sm btn-soft-success border-success-subtle fw-bold mx-1',
                        titleAttr: 'Export Ledger to Excel'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="las la-file-pdf me-1"></i> PDF',
                        className: 'btn btn-sm btn-soft-danger border-danger-subtle fw-bold mx-1',
                        titleAttr: 'Export Ledger to PDF'
                    }
                ]
            });
            
            $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-white').css('border-radius', '4px');
            
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        }
    });
</script>
@endpush
