@extends('admin.layouts.app')
@section('title', 'Team Management')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
<div class="row section-fade mb-4">
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-soft-primary p-3">
            <h4 class="fw-bold mb-0">12</h4>
            <small class="text-uppercase fw-bold text-primary fs-10">Total Staff</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-soft-success p-3">
            <h4 class="fw-bold mb-0">08</h4>
            <small class="text-uppercase fw-bold text-success fs-10">Active Now</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-soft-success p-3">
            <h4 class="fw-bold mb-0">02</h4>
            <small class="text-uppercase fw-bold text-success fs-10">Admin</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-soft-info p-3">
            <h4 class="fw-bold mb-0">04</h4>
            <small class="text-uppercase fw-bold text-info fs-10">Sales</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-soft-warning p-3">
            <h4 class="fw-bold mb-0">02</h4>
            <small class="text-uppercase fw-bold text-warning fs-10">Designers</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-soft-warning p-3">
            <h4 class="fw-bold mb-0">07</h4>
            <small class="text-uppercase fw-bold text-warning fs-10">Operations</small>
        </div>
    </div>
</div>

<!-- List View Section -->
<div class="row section-fade" id="list-view-section">
    <div class="col-lg-12">
        <div class="cms-card">
            <div class="cms-card-header">
                <h4 class="cms-card-title"><i class="las la-users me-1"></i> Team Member Directory</h4>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-soft-dark btn-sm border" onclick="App.reload()">
                        <i class="las la-sync"></i>
                    </button>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-3" onclick="addUser()">
                        <i class="las la-user-plus me-1"></i> Add New Member
                    </button>
                </div>
            </div>
            <div class="cms-card-body p-0">
                <div class="table-responsive">
                    <table id="users-table" class="table table-hover mb-0 w-100 align-middle">
                        <thead>
                            <tr class="table-light">
                                <th width="5%" class="text-center">S.N.</th>
                                <th width="30%">Name / Username</th>
                                <th width="25%">Email Address</th>
                                <th width="15%">Role</th>
                                <th width="10%">Status</th>
                                <th width="15%" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                             @php
                                 $teamMembers = [
                                     ['name' => 'Rahul Sharma', 'user' => 'rahul_admin', 'email' => 'rahul@crm.com', 'role' => 'Admin', 'role_key' => 'admin'],
                                     ['name' => 'Sonia Gandhi', 'user' => 'sonia_sales', 'email' => 'sonia@crm.com', 'role' => 'Sales', 'role_key' => 'sales'],
                                     ['name' => 'Vikram Sharma', 'user' => 'vikram_design', 'email' => 'vikram@crm.com', 'role' => 'Designer', 'role_key' => 'designer'],
                                     ['name' => 'Priya Verma', 'user' => 'priya_acc', 'email' => 'priya@crm.com', 'role' => 'Accounts ', 'role_key' => 'accounts'],
                                     ['name' => 'Anil Singh', 'user' => 'anil_ops', 'email' => 'anil@crm.com', 'role' => 'Operations', 'role_key' => 'operations'],     
                                 ];
                             @endphp
                             @foreach($teamMembers as $index => $user)
                             <tr class="{{ isset($user['disabled']) ? 'bg-soft-secondary opacity-75' : '' }}">
                                 <td class="text-center align-middle fw-bold">{{ $index + 1 }}</td>
                                 <td>
                                     <h6 class="mb-0 fw-bold">{{ $user['name'] }}</h6>
                                     <small class="text-muted">{{ $user['user'] }}</small>
                                 </td>
                                 <td class="align-middle">{{ $user['email'] }}</td>
                                 <td class="align-middle">
                                     <span class="badge {{ str_contains($user['role'], 'Admin') ? 'bg-soft-danger text-danger' : (str_contains($user['role'], 'Sales') ? 'bg-soft-primary text-primary' : (str_contains($user['role'], 'Design') ? 'bg-soft-info text-info' : (str_contains($user['role'], 'Accounts') ? 'bg-soft-warning text-warning' : 'bg-soft-secondary text-secondary'))) }}">
                                         {{ $user['role'] }}
                                     </span>
                                 </td>
                                 <td class="align-middle">
                                     @if(isset($user['disabled']))
                                         <span class="badge bg-danger">Disabled</span>
                                     @else
                                         <span class="badge bg-success">Active</span>
                                     @endif
                                 </td>
                                 <td class="text-end">
                                     <div class="d-flex justify-content-end gap-1">
                                         @php
                                             $dashboardUrl = '#';
                                             if($user['role_key'] == 'admin') $dashboardUrl = route('admin.dashboard');
                                             elseif($user['role_key'] == 'sales') $dashboardUrl = route('sales.dashboard', ['persona' => $user['name']]);
                                             elseif($user['role_key'] == 'designer') $dashboardUrl = route('designer.dashboard', ['persona' => $user['name']]);
                                             elseif($user['role_key'] == 'accounts') $dashboardUrl = route('accounts.dashboard', ['persona' => $user['name']]);
                                             elseif($user['role_key'] == 'operations') $dashboardUrl = route('operations.dashboard', ['persona' => $user['name']]);
                                         @endphp
                                         <a class="btn btn-sm btn-dark fw-bold shadow-sm" href="{{ $dashboardUrl }}" target="_blank" data-bs-toggle="tooltip" title="Switch to {{ $user['role'] }} Portal">
                                             <i class="las la-sign-in-alt fs-6"></i> Login As
                                         </a>
                                         <button class="btn btn-sm btn-soft-primary" onclick="editUser({{ $index + 100 }})">
                                             <i class="las la-pen"></i>
                                         </button>
                                          <button class="btn btn-sm btn-soft-danger border" onclick="deleteUser({{ $index }})">
                                              <i class="las la-trash"></i>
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
    </div>
</div>

<!-- Form View Section -->
<div id="form-view-section" class="d-none section-fade">
    <form id="userForm">
        <div class="row mb-3 align-items-center">
            <div class="col">
                <h3 class="fw-bold m-0" id="form-main-title">Add Team Member</h3>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-light border shadow-sm" onclick="showList()">
                    <i class="las la-arrow-left me-1"></i> Back to List
                </button>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Form Details -->
            <div class="col-lg-8">
                <!-- Account & Contact Card -->
                <div class="cms-card mb-3">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#accountBasic">
                        <h5 class="cms-card-title"><i class="las la-id-card me-1"></i> Account & Contact</h5>
                        <i class="las la-angle-down"></i>
                    </div>
                    <div id="accountBasic" class="collapse show">
                        <div class="cms-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Legal name of the team member">
                                        <span class="input-group-text"><i class="las la-user"></i></span>
                                        <input type="text" class="form-control" name="name" placeholder="e.g. Rahul Sharma">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Unique identifier for system login">
                                        <span class="input-group-text"><i class="las la-at"></i></span>
                                        <input type="text" class="form-control" name="username" placeholder="e.g. rahul_admin">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Official communication email">
                                        <span class="input-group-text"><i class="las la-envelope"></i></span>
                                        <input type="email" class="form-control" name="email" placeholder="e.g. rahul@crm.com">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Mobile Number <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Direct contact number">
                                        <span class="input-group-text"><i class="las la-phone"></i></span>
                                        <input type="text" class="form-control" name="phone" placeholder="e.g. +91 98765 43210">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Permanent Address</label>
                                    <textarea class="form-control" rows="2" placeholder="Full residential address for HR records..." data-bs-toggle="tooltip" title="Current residential address"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial & Bank Details -->
                <div class="cms-card mb-3">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#bankDetails">
                        <h5 class="cms-card-title"><i class="las la-university me-1"></i> Bank / Financial Details</h5>
                        <i class="las la-angle-down"></i>
                    </div>
                    <div id="bankDetails" class="collapse show">
                        <div class="cms-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Bank Name</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Name of the employee's bank">
                                        <span class="input-group-text"><i class="las la-university"></i></span>
                                        <input type="text" class="form-control" placeholder="e.g. HDFC Bank">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Account Number</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Salary account number">
                                        <span class="input-group-text"><i class="las la-credit-card"></i></span>
                                        <input type="text" class="form-control" placeholder="e.g. 50100234567890">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">IFSC Code</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Bank branch identification code">
                                        <span class="input-group-text"><i class="las la-code"></i></span>
                                        <input type="text" class="form-control" placeholder="e.g. HDFC0001234">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">PAN Card Number</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Permanent Account Number for taxation">
                                        <span class="input-group-text"><i class="las la-id-card"></i></span>
                                        <input type="text" class="form-control" placeholder="e.g. ABCDE1234F">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Side: Action Columns -->
            <div class="col-lg-4 sticky-column">
                <!-- Publish Control -->
                <div class="cms-card mb-3">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#publishCard">
                        <h5 class="cms-card-title"><i class="las la-globe me-1 text-primary"></i> PUBLISH</h5>
                        <i class="las la-angle-down"></i>
                    </div>
                    <div id="publishCard" class="collapse show">
                         <div class="header-mid d-flex justify-content-between align-items-center border-bottom p-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="showList()" data-bs-toggle="tooltip" title="Save as unverified draft">Save Draft</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Preview profile summary">Preview</button>
                        </div>
                        <div class="cms-card-body pt-0">

                            <div id="status-display" class="publish-row">
                                <i class="las la-globe"></i> 
                                <span>Status: <strong id="status-text" class="text-success">Active</strong></span>
                                <a href="#" id="edit-status-link" class="ms-auto" data-bs-toggle="tooltip" title="Change member status">Edit</a>
                            </div>
                            <div id="status-edit-box" class="publish-edit-box">
                                <select name="status" class="form-select form-select-sm mb-2" id="status_select">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <div class="mt-2 text-center">
                                    <button type="button" id="ok-status-btn" class="btn btn-sm btn-light border px-2">OK</button>
                                    <a href="#" id="cancel-status-btn" class="ms-2 text-danger small text-decoration-none">Cancel</a>
                                </div>
                            </div>

                            <div class="publish-row">
                                <i class="las la-eye"></i> 
                                <span>Visibility: <strong>Public</strong></span>
                                <a href="#" class="ms-auto" data-bs-toggle="tooltip" title="Change visibility settings">Edit</a>
                            </div>

                            <div id="status-row-3" class="publish-row">
                                <i class="las la-calendar"></i> 
                                <span>Published: <strong id="published-date-text">Immediately</strong></span>
                                <a href="#" class="ms-auto" data-bs-toggle="tooltip" title="Schedule registration date">Edit</a>
                            </div>

                        </div>
                        <div class="card-footer bg-light d-flex justify-content-end p-2 border-top">
                            <button type="button" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" onclick="showList()" data-bs-toggle="tooltip" title="Finalize and save member record">
                                <i class="las la-check-circle me-1"></i> Save Member
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Role Selection -->
                <div class="cms-card mb-3">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#roleCard">
                        <h5 class="cms-card-title"><i class="las la-user-tag me-1 text-info"></i> DEPARTMENT / ROLE</h5>
                        <i class="las la-angle-down"></i>
                    </div>
                    <div id="roleCard" class="collapse show">
                        <div class="cms-card-body p-2">
                             <div class="p-2 bg-light rounded mb-3">
                                <input type="search" class="form-control form-control-sm" placeholder="Search departments..." data-bs-toggle="tooltip" title="Filter roles by name">
                             </div>
                             <div class="role-selection-list ps-1" style="max-height: 250px; overflow-y: auto;">
                                @php $roles = ['Admin', 'Sales', 'Design', 'Accounts', 'Operations']; @endphp
                                @foreach($roles as $role)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="dept_role" id="role_{{ $loop->index }}" {{ $loop->first ? 'checked' : '' }}>
                                    <label class="form-check-label d-flex justify-content-between w-100 fw-medium text-dark" for="role_{{ $loop->index }}">
                                        {{ $role }}
                                        <span class="role-actions opacity-50">
                                            <i class="las la-pen text-primary ms-1 cursor-pointer" data-bs-toggle="tooltip" title="Edit role"></i>
                                            <i class="las la-trash text-danger ms-1 cursor-pointer" data-bs-toggle="tooltip" title="Delete role"></i>
                                        </span>
                                    </label>
                                </div>
                                @endforeach
                             </div>
                              
                        </div>
                    </div>
                </div>

                <!-- Profile Photo -->
                <div class="cms-card">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#photoCard">
                        <h5 class="cms-card-title"><i class="las la-image me-1 text-secondary"></i> Profile Photo</h5>
                        <i class="las la-angle-down"></i>
                    </div>
                    <div id="photoCard" class="collapse show">
                        <div class="cms-card-body text-center p-3">
                             <div class="profile-photo-preview border rounded p-4 mb-2 bg-light">
                                <i class="las la-user-circle fs-60 text-muted"></i>
                                <p class="small text-muted mb-0">No Photo Selected</p>
                             </div>
                             <button type="button" class="btn btn-sm btn-soft-secondary w-100 fw-bold border" data-bs-toggle="tooltip" title="Upload a professional profile picture">Upload Photo</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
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
        // Initialize Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        if ($('#users-table').length) {
            var table = $('#users-table').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Filter team members...",
                    "paginate": { 
                        "previous": "<i class='las la-angle-left'></i>", 
                        "next": "<i class='las la-angle-right'></i>" 
                    }
                },
                "dom": '<"row p-2 align-items-center"<"col-md-4"l><"col-md-4 text-center"B><"col-md-4"f>>rt<"row p-2 bg-light border-top"<"col-md-6"i><"col-md-6"p>>',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="las la-file-excel me-1 text-success"></i> <span class="fw-bold">Excel</span>',
                        className: 'btn btn-sm btn-white border shadow-sm mx-1',
                        titleAttr: 'Export Staff to Excel'
                    }
                ],
                "initComplete": function() {
                    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-white px-3').css('border-radius', '20px');
                }
            });
        }

        // Toggle card collapse icons
        $('.card-header-toggle').on('click', function() {
            var icon = $(this).find('i.las.la-angle-down, i.las.la-angle-up');
            if ($(this).hasClass('collapsed')) {
                icon.removeClass('la-angle-up').addClass('la-angle-down');
            } else {
                icon.removeClass('la-angle-down').addClass('la-angle-up');
            }
        });
    });

    function addUser() {
        $('#form-main-title').text('Register Authorized Member');
        $('#userForm')[0].reset();
        $('#list-view-section').addClass('d-none');
        $('#form-view-section').removeClass('d-none');
    }

    function editUser(id) {
        $('#form-main-title').text('Member Profile Update');
        $('#list-view-section').addClass('d-none');
        $('#form-view-section').removeClass('d-none');
    }

    function showList() {
        $('#form-view-section').addClass('d-none');
        $('#list-view-section').removeClass('d-none');
    }

    function deleteUser(id) {
        $('#global-delete-id').val(id);
        $('#globalDeleteModal').modal('show');
    }
</script>
@endpush
