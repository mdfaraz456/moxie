@extends('admin.layouts.app')
@section('title', 'Manage Project Life-Cycle')

@section('content')

<div id="form-view-section" class="section-fade">
    <div class="row section-fade mb-4 g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-soft-primary p-3 h-100">
                <h3 class="fw-bold mb-0">1,248</h3>
                <small class="text-uppercase fw-bold text-primary fs-10">Total Database Leads</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-soft-success p-3 h-100">
                <h3 class="fw-bold mb-0">42</h3>
                <small class="text-uppercase fw-bold text-success fs-10">Fresh / New Entries</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-soft-info p-3 h-100">
                <h3 class="fw-bold mb-0">114</h3>
                <small class="text-uppercase fw-bold text-info fs-10">Active Pipeline (WIP)</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-soft-warning p-3 h-100">
                <h3 class="fw-bold mb-0">15.4%</h3>
                <small class="text-uppercase fw-bold text-warning fs-10">Avg. Conversion Rate</small>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <h3 class="fw-bold mb-0">Manage Project Life-Cycle: Samsung India</h3>
            <p class="text-muted small mb-4">Editing Lead ID: <strong>LOG-101</strong> | Assigned to: <strong>Rahul Sharma</strong></p>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.leads.index') }}" class="btn btn-light border shadow-sm" data-bs-toggle="tooltip" title="Return to lead list without saving">
                <i class="las la-arrow-left me-1"></i> Back to Database
            </a>
        </div>
    </div>

    <form id="leadMainForm">
        <div class="row">
            <div class="col-lg-8">
                <div class="cms-card mb-4 shadow-sm">
                    <div class="cms-card-header">
                        <h5 class="cms-card-title text-primary"><i class="las la-edit me-1"></i> Quick Edit: Lead Information</h5>
                    </div>
                    <div class="cms-card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Client / Company Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-primary"><i class="las la-building fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="Samsung India" required placeholder="Enter company name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Contact Person</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-info"><i class="las la-user-tie fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="Mr. Rajesh Kumar" required placeholder="Person name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-success"><i class="las la-phone fs-18"></i></span>
                                    <input type="tel" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="+91 98765 43210" required placeholder="+91 XXXX XXXX">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-warning"><i class="las la-envelope fs-18"></i></span>
                                    <input type="email" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="rajesh.k@samsung.com" placeholder="email@client.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Active Lead Category</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white border-0"><i class="las la-tags fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-primary" id="selected-lead-category" value="Technology" readonly required>
                                </div>
                                <small class="text-muted fs-10 mt-1 d-block"><i class="las la-info-circle"></i> Select from master list in right sidebar</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Exhibition Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-purple"><i class="las la-medal fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="Tech Expo 2026" placeholder="Expo name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Exhibition Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-danger"><i class="las la-calendar fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="2026-03-20" placeholder="YYYY-MM-DD">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Lead Source</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-dark"><i class="las la-link fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" value="Website Inquiry" placeholder="Source origin">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold font-sm text-secondary">Requirement / Project Brief</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-primary align-items-start pt-2"><i class="las la-clipboard-list fs-18"></i></span>
                                    <textarea class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" rows="4" placeholder="Describe the project requirement in detail...">Need a 12x12m island stall with 4 open sides. Interactive VR zones and large LED wall on one side.</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cms-card mb-4 shadow-sm">
                    <div class="cms-card-header">
                        <h5 class="cms-card-title text-secondary"><i class="las la-history me-1"></i> Activity Timeline</h5>
                    </div>
                    <div class="cms-card-body">
                        <div class="timeline-task pb-1">
                            <div class="task-item border-start border-2 border-primary ps-4 position-relative mb-4">
                                <span class="position-absolute start-0 translate-middle bg-primary rounded-circle shadow-sm" style="width:12px; height:12px; margin-left:-1px; margin-top:8px;"></span>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="fw-bold mb-0 text-body">Design Shared (Version #1)</h6>
                                    <small class="badge bg-soft-primary text-primary">Today, 02:15 PM</small>
                                </div>
                                <p class="text-secondary small mb-0">Shared via Email/WhatsApp by Rahul J.</p>
                            </div>
                            <div class="task-item border-start border-2 border-light-subtle ps-4 position-relative mb-2">
                                <span class="position-absolute start-0 translate-middle bg-light border border-2 border-secondary rounded-circle" style="width:12px; height:12px; margin-left:-1px; margin-top:8px;"></span>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="fw-bold mb-0 text-secondary">Briefing Added</h6>
                                    <small class="text-muted fs-11">Yesterday, 11:00 AM</small>
                                </div>
                                <p class="text-muted small mb-0">Requirement captured by Amit Kumar.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cms-card mb-4 border-0 shadow-sm" style="background: var(--bs-primary);">
                    <div class="cms-card-header bg-transparent border-0 pb-0">
                        <h5 class="cms-card-title text-white">Stage Control</h5>
                    </div>
                    <div class="cms-card-body pt-2">
                        <div class="mb-3">
                            <label class="form-label fw-bold font-sm text-white-50">Current Status</label>
                            <select class="form-select border-0 shadow-none fw-bold py-2 bg-white text-dark">
                                <option>Design Pending</option>
                                <option>Design Prepared</option>
                                <option>Modification Required</option>
                                <option>Quotation Pending</option>
                                <option>Project Approved</option>
                                <option class="text-danger">Closed - Lost</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold font-sm text-white-50">Assigned Expert</label>
                            <select class="form-select border-0 shadow-none fw-bold py-2 bg-white-50 text-dark">
                                <option>Rahul J. (Sales)</option>
                                <option>Amit K. (Sales)</option>
                                <option>Sonia G. (Sales)</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-white text-primary w-100 py-3 fw-bold shadow-sm" onclick="window.location='{{ route('admin.leads.index') }}'" data-bs-toggle="tooltip" title="Save changes and update lead stage">
                            <i class="las la-save me-1"></i> Save Changes
                        </button>
                    </div>
                </div>

                <div class="cms-card master-category-card text-start shadow-sm border-0">
                    <div class="cms-card-header pb-0 border-0">
                        <h6 class="m-0 fw-bold text-body"><i class="las la-tags me-2 text-primary"></i> Master Categories</h6>
                    </div>
                    <div class="cms-card-body p-0 pt-3">
                        <div class="px-3 pb-2 border-bottom border-light-subtle">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text border-0 bg-transparent ps-0"><i class="las la-search text-muted"></i></span>
                                <input type="text" class="form-control border-0 shadow-none bg-transparent text-body" id="search-lead-cat" placeholder="Filter categories...">
                            </div>
                        </div>
                        <div class="checkbox-scroll-container px-2 pt-2" id="lead-cat-list" style="max-height: 250px;">
                            @php $leadCats = ['FMCG', 'Entertainment', 'Technology', 'Automotive', 'Real Estate', 'Pharma', 'Agro-Tech']; @endphp
                            @foreach($leadCats as $cat)
                            <div class="form-check custom-selection-row rounded-3 px-4 py-2 mb-1">
                                <input class="form-check-input lead-cat-radio" type="radio" name="lead_master_cat" id="lcat_{{ $loop->index }}" {{ $cat == 'Technology' ? 'checked' : '' }} value="{{ $cat }}">
                                <div class="form-check-label-wrapper d-flex justify-content-between align-items-center w-100">
                                    <label class="form-check-label fw-medium text-body cursor-pointer mb-0" for="lcat_{{ $loop->index }}">{{ $cat }}</label>
                                    <div class="item-actions opacity-50">
                                        <i class="las la-pen action-icon edit-cat-btn me-2" data-bs-toggle="tooltip" title="Rename this category"></i>
                                        <i class="las la-trash action-icon delete-cat-btn text-danger" data-bs-toggle="tooltip" title="Delete this category permanently"></i>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="p-3">
                            <a class="btn btn-soft-primary w-100 btn-sm fw-bold rounded-pill" id="show-add-lead-cat" data-bs-toggle="tooltip" title="Define a new category in the master list">
                                <i class="las la-plus me-1"></i> Add Category
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // --- Lead Category Master Logic ---
        $(document).on('change', '.lead-cat-radio', function() {
            $('#selected-lead-category').val($(this).val());
        });

        $('#search-lead-cat').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $("#lead-cat-list .custom-selection-row").filter(function() {
                $(this).toggle($(this).find('label').text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>
@endpush
