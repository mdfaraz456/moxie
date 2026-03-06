@extends('admin.layouts.app')
@section('title', 'Lead Intel & 360 View')

@section('content')

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0 text-primary"><i class="las la-eye"></i> Project Intel: Samsung India Electronics</h4>
            <p class="text-muted mb-0 fs-13">Comprehensive 360° view of client requirements, design revisions, and financial status.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.leads.index') }}" class="btn btn-light border shadow-sm fw-bold">
                <i class="las la-arrow-left me-1"></i> Back to Database
            </a>
            <a href="{{ route('admin.leads.edit', 101) }}" class="btn btn-primary shadow-sm fw-bold">
                <i class="las la-edit me-1"></i> Edit Lead File
            </a>

        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Core Briefing -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Requirement Snapshot</h5>
                <span class="badge bg-soft-primary text-primary border border-primary px-3">Active Brief</span>
            </div>
            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-soft-primary p-2 rounded-3 text-primary">
                                <i class="las la-store fs-20"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fs-11 fw-bold text-uppercase">Exhibition</small>
                                <span class="fw-bold text-dark fs-14">Automation Expo 2026</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-soft-info p-2 rounded-3 text-info">
                                <i class="las la-expand fs-20"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fs-11 fw-bold text-uppercase">Stall Size</small>
                                <span class="fw-bold text-dark fs-14">12m x 12m (Island)</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-soft-success p-2 rounded-3 text-success">
                                <i class="las la-wallet fs-20"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fs-11 fw-bold text-uppercase">Est. Value</small>
                                <span class="fw-bold text-dark fs-14">₹ 22.5 Lakhs</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-light p-4 rounded-4 border-start border-4 border-primary">
                    <h6 class="fw-bold mb-2"><i class="las la-quote-left text-primary me-1"></i> Primary Client Briefing</h6>
                    <p class="text-dark mb-0 fs-14 lh-base">
                        Client is looking for a premium experience center vibe. Need 4 distinct zones for different robotic arms. 
                        A central hanging circular truss with 360-degree LED branding is mandatory. 
                        Flooring must be white glossy with blue light-strips embedded.
                    </p>
                </div>
            </div>
        </div>

        <!-- Designs & Quotations Vault -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-folder-open text-primary me-1"></i> Designs & Quotations Vault</h5>
                <span class="badge bg-soft-info text-dark border border-info px-3"><i class="las la-history text-info"></i> All Versions</span>
            </div>
            <div class="card-body">
                <p class="fs-13 text-muted mb-4"><i class="las la-info-circle text-primary"></i> <strong>Admin View:</strong> Monitor all design submissions and financial quotations shared by the team.</p>
                <div class="row g-4">
                    <!-- Design Files Column -->
                    <div class="col-md-6 border-end">
                        <h6 class="fw-bold text-dark mb-3"><i class="las la-paint-brush text-purple me-1"></i> Design Renders</h6>
                        
                        <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border-start border-4 border-purple mb-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white p-2 rounded shadow-sm">
                                    <i class="las la-file-image fs-24 text-purple"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold fs-13">Design_Render_V2.jpg</h6>
                                    <small class="text-muted fs-11">Uploaded: Today, 11:00 AM</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-soft-dark border shadow-sm px-3 fw-bold" title="Download to Email Client" onclick="alert('File downloaded. Please attach to your email and send to the offline client.')"><i class="las la-download"></i> DL</button>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border-start border-4 border-secondary opacity-75">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white p-2 rounded shadow-sm">
                                    <i class="las la-file-image fs-24 text-secondary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold fs-13">Design_Render_V1.jpg</h6>
                                    <small class="text-muted fs-11">Uploaded: Yesterday, 02:00 PM</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-soft-dark border shadow-sm px-3 fw-bold" title="Download to Email Client" onclick="alert('File downloaded. Please attach to your email and send to the offline client.')"><i class="las la-download"></i> DL</button>
                        </div>
                    </div>

                    <!-- Quotation Files Column -->
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark mb-3"><i class="las la-file-invoice-dollar text-success me-1"></i> Official Quotations</h6>
                        
                        <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border-start border-4 border-success mb-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white p-2 rounded shadow-sm">
                                    <i class="las la-file-pdf fs-24 text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold fs-13">Quotation_Revised_V2.pdf</h6>
                                    <small class="text-muted fs-11">Uploaded: Yesterday, 04:15 PM</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-soft-dark border shadow-sm px-3 fw-bold" title="Download to Email Client" onclick="alert('File downloaded. Please attach to your email and send to the offline client.')"><i class="las la-download"></i> DL</button>
                        </div>

                        <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border-start border-4 border-secondary opacity-75">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white p-2 rounded shadow-sm">
                                    <i class="las la-file-pdf fs-24 text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold fs-13">Quotation_Initial_V1.pdf</h6>
                                    <small class="text-muted fs-11">Uploaded: 21 Feb, 10:00 AM</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-soft-dark border shadow-sm px-3 fw-bold" title="Download to Email Client" onclick="alert('File downloaded. Please attach to your email and send to the offline client.')"><i class="las la-download"></i> DL</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cross-Department Remarks & Updates -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-comments text-primary me-1"></i> Departmental Remarks & Feedback</h5>
                <span class="badge bg-soft-warning text-dark border border-warning px-3"><i class="las la-bell text-warning"></i> Recent</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <div class="list-group-item p-4 border-0 border-bottom">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark"><i class="las la-user-tie text-primary me-1"></i> Sales Remarks -> To Accounts</h6>
                            <small class="text-muted fw-bold">Today, 10:30 AM</small>
                        </div>
                        <p class="mb-2 fs-14 text-dark bg-light p-3 rounded-3 border-start border-4 border-primary">
                            <strong>Budget Issue Flagged:</strong> The client is asking for a 10% discount on the structural cost. Please revise the quotation by adjusting the hanging TRUSS rate and share the updated version (V2).
                        </p>
                        <span class="badge bg-soft-primary text-primary fs-11">From: Sales Team</span>
                    </div>

                    <div class="list-group-item p-4 border-0 border-bottom">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark"><i class="las la-file-invoice-dollar text-success me-1"></i> Accounts Remarks -> To Sales</h6>
                            <small class="text-muted fw-bold">Yesterday, 04:15 PM</small>
                        </div>
                        <p class="mb-2 fs-14 text-dark bg-light p-3 rounded-3 border-start border-4 border-success">
                            <strong>Revised Quotation Uploaded:</strong> The quotation has been generated as per the approved V2 design with revised costs. The total value is set to ₹20.5L. Please discuss the payment terms.
                        </p>
                        <span class="badge bg-soft-success text-success fs-11">From: Accounts Dept</span>
                    </div>

                    <div class="list-group-item p-4 border-0">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark"><i class="las la-user-tie text-primary me-1"></i> Sales Remarks -> To Designer</h6>
                            <small class="text-muted fw-bold">20 Feb, 09:00 AM</small>
                        </div>
                        <p class="mb-2 fs-14 text-dark bg-light p-3 rounded-3 border-start border-4 border-purple" style="border-left-color: #6f42c1 !important;">
                            <strong>Modification Required:</strong> Client wants the reception desk to be moved to the left corner and change the brand color to absolute white instead of off-white.
                        </p>
                        <span class="badge fs-11 text-white" style="background:#6f42c1">From: Sales Team</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        <!-- Status Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary text-white overflow-hidden">
            <div class="card-body p-4 position-relative">
                <i class="las la-tasks position-absolute end-0 top-0 opacity-10" style="font-size: 100px; margin-right: -20px; margin-top: -10px;"></i>
                <h6 class="text-white-50 text-uppercase fs-11 fw-bold mb-3">Overall Pipeline Status</h6>
                <h3 class="fw-bold mb-1">Quotation Phase</h3>
                <p class="mb-2 fs-13 opacity-75">Primary Owner: <strong>Sales Team</strong></p>
                
                <div class="d-flex flex-column gap-2 mt-3 pt-3 border-top border-white border-opacity-25">
                    <div class="d-flex justify-content-between align-items-center fs-13">
                        <span class="opacity-75"><i class="las la-user-tie me-1"></i> Sales Status:</span>
                        <span class="fw-bold bg-white text-primary px-2 rounded-pill fs-11">Negotiation</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center fs-13">
                        <span class="opacity-75"><i class="las la-paint-brush me-1"></i> Design Status:</span>
                        <span class="fw-bold bg-white text-primary px-2 rounded-pill fs-11">Modification Done</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center fs-13">
                        <span class="opacity-75"><i class="las la-file-invoice-dollar me-1"></i> Account Status:</span>
                        <span class="fw-bold bg-white text-primary px-2 rounded-pill fs-11">Revised Quotes Sent</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-white border-opacity-25">
                    <div class="text-center">
                        <h5 class="fw-bold mb-0">2</h5>
                        <span class="fs-10 text-uppercase fw-bold opacity-75">Design<br>Modifications</span>
                    </div>
                    <div class="text-center border-start border-white border-opacity-25 ps-3">
                        <h5 class="fw-bold mb-0">1</h5>
                        <span class="fs-10 text-uppercase fw-bold opacity-75">Quotation<br>Revisions</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Intel -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0 text-dark">Client Intelligence</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="fw-bold fs-13 text-primary mb-1">Mr. Rajesh Kumar</h6>
                    <small class="text-muted text-uppercase fw-bold fs-10">AVP - Marketing & Events</small>
                </div>
                <div class="list-group list-group-flush border-0">
                    <div class="list-group-item px-0 py-2 border-0 d-flex align-items-center gap-2">
                        <i class="las la-envelope text-primary fs-18"></i>
                        <span class="fs-13 text-dark">rajesh.k@samsung.com</span>
                    </div>
                    <div class="list-group-item px-0 py-2 border-0 d-flex align-items-center gap-2">
                        <i class="las la-phone text-success fs-18"></i>
                        <span class="fs-13 text-dark">+91 98765 43210</span>
                    </div>
                    <div class="list-group-item px-0 py-2 border-0 d-flex align-items-center gap-2">
                        <i class="las la-id-badge text-info fs-18"></i>
                        <span class="fs-13 text-dark">Influencer / Decision Maker</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client Remarks & Follow-ups -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-comment-alt text-success"></i> Recent Remarks</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush border-0">
                    <div class="list-group-item p-3 border-0 border-bottom border-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fs-12 fw-bold text-muted text-uppercase">Latest Update</span>
                            <span class="fs-12 fw-bold text-dark"><i class="las la-calendar-check text-muted"></i> Today</span>
                        </div>
                        <p class="fs-13 text-dark mb-2 bg-soft-success p-2 rounded">Client approved the budget outline tentatively. They want to see the 3D VR renders before issuing the advance payment PO.</p>
                        
                        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border border-dashed text-dark">
                            <span class="fs-12 fw-bold"><i class="las la-history text-danger"></i> Next Follow-up:</span>
                            <span class="badge bg-danger">Tomorrow, 11:00 AM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Timeline -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0 text-dark">Audit Trail</h5>
            </div>
            <div class="card-body pt-0">
                <div class="timeline-task">
                    <div class="task-item border-start border-2 border-primary ps-4 position-relative mb-4">
                        <span class="position-absolute start-0 translate-middle bg-primary rounded-circle" style="width:10px; height:10px; margin-left:-1px; margin-top:5px;"></span>
                        <h6 class="fw-bold mb-0 fs-13">V1 Render Shared</h6>
                        <small class="text-muted d-block mb-1">22 Feb 2026</small>
                    </div>
                    <div class="task-item border-start border-2 border-light ps-4 position-relative mb-4">
                        <span class="position-absolute start-0 translate-middle bg-light border border-secondary rounded-circle" style="width:10px; height:10px; margin-left:-1px; margin-top:5px;"></span>
                        <h6 class="fw-bold mb-0 fs-13 text-muted">Design Studio Briefed</h6>
                        <small class="text-muted d-block mb-1">21 Feb 2026</small>
                    </div>
                    <div class="task-item border-start border-2 border-light ps-4 position-relative mb-0">
                        <span class="position-absolute start-0 translate-middle bg-light border border-secondary rounded-circle" style="width:10px; height:10px; margin-left:-1px; margin-top:5px;"></span>
                        <h6 class="fw-bold mb-0 fs-13 text-muted">Lead Captured (Self)</h6>
                        <small class="text-muted d-block mb-1">20 Feb 2026</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
