@extends('pages.layouts.app')
@section('title', 'Vendor Site Works')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/dataTables.bootstrap5.min.css') }}">
<style>
    .vendor-theme { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white;}
    .border-vendor { border-color: #4f46e5 !important; }
    .text-vendor { color: #4f46e5 !important; }
    .job-card { border-radius: 12px; border: 1px solid #e5e7eb; overflow: hidden; transition: all 0.2s ease;}
    .job-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);}
    .job-header { background: #f9fafb; padding: 15px; border-bottom: 1px solid #e5e7eb; }
    .job-body { padding: 15px; background: white;}
    .job-footer { padding: 12px 15px; background: #f9fafb; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;}
</style>
@endpush

@section('content')
<div class="row mb-4 bg-white p-3 rounded mx-1 shadow-sm border-start border-4 border-vendor">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-vendor"><i class="las la-tools"></i> Assigned Site Assignments & Job Cards</h4>
            <p class="text-muted mb-0 fs-13">View detailed blueprints, target deadlines, and upload your site execution pictures for CRM approval.</p>
        </div>
        <div class="text-end">
            <h6 class="text-muted mb-1 fs-12 text-uppercase fw-bold">Live Execution Work</h6>
            <h3 class="fw-bold mb-0 text-dark">2 <span class="fs-12 fw-normal text-muted">cards active</span></h3>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">

    <!-- Job Card 1 - URGENT -->
    <div class="col-lg-6">
        <div class="job-card shadow-sm border-0 h-100 border-top border-4 border-danger">
            <div class="job-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="bg-soft-danger text-danger p-2 rounded fs-4 me-3"><i class="las la-hammer"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark fs-15">Retail India Expo <span class="badge bg-light text-dark border ms-2">Stall B-14</span></h6>
                        <span class="fs-12 text-muted fw-bold">Client: Reliance Retail</span>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-danger shadow-sm fs-11 px-3 py-2 text-uppercase"><i class="las la-clock"></i> Deadline: TOMORROW 10AM</span>
                </div>
            </div>
            
            <div class="job-body">
                <h6 class="fw-bold text-dark fs-13 text-uppercase border-bottom pb-2 mb-3">Scope of Work Assigned (<span class="text-vendor">Ravi Woodworks</span>)</h6>
                <div class="mb-3 p-3 bg-light rounded text-dark fs-14 border border-dashed">
                    Fabrication of 4x Discussion Podiums as per shared design document. Must use 18mm commercial ply with high gloss PU polish (White). 
                </div>
                
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">CRM Operational Manager</label>
                        <span class="fw-bold text-dark fs-13"><i class="las la-user-tie text-vendor"></i> Suraj K. (+91 99128...)</span>
                    </div>
                    <div class="col-6">
                        <label class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Status</label>
                        <span class="fw-bold text-danger fs-13"><i class="las la-exclamation-triangle"></i> Execution Ongoing</span>
                    </div>
                </div>

                <div class="d-flex gap-2 mb-2">
                    <button class="btn btn-sm btn-outline-dark fw-bold px-3"><i class="las la-ruler-combined"></i> View Blueprint (PDF)</button>
                    <button class="btn btn-sm btn-outline-dark fw-bold px-3"><i class="las la-image"></i> 3D Render</button>
                </div>
            </div>

            <div class="job-footer">
                <span class="fs-12 text-muted fw-bold">Assigned: 2 Days ago</span>
                <button class="btn btn-sm vendor-theme text-white fw-bold shadow px-4" data-bs-toggle="modal" data-bs-target="#updateProofModal" onclick="$('#uJob').text('Reliance Retail - Podiums')"><i class="las la-camera fs-5 align-middle"></i> Upload Completion Photos</button>
            </div>
        </div>
    </div>

    <!-- Job Card 2 - Standard -->
    <div class="col-lg-6">
        <div class="job-card shadow-sm border-0 h-100 border-top border-4 border-vendor">
            <div class="job-header d-flex justify-content-between align-items-center bg-white">
                <div class="d-flex align-items-center">
                    <div class="bg-soft-vendor text-vendor p-2 rounded fs-4 me-3"><i class="las la-border-style"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark fs-15">Tech Expo 2026 <span class="badge bg-light text-dark border ms-2">Stall D-42</span></h6>
                        <span class="fs-12 text-muted fw-bold">Client: Samsung Automation</span>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge text-dark bg-light border-dark border shadow-sm fs-11 px-3 py-2 text-uppercase"><i class="las la-calendar-check"></i> Due in 4 Days</span>
                </div>
            </div>
            
            <div class="job-body">
                <h6 class="fw-bold text-dark fs-13 text-uppercase border-bottom pb-2 mb-3">Scope of Work Assigned (<span class="text-vendor">Ravi Woodworks</span>)</h6>
                <div class="mb-3 p-3 bg-light rounded text-dark fs-14 border border-dashed">
                    Fabrication of Main Platform Base structure (40ft x 20ft area). Supply and installation of standard blue carpeting. Do not drop carpet until painter finishes walls.
                </div>
                
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">CRM Operational Manager</label>
                        <span class="fw-bold text-dark fs-13"><i class="las la-user-tie text-vendor"></i> Deepak S. (+91 91321...)</span>
                    </div>
                    <div class="col-6">
                        <label class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Status</label>
                        <span class="fw-bold text-primary fs-13"><i class="las la-spinner"></i> Factory Work Started</span>
                    </div>
                </div>

                <div class="d-flex gap-2 mb-2">
                    <button class="btn btn-sm btn-outline-dark fw-bold px-3"><i class="las la-ruler-combined"></i> View Floor Plan (PDF)</button>
                </div>
            </div>

            <div class="job-footer bg-white border-top">
                <span class="fs-12 text-muted fw-bold">Assigned: Yesterday</span>
                <button class="btn btn-sm btn-dark text-white fw-bold shadow px-4" data-bs-toggle="modal" data-bs-target="#updateProofModal" onclick="$('#uJob').text('Samsung - Carpet & Base')"><i class="las la-camera fs-5 align-middle"></i> Work In Progress Pics</button>
            </div>
        </div>
    </div>
    
</div>

<!-- Recently Completed History Table -->
<div class="row pt-2">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 border-top border-4 border-success h-100">
            <div class="card-header bg-white pb-3 pt-3 border-bottom">
                <h5 class="fw-bold mb-0 text-success"><i class="las la-check-circle"></i> Successfully Completed & Handed Over Job Cards</h5>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover w-100 fs-13">
                        <thead class="bg-light text-uppercase text-muted fw-bold fs-11">
                            <tr>
                                <th class="ps-4">Completed Date</th>
                                <th>Linked CRM Project</th>
                                <th>Task Summary</th>
                                <th>Final Quality Images</th>
                                <th class="text-end pe-4">Billing Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Cleared Status -->
                            <tr class="border-bottom">
                                <td class="ps-4 text-dark fw-bold">10 Feb 2026</td>
                                <td>
                                    <h6 class="mb-0 fw-bold fs-14 text-dark">Auto Expo 2026</h6>
                                    <div class="fs-12 text-muted fw-bold">Client: Tata Motors</div>
                                </td>
                                <td><div class="text-dark" style="max-width: 300px;">Setup of 2x meeting room cabins with glass doors.</div></td>
                                <td><button class="btn btn-xs btn-outline-success fw-bold p-1 px-2"><i class="las la-images"></i> 3 Pics Audited</button></td>
                                <td class="text-end pe-4 fw-bold text-primary">Invoiced to CRM</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS & FORMS AREA ================= -->

<!-- Submit Execution Proof Modal -->
<div class="modal fade" id="updateProofModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header border-0 pb-3 bg-dark">
                <h5 class="modal-title fw-bold text-white"><i class="las la-camera fs-3 align-middle text-success"></i> Upload Work Proof / Execution Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light pt-4">
                <form id="vProofForm" onsubmit="event.preventDefault(); triggerToast('Work proofs have been securely uploaded direct to CRM Ops Dashboard for verification.'); $('#updateProofModal').modal('hide');">
                    
                    <h5 class="fw-bold text-vendor mb-3 border-bottom border-dark pb-2" id="uJob">Project Scope Title Here</h5>

                    <div class="row g-3">
                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Current Physical Execution Status <span class="text-danger">*</span></label>
                            <select class="form-select border-dark fw-bold" required>
                                <option value="">-- Let CRM Ops know where we are --</option>
                                <option>Work Started in Factory Location</option>
                                <option>Goods Dispatched / In Transit to Venue</option>
                                <option>Reached Venue & Unloading</option>
                                <option>Assembling & Installation Ongoing</option>
                                <option class="text-success fw-bold">COMPLETED 100% (Handed over to Site Manager)</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Estimated Time of Completion Status <span class="text-danger">*</span></label>
                            <select class="form-select border-dark" required>
                                <option>I am completely on schedule</option>
                                <option class="text-danger">I might be delayed by a few hours</option>
                                <option>Already finished</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold"><i class="las la-images text-danger"></i> Upload Live Site Pictures (Zip / Jpeg) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control py-3 border-dark bg-white shadow-sm" accept="image/*,.zip" multiple required>
                            <div class="form-text fs-12 text-muted fw-bold mt-2"><i class="las la-info-circle fs-5 align-middle text-primary"></i> Essential for Quality Control auditing. Clear images help Operations approve your bills faster in Accounts. Max 10MB total.</div>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label class="form-label fw-bold text-uppercase fs-12 text-muted">Notes / Problems Faced for Ops Manager</label>
                            <textarea class="form-control border-dark bg-white" rows="2" placeholder="E.g. Painter didn't finish his part so I can't lay the carpet right now..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-white border-top border-dark p-3 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-dark px-4 fw-bold" data-bs-dismiss="modal">Discard Update</button>
                <button type="submit" form="vProofForm" class="btn fw-bold text-white shadow px-5 vendor-theme"><i class="las la-satellite-dish"></i> Transmit Update to Ops Server</button>
            </div>
        </div>
    </div>
</div>

<!-- Global Simple Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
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
</script>
@endpush
