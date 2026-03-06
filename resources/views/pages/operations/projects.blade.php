@extends('pages.layouts.app')
@section('title', 'Active Projects Management')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0">Active Project Management</h4>
            <p class="text-muted mb-0 fs-13">Oversee stall construction, timelines, and logistical updates for each client.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary rounded-pill px-3 py-2 fs-14 shadow-sm text-white border"><i class="las la-hard-hat text-white"></i> 4 Ongoing Sites</span>
        </div>
    </div>
</div>

<div class="row pt-2">
    <div class="col-12">
        <div class="card shadow-sm border-0 border-top border-4 border-primary">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Client / Exhibition</th>
                            <th>Setup Dates</th>
                            <th>Location / Venue</th>
                            <th>Current Status</th>
                            <th class="text-end pe-4">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Active Project 1 -->
                        <tr class="align-middle border-bottom border-start border-4 border-warning">
                            <td class="ps-4">
                                <h6 class="fw-bold mb-1">Reliance Retail</h6>
                                <div class="fs-13 text-muted">Retail India Expo <span class="badge bg-soft-secondary">Stall: B-14</span></div>
                            </td>
                            <td>
                                <div class="fs-13 text-secondary fw-bold">Starts: 24 Feb</div>
                                <div class="text-danger fs-12 fw-bold">Handover: 26 Feb (10 AM)</div>
                            </td>
                            <td>
                                <div class="fs-13 text-dark"><i class="las la-building"></i> Pragati Maidan, Delhi</div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge bg-warning text-dark text-start" style="width:fit-content"><i class="las la-hammer"></i> Carpenter Work Ongoing</span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#updateProjectModal">Update Status</button>
                            </td>
                        </tr>

                        <!-- Active Project 2 -->
                        <tr class="align-middle border-bottom border-start border-4 border-success">
                            <td class="ps-4">
                                <h6 class="fw-bold mb-1">Samsung Automation</h6>
                                <div class="fs-13 text-muted">Tech Expo 2026 <span class="badge bg-soft-secondary">Stall: A-01</span></div>
                            </td>
                            <td>
                                <div class="fs-13 text-secondary fw-bold">Starts: 10 Mar</div>
                                <div class="text-danger fs-12 fw-bold">Handover: 14 Mar (5 PM)</div>
                            </td>
                            <td>
                                <div class="fs-13 text-dark"><i class="las la-building"></i> Jio World Centre, Mumbai</div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge bg-success text-white text-start" style="width:fit-content"><i class="las la-check-double"></i> Material Dispatched</span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary fw-bold">Update Status</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light border-0 py-3 text-end fs-13 text-muted">
                Showing all projects currently in "Work In Process" phase.
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Update Status Modal -->
<div class="modal fade" id="updateProjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title fw-bold text-white">Update Site Status: Reliance Retail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="alert alert-info p-2 fs-13">Updating site status gives visibility to the Sales team checking on progress without needing to call you.</div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Current Phase Update</label>
                        <select class="form-select border-primary">
                            <option>Preparing Materials in Factory</option>
                            <option>Materials Dispatched (Transporter)</option>
                            <option>Venue Unloading Started</option>
                            <option selected>Carpenter Work Ongoing</option>
                            <option>Electricals & Lighting Ongoing</option>
                            <option>Vinyl/Printing Work Ongoing</option>
                            <option>Final Finishing Touches</option>
                            <option class="text-success fw-bold">READY FOR HANDOVER</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="las la-camera text-primary"></i> Upload Site Photo (Required for Sales)</label>
                        <input type="file" class="form-control" accept="image/*" required>
                        <div class="form-text">Upload a picture showing current progress so Sales can relay to client if asked.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Any Blocker/Issue?</label>
                        <textarea class="form-control" rows="2" placeholder="Ex: Waiting for electricity connection at venue..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light p-3">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary fw-bold px-4 shadow">Submit Status Update</button>
            </div>
        </div>
    </div>
</div>
@endsection
