@extends('pages.layouts.app')
@section('title', 'Designer Studio Queue')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<style>
    .brief-content { background:var(--bs-body-tertiary); border-left: 4px solid var(--bs-primary); padding:15px; border-radius: 8px; }
    .badge-timer { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 700; background: var(--bs-dark); color: #fff; padding: 6px 12px; border-radius: 20px; }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0 text-purple" style="color:#6f42c1"><i class="las la-pencil-ruler"></i> Design Studio Projects</h4>
            <p class="text-muted mb-0 fs-13">View detailed briefs, manage revisions, and upload HQ 3D renders.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-danger rounded-pill px-3 py-2 fs-14 shadow-sm"><i class="las la-exclamation-circle text-white"></i> 4 Critical Deadlines Today</span>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 border-top border-4 border-purple" style="border-top-color: #6f42c1 !important;">
            <div class="card-body p-0">
                <ul class="nav nav-pills nav-justified bg-body-tertiary border rounded-3 p-2" id="designTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold rounded-3" id="active-tab" data-bs-toggle="pill" data-bs-target="#active-designs" title="View new design projects"><i class="las la-plus-circle me-1"></i> Fresh Design Task (5)</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold rounded-3" id="mod-tab" data-bs-toggle="pill" data-bs-target="#mod-queue" title="View designs that need corrections"><i class="las la-tools me-1"></i> Modification Queue (4)</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold rounded-3" id="complete-tab" data-bs-toggle="pill" data-bs-target="#completed-list" title="Archive of finished design projects"><i class="las la-check-double me-1"></i> Completed Designs (12)</button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="tab-content" id="designTabsContent">
    <!-- Active Assignments Tab -->
    <div class="tab-pane fade show active" id="active-designs">
        <div class="row">
            <!-- NEW ASSIGNMENTS SECTION -->
            <div class="col-lg-12">
        <div class="card shadow-sm border-0 border-top border-4" style="border-top-color: #6f42c1 !important;">
            <div class="card-header bg-white border-bottom-0 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-body"><i class="las la-drafting-compass text-primary"></i> Fresh Design Queue <span class="badge bg-primary ms-2 rounded-pill">5 Pending</span></h5>
                <div class="input-group input-group-sm w-25">
                    <span class="input-group-text bg-body-tertiary border-0"><i class="las la-search text-muted"></i></span>
                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none" placeholder="Search brief..." title="Search through design history">
                </div>
            </div>
            <div class="card-body">
                <div class="accordion" id="projectAccordion">
                    
                    @php
                        $new_assigns = [
                            ['id'=>1, 'client'=>'Samsung Automation', 'expo'=>'Tech Expo 2026', 'size'=>'30x20m', 'open'=>'3 Sides', 'budget'=>'₹ 22.5L', 'brief'=>'Need futuristic design. Include 3 meeting rooms and a giant LED wall on the left side facing the entrance.', 'deadline'=>'Today, 4:00 PM', 'sales'=>'Rahul Sharma'],
                            ['id'=>2, 'client'=>'Infosys', 'expo'=>'IT Summit Bangalore', 'size'=>'15x15m', 'open'=>'2 Sides', 'budget'=>'₹ 11.0L', 'brief'=>'Corporate standard. Blue and white theme strictly. Follow brand guidelines attached.', 'deadline'=>'Tomorrow, 11:00 AM', 'sales'=>'Sonia G.'],
                            ['id'=>3, 'client'=>'Sun Pharma', 'expo'=>'Pharma Meet India', 'size'=>'10x10m', 'open'=>'1 Side', 'budget'=>'₹ 6.5L', 'brief'=>'Clinical look. Lots of white lighting. Small pantry and reception desk in front.', 'deadline'=>'24 Feb 2026', 'sales'=>'Amit K.'],
                            ['id'=>4, 'client'=>'Wipro', 'expo'=>'Global Tech Meet', 'size'=>'20x10m', 'open'=>'4 Sides (Island)', 'budget'=>'₹ 15.0L', 'brief'=>'Open concept. Trees and greenery element required. No enclosed rooms.', 'deadline'=>'25 Feb 2026', 'sales'=>'Rohan S.'],
                            ['id'=>5, 'client'=>'Tesla Motors', 'expo'=>'Auto Expo 2026', 'size'=>'25x25m', 'open'=>'4 Sides', 'budget'=>'₹ 45.0L', 'brief'=>'Minimalist, white, electric charging point mockup.', 'deadline'=>'Today, 6:00 PM', 'sales'=>'Rajesh Kumar'],
                            ['id'=>6, 'client'=>'Red Bull India', 'expo'=>'Music Festival', 'size'=>'15x10m', 'open'=>'3 Sides', 'budget'=>'₹ 18.2L', 'brief'=>'High energy, sporty. DJ Booth mandatory.', 'deadline'=>'Tomorrow, 1:00 PM', 'sales'=>'Kavita Reddy'],
                            ['id'=>7, 'client'=>'DLF Group', 'expo'=>'Real Estate Meet', 'size'=>'12x12m', 'open'=>'2 Sides', 'budget'=>'₹ 12.0L', 'brief'=>'Real estate display gallery. 3D model table center.', 'deadline'=>'26 Feb 2026', 'sales'=>'Rahul Sharma'],
                            ['id'=>8, 'client'=>'Apple Inc.', 'expo'=>'Developer Launch', 'size'=>'20x20m', 'open'=>'4 Sides', 'budget'=>'₹ 45.0L', 'brief'=>'Global retail look. Oak wood finishes.', 'deadline'=>'Today, 5:30 PM', 'sales'=>'Sonia Gandhi'],
                            ['id'=>9, 'client'=>'Sony Pictures', 'expo'=>'Cinema Fair', 'size'=>'18x12m', 'open'=>'3 Sides', 'budget'=>'₹ 20.0L', 'brief'=>'Cinema vibe. Giant poster wall.', 'deadline'=>'Today, 4:45 PM', 'sales'=>'Kavita Reddy'],
                            ['id'=>10, 'client'=>'BMW India', 'expo'=>'Luxury Auto Show', 'size'=>'22x15m', 'open'=>'2 Sides', 'budget'=>'₹ 35.0L', 'brief'=>'Car deck on platform view.', 'deadline'=>'Tomorrow, 10:00 AM', 'sales'=>'Rahul Sharma'],
                        ];
                    @endphp

                    @foreach($new_assigns as $n)
                    <div class="accordion-item mb-3 border rounded shadow-sm">
                        <h2 class="accordion-header" id="heading{{ $n['id'] }}">
                            <button class="accordion-button {{ $n['id'] != 1 ? 'collapsed' : '' }} bg-white fw-bold p-3" type="button" data-bs-toggle="collapse" data-bs-target="#col{{ $n['id'] }}">
                                <div class="d-flex justify-content-between w-100 pe-3 text-dark">
                                    <div>
                                        <span class="text-purple fw-bold">{{ $n['expo'] }}</span>
                                        <span class="mx-2">|</span>
                                        <span>{{ $n['client'] }}</span>
                                    </div>
                                    <span class="badge-timer"><i class="las la-stopwatch"></i> {{ $n['deadline'] }}</span>
                                </div>
                            </button>
                        </h2>
                        <div id="col{{ $n['id'] }}" class="accordion-collapse collapse {{ $n['id'] == 1 ? 'show' : '' }}" data-bs-parent="#projectAccordion">
                            <div class="accordion-body bg-light">
                                <div class="row border-bottom pb-3 mb-3">
                                    <div class="col-md-3 border-end">
                                        <div class="fs-12 text-muted fw-bold text-uppercase">Stall Size</div>
                                        <div class="fs-14 fw-bold text-dark">{{ $n['size'] }}</div>
                                    </div>
                                    <div class="col-md-3 border-end">
                                        <div class="fs-12 text-muted fw-bold text-uppercase">Sides Open</div>
                                        <div class="fs-14 fw-bold text-dark">{{ $n['open'] }}</div>
                                    </div>
                                    <div class="col-md-3 border-end">
                                        <div class="fs-12 text-muted fw-bold text-uppercase">Est. Budget</div>
                                        <div class="fs-14 fw-bold text-{{ $n['id'] == 2 ? 'muted' : 'success' }}">
                                            @if($n['id'] == 2)
                                                <i class="las la-eye-slash" title="Hidden by Sales"></i> Hidden by Sales
                                            @else
                                                {{ $n['budget'] }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="fs-12 text-muted fw-bold text-uppercase">Salesperson</div>
                                        <div class="fs-14 fw-bold text-dark"><i class="las la-user-tie text-primary"></i> {{ $n['sales'] }}</div>
                                    </div>
                                </div>
                                
                                <!-- Sales Exact Free-Text Description -->
                                <div class="brief-content mb-3 shadow-sm">
                                    <h6 class="fw-bold fs-13 text-uppercase text-dark mb-2"><i class="las la-comment-dots text-purple"></i> Detailed Design Briefing</h6>
                                    <p class="mb-0 text-dark fs-14">{{ $n['brief'] }}</p>
                                </div>
                                

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button class="btn btn-sm btn-soft-primary fw-bold rounded-pill px-4 me-md-2" onclick="startDesign(this)" data-bs-toggle="tooltip" title="Mark this project as started and begin time tracking">
                                        <i class="las la-play-circle me-1"></i> Start Production
                                    </button>
                                    <button class="btn btn-primary shadow-sm fw-bold px-4 text-white btn-upload-v1 d-none rounded-pill" data-bs-toggle="modal" data-bs-target="#uploadDesignModal" onclick="$('#ud_client').text('{{$n['client']}}')" data-bs-toggle="tooltip" title="Submit your first official render for this project">
                                        <i class="las la-cloud-upload-alt fs-5 align-middle me-1"></i> Upload V1 Render
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
        </div>
    </div>

    <!-- Modification Queue Tab -->
    <div class="tab-pane fade" id="mod-queue">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0 border-top border-4 border-warning">
                    <div class="card-header bg-white pb-3 pt-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="las la-tools text-warning me-1"></i> Modification Queue 
                            <span class="ms-2 badge bg-soft-warning text-dark border border-warning fs-12">Action Required</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light fs-12 text-uppercase fw-bold text-muted">
                                    <tr>
                                        <th class="ps-4">Client / Project</th>
                                        <th>Revision Level</th>
                                        <th>Total Mods Done</th>
                                        <th>Last Correction Note</th>
                                        <th>Deadline</th>
                                        <th class="text-end pe-4">Manage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $mod_assigns = [
                                            ['id'=>1, 'client'=>'Nestle India', 'version'=>'V3 Req', 'count'=>2, 'brief'=>'Client rejected the blue color logic. Wants it completely red. Also make logo 10% bigger.', 'date'=>'Today, 4:00 PM'],
                                            ['id'=>2, 'client'=>'Hero MotoCorp', 'version'=>'V2 Req', 'count'=>1, 'brief'=>'Needs 2 more podiums for upcoming scooter launch. Move reception to corner.', 'date'=>'Today, 6:30 PM'],
                                            ['id'=>3, 'client'=>'LG Electronics', 'version'=>'V2 Req', 'count'=>1, 'brief'=>'Sales says price too high. Remove suspended roof lighting to save cost.', 'date'=>'Tomorrow'],
                                            ['id'=>4, 'client'=>'KPMG Consulting', 'version'=>'V4 Req', 'count'=>3, 'brief'=>'Colors are still wrong according to their brand guidelines. Please fix hex codes.', 'date'=>'25 Feb']
                                        ];
                                    @endphp
                                    @foreach($mod_assigns as $m)
                                    <tr>
                                        <td class="ps-4">
                                            <h6 class="mb-0 fw-bold">{{ $m['client'] }}</h6>
                                            <small class="text-muted">ID: PROJ-{{ 100 + $m['id'] }}</small>
                                        </td>
                                        <td><span class="badge bg-soft-warning text-dark border border-warning">V-{{ $m['count'] + 1 }} Needed</span></td>
                                        <td><div class="fw-bold text-primary">{{ $m['count'] }} Iterations</div></td>
                                        <td>
                                            <div class="fs-12 text-dark bg-soft-light p-2 rounded border border-dashed text-truncate" style="max-width:300px;" title="{{ $m['brief'] }}">
                                                <i class="las la-comment-alt text-warning"></i> {{ $m['brief'] }}
                                            </div>
                                        </td>
                                        <td><span class="text-danger fw-bold"><i class="las la-clock"></i> {{ $m['date'] }}</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-dark fw-bold shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#uploadModificationModal" onclick="$('#um_client').text('{{$m['client']}}')" data-bs-toggle="tooltip" title="Submit the corrected files as per revision notes">
                                                <i class="las la-upload me-1"></i> Upload Fixes
                                            </button>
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
    </div>

    <!-- Completed Designs Tab -->
    <div class="tab-pane fade" id="completed-list">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0 border-top border-4 border-success">
                    <div class="card-header bg-white pb-3 pt-3 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark"><i class="las la-check-circle text-success me-1"></i> Completed & Handed Over to Sales</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light fs-12 text-uppercase fw-bold text-muted">
                                    <tr>
                                        <th class="ps-4">Client</th>
                                        <th>Final Version</th>
                                        <th>Modifications</th>
                                        <th>Time Invested</th>
                                        <th>Submission Date</th>
                                        <th class="text-end pe-4">Files</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $completed = [
                                            ['client'=>'Sony India', 'ver'=>'V2 (Final)', 'mods'=>1, 'time'=>'8 Hours', 'date'=>'21 Feb 2026'],
                                            ['client'=>'Tata Motors', 'ver'=>'V1 (Direct)', 'mods'=>0, 'time'=>'14 Hours', 'date'=>'20 Feb 2026'],
                                            ['client'=>'Adidas', 'ver'=>'V4 (Final)', 'mods'=>3, 'time'=>'22 Hours', 'date'=>'18 Feb 2026']
                                        ];
                                    @endphp
                                    @foreach($completed as $c)
                                    <tr>
                                        <td class="ps-4">
                                            <h6 class="mb-0 fw-bold">{{ $c['client'] }}</h6>
                                        </td>
                                        <td><span class="badge bg-success">{{ $c['ver'] }}</span></td>
                                        <td><span class="fw-bold">{{ $c['mods'] }} Mods</span></td>
                                        <td>{{ $c['time'] }}</td>
                                        <td>{{ $c['date'] }}</td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-soft-primary rounded-circle action-btn-circle" data-bs-toggle="tooltip" title="Download all submission files as ZIP archive"><i class="las la-download"></i></button>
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
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Upload New Design Modal V1 -->
<div class="modal fade" id="uploadDesignModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0" style="background:#fff;">
                <h5 class="modal-title fw-bold text-purple" style="color:#6f42c1"><i class="las la-cloud-upload-alt"></i> Submit Version 1 Render: <span id="ud_client" class="text-dark"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-white pt-4">
                <form id="v1Form">
                    <div class="alert alert-info border-info fs-13 mb-4">
                        <i class="las la-bell fs-5 align-middle"></i> This will alert the assigned Sales rep that <strong>V1 is Ready for Client Review</strong>.
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-12 mb-2">
                            <label class="form-label fw-bold">Upload High-Res 3D Renders (Max 5 files) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control border-dark py-3 pointer" accept="image/jpeg,image/png,.pdf" multiple required>
                            <div class="form-text fs-12">Submit clear multi-angle views and 1 top-down layout plan.</div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Time Spent on V1 (Hours tracking)</label>
                            <div class="input-group">
                                <input type="number" class="form-control bg-light" placeholder="e.g. 5">
                                <span class="input-group-text">Hours</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Software Primary Output</label>
                            <select class="form-select bg-light">
                                <option>3DS Max + Vray</option>
                                <option>Sketchup + Enscape</option>
                                <option>Blender</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Designer Notes for Sales <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="3" placeholder="Explain your design logic, material choices used in the render, or why you couldn't fit certain elements from the brief..." required></textarea>
                            <div class="form-text text-muted fs-12">Sales relies on your notes to "sell" the design concept to the client.</div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-top p-3 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="v1Form" class="btn btn-purple px-5 fw-bold text-white shadow" style="background:#6f42c1">Push to Sales Rep</button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modification Modal V2/V3 -->
<div class="modal fade" id="uploadModificationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning pb-3 border-0">
                <h5 class="modal-title fw-bold text-dark"><i class="las la-tools"></i> Overwrite/Upload New Revision: <span id="um_client" class="text-danger"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-white pt-4">
                <form id="modForm">
                    <div class="alert alert-warning border-warning border-dashed fs-13 mb-4 text-dark">
                        <i class="las la-exclamation-triangle fs-5 align-middle"></i> Ensure you have thoroughly addressed the sales comments. Submitting this clears the modification warning block for Sales.
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-12 mb-2">
                            <label class="form-label fw-bold text-dark">Upload Revised Files (V2/V3+) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control border-warning bg-light py-2" accept="image/*,.pdf" multiple required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark">Revision Completion Remarks <span class="text-danger">*</span></label>
                            <textarea class="form-control border-dark shadow-sm" rows="3" placeholder="List exactly what was fixed. e.g. 1. Arch color made Red. 2. Halogens removed..." required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark fs-12 text-uppercase">Hours Spent on Fixes</label>
                            <input type="number" class="form-control bg-light" placeholder="Track revision time">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-top p-3 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancel Fixes</button>
                <button type="submit" form="modForm" class="btn btn-dark px-5 fw-bold shadow">Save & Submit fixes</button>
            </div>
        </div>
    </div>
</div>

<!-- Global Simple Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white border-0 bg-success" role="alert" aria-live="assertive" aria-atomic="true">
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

    function startDesign(btn) {
        $(btn).addClass('d-none');
        $(btn).siblings('.btn-upload-v1').removeClass('d-none');
        triggerToast("Project moved to 'In-Production'. Time tracking started.");
    }

    // Modal Form Handlers
    $('#v1Form').on('submit', function(e) {
        e.preventDefault();
        triggerToast('V1 Renders uploaded. Task moved to completed list.');
        $('#uploadDesignModal').modal('hide');
    });

    $('#modForm').on('submit', function(e) {
        e.preventDefault();
        triggerToast('Revision fixed and uploaded. Modification flag cleared.');
        $('#uploadModificationModal').modal('hide');
    });
</script>
@endpush
