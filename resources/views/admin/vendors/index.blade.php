@extends('admin.layouts.app')
@section('title', 'Vendor Directory')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<script src="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css"></script>
<style>
    .vendor-card { transition: all 0.3s ease; }
    .vendor-card:hover { transform: translateY(-3px); }
</style>
@endpush

@section('content')

<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="page-title fw-bold text-dark"><i class="las la-truck-moving text-primary"></i> Vendor Management</h2>
        <p class="text-muted mb-0">Monitor and manage all supply chain vendors and service partners.</p>
    </div>
    <div class="col-auto">
        <div class="d-flex gap-2">
            <button class="btn btn-soft-dark d-flex align-items-center gap-1 shadow-none border" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh list">
                <i class="las la-sync fs-18"></i>
            </button>
            <a href="{{ route('admin.vendors.add') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm px-3 fw-bold" data-bs-toggle="tooltip" title="Register a new company">
                <i class="las la-user-plus fs-18"></i> Add New Vendor
            </a>
        </div>
    </div>
</div>

<div class="row mb-4 g-3 section-fade">
    <div class="col-md-4">
        <div class="card vendor-card border-0 shadow-sm bg-soft-primary p-3 h-100 border-start border-4 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">124</h3>
                    <small class="text-uppercase fw-bold text-primary fs-10" style="letter-spacing: 1px;">Total Enrolled Vendors</small>
                </div>
                <i class="las la-users fs-1 text-primary opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card vendor-card border-0 shadow-sm bg-soft-success p-3 h-100 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">118</h3>
                    <small class="text-uppercase fw-bold text-success fs-10" style="letter-spacing: 1px;">Verified / Active</small>
                </div>
                <i class="las la-check-double fs-1 text-success opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card vendor-card border-0 shadow-sm bg-soft-danger p-3 h-100 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">06</h3>
                    <small class="text-uppercase fw-bold text-danger fs-10" style="letter-spacing: 1px;">Onboarding / Inactive</small>
                </div>
                <i class="las la-clock fs-1 text-danger opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div id="list-view-section" class="section-fade">
    <div class="cms-card border-0 shadow-sm text-start">
        <div class="cms-card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="cms-card-title m-0 fw-bold"><i class="las la-list-alt me-1 text-primary"></i> Master Vendor Directory</h5>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge bg-soft-info text-info border border-info px-3 py-2 fw-bold">Active Database</span>
            </div>
        </div>
        <div class="cms-card-body p-0">
            <div class="table-responsive p-3">
                <table id="vendors-index-table" class="table table-hover mb-0 w-100 align-middle">
                    <thead>
                        <tr class="table-light border-bottom">
                            <th width="5%" class="text-center">S.N.</th>
                            <th width="35%">Vendor / Agency Details</th>
                            <th width="20%">Service Category</th>
                            <th width="15%">Work Status</th>
                            <th width="15%" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $prodVendors = [
                                ['id' => 100, 'name' => 'Suresh Carpenter Works', 'cat' => 'Carpenter', 'person' => 'Suresh Kumar', 'phone' => '+91 98877 66554', 'status' => 'Active'],
                                ['id' => 101, 'name' => 'Modern Fabricators Ltd', 'cat' => 'Fabricator', 'person' => 'Amit Shah', 'phone' => '+91 99887 76655', 'status' => 'Active'],
                                ['id' => 102, 'name' => 'Jai Hind Printers', 'cat' => 'Printer', 'person' => 'Rahul Verma', 'phone' => '+91 88776 65544', 'status' => 'Active'],
                                ['id' => 103, 'name' => 'Bright LED solutions', 'cat' => 'Electrician', 'person' => 'Vikas G.', 'phone' => '+91 77665 54433', 'status' => 'Pending'],
                                ['id' => 104, 'name' => 'Glass & Decor Pvt Ltd', 'cat' => 'Interior', 'person' => 'Sneha R.', 'phone' => '+91 66554 43322', 'status' => 'Active'],
                            ];
                        @endphp
                        @foreach($prodVendors as $index => $v)
                        <tr>
                            <td class="text-center align-middle fw-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark mb-0 fs-14">{{ $v['name'] }}</div>
                                <div class="text-muted fs-11 mt-1">
                                    <span class="me-2"><i class="las la-user-tie text-primary me-1"></i>{{ $v['person'] }}</span>
                                    <span><i class="las la-phone text-success me-1"></i>{{ $v['phone'] }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-soft-primary text-primary border border-primary-subtle px-2 fw-bold">{{ $v['cat'] }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $v['status'] == 'Active' ? 'bg-success' : ($v['status'] == 'Pending' ? 'bg-warning text-dark' : 'bg-danger') }} px-3 py-1 fw-bold shadow-none" style="min-width: 80px;">
                                    {{ $v['status'] }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.vendors.show', ['id' => $v['id']]) }}" class="btn btn-sm btn-soft-info border border-info-subtle" data-bs-toggle="tooltip" title="View Profile"><i class="las la-eye fs-16"></i></a>
                                    <a href="{{ route('admin.vendors.add') }}" class="btn btn-sm btn-soft-primary border border-primary-subtle" data-bs-toggle="tooltip" title="Modify profile"><i class="las la-pen fs-16"></i></a>
                                    <button class="btn btn-sm btn-soft-danger border border-danger-subtle" onclick="deleteVendor({{ $v['id'] }})" data-bs-toggle="tooltip" title="Archive vendor"><i class="las la-trash fs-16"></i></button>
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

<!-- Data Export Scripts -->
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

<script>
    $(document).ready(function() {
        if ($('#vendors-index-table').length) {
            $('#vendors-index-table').DataTable({
                "pageLength": 10,
                "responsive": true,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search vendors directory...",
                    "paginate": { 
                        "previous": "<i class='las la-angle-left'></i>", 
                        "next": "<i class='las la-angle-right'></i>" 
                    }
                },
                "dom": '<"row align-items-center bg-light border-bottom p-2 mx-0"<"col-md-4"l><"col-md-4 text-center"B><"col-md-4"f>>rt<"row align-items-center bg-light border-top p-2 mx-0"<"col-md-6"i><"col-md-6"p>>',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="las la-file-excel me-1 text-success"></i> <span class="fw-bold">Excel</span>',
                        className: 'btn btn-sm btn-white border shadow-sm mx-1',
                        titleAttr: 'Export Directory to Excel'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="las la-file-pdf me-1 text-danger"></i> <span class="fw-bold">PDF</span>',
                        className: 'btn btn-sm btn-white border shadow-sm mx-1',
                        titleAttr: 'Export Directory to PDF'
                    }
                ],
                "initComplete": function() {
                    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-white px-3').css('border-radius', '20px');
                }
            });
        }

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });

    function deleteVendor(id) {
        $('#global-delete-id').val(id);
        $('#globalDeleteModal').modal('show');
    }
</script>
@endpush
