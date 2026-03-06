@extends('admin.layouts.app')
@section('title', 'Register New Vendor')

@section('content')

<div id="form-view-section" class="section-fade text-start">
    <form id="vendorForm">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h3 class="fw-bold m-0 text-dark">Register New Vendor</h3>
                <p class="text-muted small mb-0">Onboard a new supply chain partner to the system.</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.vendors.index') }}" class="btn btn-light border shadow-sm fw-bold" data-bs-toggle="tooltip" title="Return to vendor directory">
                    <i class="las la-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Card 1: Basic Profile -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#vendorBasicCollapse">
                        <h5 class="cms-card-title"><i class="las la-id-card me-1 text-primary"></i> Company Profile</h5>
                        <i class="las la-angle-down float-end"></i>
                    </div>
                    <div id="vendorBasicCollapse" class="collapse show">
                        <div class="cms-card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark fs-13">Vendor / Company Name <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Registered business name">
                                        <span class="input-group-text bg-soft-primary border-primary-subtle"><i class="las la-store text-primary"></i></span>
                                        <input type="text" class="form-control shadow-none border-primary-subtle" name="name" placeholder="e.g. Modern Steel Works Pvt Ltd">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">Contact Person Name</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Primary point of contact">
                                        <span class="input-group-text bg-soft-info border-info-subtle"><i class="las la-user-tie text-info"></i></span>
                                        <input type="text" class="form-control shadow-none border-info-subtle" name="contact_person" placeholder="e.g. Amit Sharma">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">Mobile / Phone Number</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Active contact number">
                                        <span class="input-group-text bg-soft-success border-success-subtle"><i class="las la-phone text-success"></i></span>
                                        <input type="text" class="form-control shadow-none border-success-subtle" name="phone" placeholder="+91 98XXX XXXXX">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark fs-13">Email Address</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Official email for communications">
                                        <span class="input-group-text bg-soft-secondary border-secondary-subtle"><i class="las la-envelope text-secondary"></i></span>
                                        <input type="email" class="form-control shadow-none border-secondary-subtle" placeholder="vendor@example.com">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark fs-13">Business Address</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Physical office or workshop location">
                                        <span class="input-group-text bg-white border-secondary-subtle align-items-start pt-2"><i class="las la-map-marker text-danger"></i></span>
                                        <textarea class="form-control shadow-none border-secondary-subtle" rows="3" placeholder="Enter complete office address..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Legal & Financial -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#legalCollapse">
                        <h5 class="cms-card-title"><i class="las la-file-invoice-dollar me-1 text-danger"></i> Legal & Tax Details</h5>
                        <i class="las la-angle-down float-end"></i>
                    </div>
                    <div id="legalCollapse" class="collapse show">
                        <div class="cms-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">GST Registration No.</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="15-digit GSTIN number">
                                        <span class="input-group-text bg-soft-danger border-danger-subtle"><i class="las la-percentage text-danger"></i></span>
                                        <input type="text" class="form-control shadow-none border-danger-subtle text-uppercase" placeholder="GSTIN-00000000">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">PAN Number</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Permanent Account Number">
                                        <span class="input-group-text bg-soft-dark border-dark-subtle"><i class="las la-id-card text-dark"></i></span>
                                        <input type="text" class="form-control shadow-none border-dark-subtle text-uppercase" placeholder="ABCDE1234F">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 sticky-column text-start">
                <div class="cms-card mb-4">
                    <div class="cms-card-header bg-dark text-white card-header-toggle" data-bs-toggle="collapse" href="#publishCard">
                        <h5 class="cms-card-title text-white"><i class="las la-save me-1"></i> PUBLISH</h5>
                        <i class="las la-angle-down float-end text-white"></i>
                    </div>
                    <div id="publishCard" class="collapse show">
                        <div class="cms-card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Member Status</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Set initial visibility">
                                    <span class="input-group-text bg-soft-success border-success-subtle"><i class="las la-check-circle text-success"></i></span>
                                    <select class="form-select shadow-none border-success-subtle">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                        <option value="2">Blacklisted</option>
                                    </select>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary w-100 py-3 fw-bold shadow-sm mt-2" onclick="window.location='{{ route('admin.vendors.index') }}'">
                                <i class="las la-save me-1"></i> Register Vendor
                            </button>
                        </div>
                    </div>
                </div>

                <div class="cms-card master-category-card">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#categoryCollapse">
                        <h6 class="m-0"><i class="las la-list-ul me-2 text-primary"></i> Service Categories</h6>
                        <i class="las la-angle-down"></i>
                    </div>
                    <div id="categoryCollapse" class="collapse show">
                        <div class="p-2 border-bottom">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text border-0 bg-white"><i class="las la-search text-muted"></i></span>
                                <input type="text" class="form-control border-0" id="search-category" placeholder="Search categories...">
                            </div>
                        </div>
                        <div class="checkbox-scroll-container p-2" id="category-items-list" style="max-height: 200px; overflow-y: auto;">
                            @php $categories = ['Carpenter', 'Fabricator', 'Printer', 'Electrician', 'Interior', 'Paint/Finish', 'Logistics']; @endphp
                            @foreach($categories as $cat)
                            <div class="form-check custom-selection-row mb-1 p-2 rounded">
                                <input class="form-check-input" type="checkbox" id="cat_master_{{ $loop->index }}">
                                <label class="form-check-label ms-2 fw-medium text-dark" for="cat_master_{{ $loop->index }}">{{ $cat }}</label>
                            </div>
                            @endforeach
                        </div>
                        <div class="p-2 bg-light border-top">
                            <button type="button" class="btn btn-sm btn-soft-primary w-100 fw-bold border-primary-subtle" data-bs-toggle="tooltip" title="Define a new service category">
                                <i class="las la-plus me-1"></i> Add Custom Category
                            </button>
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
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // Toggle card collapse icons
        $('.cms-card-header[data-bs-toggle="collapse"]').on('click', function() {
            var icon = $(this).find('.las.la-angle-down, .las.la-angle-up');
            if ($(this).hasClass('collapsed')) {
                icon.removeClass('la-angle-up').addClass('la-angle-down');
            } else {
                icon.removeClass('la-angle-down').addClass('la-angle-up');
            }
        });

        $('#search-category').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $("#category-items-list .custom-selection-row").filter(function() {
                $(this).toggle($(this).find('label').text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>
@endpush
