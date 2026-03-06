@extends('admin.layouts.app')

@section('title', 'Lead Details | CRM')

@push('styles')
<style>
    .timeline { position: relative; padding-left: 3rem; }
    .timeline-item { position: relative; margin-bottom: 2rem; }
    .timeline-item::before { content: ""; position: absolute; left: -2.35rem; top: 0.5rem; width: 12px; height: 12px; border-radius: 50%; background: var(--primary); z-index: 1; }
    .timeline-line { position: absolute; left: 1rem; top: 1rem; bottom: 0; width: 2px; background: #e2e8f0; }
    .btn-group-status .btn { border-radius: 8px; margin-right: 5px; opacity: 0.7; }
    .btn-group-status .btn.active { opacity: 1; border: 2px solid currentColor; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Samsung India - FMCG Expo</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Leads</a></li>
                <li class="breadcrumb-item active">Lead #CRM-2501</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-danger d-flex align-items-center gap-2">
            <span class="material-symbols-outlined">close</span> Close Lead
        </button>
        <button class="btn btn-primary d-flex align-items-center gap-2">
            <span class="material-symbols-outlined">edit</span> Edit Details
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Details & Forms -->
    <div class="col-lg-8">
        <!-- Lead Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Client & Project Briefing</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 text-muted">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined fs-5">person</span>
                            <span>Contact: <strong>Mr. Rajesh Kumar</strong></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined fs-5">mail</span>
                            <span>Email: <a href="mailto:rajesh@samsung.in">rajesh@samsung.in</a></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined fs-5">call</span>
                            <span>Phone: +91 98765 43210</span>
                        </div>
                    </div>
                    <div class="col-md-6 text-muted">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined fs-5">event</span>
                            <span>Exhibition Date: <strong>15-20 Mar 2026</strong></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined fs-5">location_on</span>
                            <span>Venue: Pragati Maidan, Delhi</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined fs-5">square_foot</span>
                            <span>Stall Size: 12m x 12m</span>
                        </div>
                    </div>
                </div>
                <hr class="my-4 op-10">
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">description</span> Design Briefing
                </h6>
                <div class="p-3 bg-light rounded text-secondary fs-7">
                    Client wants a minimalist, high-tech booth with 3 video walls and a dedicated lounge area. Primary colors: Dark Blue & White. Should include a storage room and a small reception desk. Height limit is 4 meters.
                </div>
            </div>
        </div>

        <!-- Workflow / Action Card (Dynamic Based on Lead Status) -->
        <div class="card">
            <div class="card-header bg-primary bg-opacity-10 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">model_training</span>
                    <h5 class="card-title text-primary mb-0">Current Action: Design Assignment</h5>
                </div>
            </div>
            <div class="card-body">
                <form>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Designer</label>
                            <div class="input-group">
                                <span class="input-group-text"><span class="material-symbols-outlined fs-5">palette</span></span>
                                <select class="form-control">
                                    <option selected disabled>Choose a designer...</option>
                                    <option>Priya Sharma (3 Active)</option>
                                    <option>Arjun Malhotra (1 Active)</option>
                                    <option>Vikram Singh (0 Active)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Design Deadline</label>
                            <div class="input-group">
                                <span class="input-group-text"><span class="material-symbols-outlined fs-5">calendar_clock</span></span>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Additional Instructions (Optional)</label>
                            <textarea class="form-control" rows="3" placeholder="Any specific notes for the designer..."></textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 py-2">Assign Designer & Notify</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Status & Timeline -->
    <div class="col-lg-4">
        <!-- Status Tracker -->
        <div class="card mb-4 bg-secondary text-white">
            <div class="card-body">
                <h6 class="text-secondary-emphasis mb-3">Current Status</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="stats-icon bg-white bg-opacity-10 text-white rounded-circle">
                        <span class="material-symbols-outlined">pending_actions</span>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Design Pending</h4>
                        <small class="op-70">Since: Feb 20, 2026</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Activity Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline-line"></div>
                <div class="timeline">
                    <div class="timeline-item">
                        <p class="mb-1 fw-bold">Briefing Received</p>
                        <p class="text-muted fs-7 mb-0">Sales (Rahul J.) added briefing details.</p>
                        <small class="text-secondary">Feb 20, 2026 - 4:30 PM</small>
                    </div>
                    <div class="timeline-item">
                        <p class="mb-1 fw-bold text-success">Lead Marked Positive</p>
                        <p class="text-muted fs-7 mb-0">Outcome of the first introductory call.</p>
                        <small class="text-secondary">Feb 19, 2026 - 11:20 AM</small>
                    </div>
                    <div class="timeline-item">
                        <p class="mb-1 fw-bold">Lead Assigned</p>
                        <p class="text-muted fs-7 mb-0">Admin assigned lead to Rahul J.</p>
                        <small class="text-secondary">Feb 18, 2026 - 9:00 AM</small>
                    </div>
                    <div class="timeline-item">
                        <p class="mb-1 fw-bold">Imported</p>
                        <p class="text-muted fs-7 mb-0">Uploaded via bulk import category "Tech".</p>
                        <small class="text-secondary">Feb 18, 2026 - 8:45 AM</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
