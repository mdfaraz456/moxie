@extends('admin.layouts.app')
@section('title', 'Add New Lead / Project')

@section('content')

<div id="form-view-section" class="section-fade">
    <div class="row">
        <div class="col">
            <h3 class="fw-bold mb-0">Register New Potential Project</h3>
            <p class="text-muted small mb-4">Add a new lead to the central directory for assignment and tracking.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.leads.index') }}" class="btn btn-light border shadow-sm" data-bs-toggle="tooltip" title="Return to lead list">
                <i class="las la-arrow-left me-1"></i> Back to Database
            </a>
        </div>
    </div>

    <form id="leadMainForm">
        <div class="row">
            <div class="col-lg-8">
                <div class="cms-card mb-4 shadow-sm">
                    <div class="cms-card-header">
                        <h5 class="cms-card-title text-primary"><i class="las la-plus-circle me-1"></i> Lead Information</h5>
                    </div>
                    <div class="cms-card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Client / Company Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-primary"><i class="las la-building fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="Enter Company / Client Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Contact Person</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-info"><i class="las la-user-tie fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="Key Contact Person" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-success"><i class="las la-phone fs-18"></i></span>
                                    <input type="tel" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="Primary Contact Number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-warning"><i class="las la-envelope fs-18"></i></span>
                                    <input type="email" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="Primary Email ID">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Active Lead Category</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white border-0"><i class="las la-tags fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-primary" id="selected-lead-category" value="Choose from sidebar..." readonly required>
                                </div>
                                <small class="text-muted fs-10 mt-1 d-block"><i class="las la-info-circle"></i> Select from category list in right sidebar</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Exhibition Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-purple"><i class="las la-medal fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="e.g. Tech Expo 2026">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Exhibition Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-danger"><i class="las la-calendar fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="e.g. March 2026 or Dates">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold font-sm text-secondary">Lead Source</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-dark"><i class="las la-link fs-18"></i></span>
                                    <input type="text" class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" placeholder="e.g. Website, referral...">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold font-sm text-secondary">Requirement / Project Brief</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary border-0 text-primary align-items-start pt-2"><i class="las la-clipboard-list fs-18"></i></span>
                                    <textarea class="form-control bg-body-tertiary border-0 shadow-none fw-bold text-body" rows="4" placeholder="Detail the client requirements, stall size, or specific needs..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cms-card mb-4 border-0 shadow-sm" style="background: var(--bs-primary);">
                    <div class="cms-card-header bg-transparent border-0 pb-0">
                        <h5 class="cms-card-title text-white">Initial Routing</h5>
                    </div>
                    <div class="cms-card-body pt-2">
                        <div class="mb-4">
                            <label class="form-label fw-bold font-sm text-white-50">Assign to Sales Person</label>
                            <select class="form-select border-0 shadow-none fw-bold py-2 bg-white text-dark">
                                <option value="">-- Auto Route / Unassigned --</option>
                                <option>Rahul J. (Sales)</option>
                                <option>Amit K. (Sales)</option>
                                <option>Sonia G. (Sales)</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-white text-primary w-100 py-3 fw-bold shadow-sm" onclick="window.location='{{ route('admin.leads.index') }}'" data-bs-toggle="tooltip" title="Register this lead and notify the assigned person">
                            <i class="las la-check-circle me-1"></i> Register & Assign Lead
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
                                <input class="form-check-input lead-cat-radio" type="radio" name="lead_master_cat" id="lcat_{{ $loop->index }}" value="{{ $cat }}">
                                <div class="form-check-label-wrapper d-flex justify-content-between align-items-center w-100">
                                    <label class="form-check-label fw-medium text-body cursor-pointer mb-0" for="lcat_{{ $loop->index }}">{{ $cat }}</label>
                                    <div class="item-actions opacity-50">
                                        <i class="las la-pen action-icon edit-cat-btn me-2" data-bs-toggle="tooltip" title="Rename category"></i>
                                        <i class="las la-trash action-icon delete-cat-btn text-danger" data-bs-toggle="tooltip" title="Delete category"></i>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="p-3">
                            <a class="btn btn-soft-primary w-100 btn-sm fw-bold rounded-pill" id="show-add-lead-cat" data-bs-toggle="tooltip" title="Add a new lead category">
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
            var selectedVal = $(this).val();
            $('#selected-lead-category').val(selectedVal).addClass('text-primary');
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
