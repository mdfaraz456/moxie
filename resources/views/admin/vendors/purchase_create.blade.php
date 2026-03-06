@extends('admin.layouts.app')
@section('title', 'New Purchase Entry')

@section('content')

<div id="form-view-section" class="section-fade">
    <form id="purchaseForm">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h3 class="fw-bold m-0 text-dark">New Purchase Entry</h3>
                <p class="text-muted small mb-0">Record a new transaction for vendor acquisition.</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.vendors.purchase_history') }}" class="btn btn-light border shadow-sm fw-bold" data-bs-toggle="tooltip" title="View all past purchases">
                    <i class="las la-arrow-left me-1"></i> Back to History
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Card 1: Vendor & Item -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#vendorItemCollapse">
                        <h5 class="cms-card-title"><i class="las la-store me-1 text-primary"></i> Vendor & Item Selection</h5>
                        <i class="las la-angle-down float-end"></i>
                    </div>
                    <div id="vendorItemCollapse" class="collapse show">
                        <div class="cms-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">Vendor Name <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Choose a registered vendor">
                                        <span class="input-group-text bg-soft-primary border-primary-subtle"><i class="las la-user-tie text-primary"></i></span>
                                        <select class="form-select shadow-none border-primary-subtle" id="vendor-select">
                                            <option selected disabled>Select Vendor</option>
                                            <option>Suresh Carpenter Works</option>
                                            <option>Modern Fabricators Ltd</option>
                                            <option>Jai Hind Printers</option>
                                            <option>+ Add New Vendor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">Vendor Category <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Select the service category">
                                        <span class="input-group-text bg-soft-info border-info-subtle"><i class="las la-tags text-info"></i></span>
                                        <select class="form-select shadow-none border-info-subtle">
                                            <option selected disabled>Category</option>
                                            <option>Carpenter</option>
                                            <option>Electrician</option>
                                            <option>Printer</option>
                                            <option>Fabricator</option>
                                            <option>Transporter</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-dark fs-13">Item Purchased <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Enter product name">
                                        <span class="input-group-text bg-soft-secondary border-secondary-subtle"><i class="las la-tools text-secondary"></i></span>
                                        <input type="text" class="form-control shadow-none border-secondary-subtle" placeholder="e.g. 12mm Plywood Sheets">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">Quantity</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Number of units">
                                        <span class="input-group-text bg-soft-warning border-warning-subtle"><i class="las la-clipboard-list text-warning"></i></span>
                                        <input type="number" class="form-control shadow-none border-warning-subtle calc-trigger" id="qty" placeholder="0">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">Unit Price</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Price per unit">
                                        <span class="input-group-text bg-soft-success border-success-subtle"><i class="las la-rupee-sign text-success"></i></span>
                                        <input type="number" class="form-control shadow-none border-success-subtle calc-trigger" id="unit_price" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">Total Amount</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Qty x Price">
                                        <span class="input-group-text bg-soft-dark border-dark-subtle"><i class="las la-calculator text-dark"></i></span>
                                        <input type="text" class="form-control bg-light shadow-none border-dark-subtle" id="total_amount" readonly value="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Tax & Final -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#taxCollapse">
                        <h5 class="cms-card-title"><i class="las la-file-invoice-dollar me-1 text-danger"></i> Tax & Final Amount</h5>
                        <i class="las la-angle-down float-end"></i>
                    </div>
                    <div id="taxCollapse" class="collapse show">
                        <div class="cms-card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">GST (%)</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Select GST percentage">
                                        <span class="input-group-text bg-soft-danger border-danger-subtle"><i class="las la-percent text-danger"></i></span>
                                        <select class="form-select shadow-none border-danger-subtle calc-trigger" id="gst_percent">
                                            <option value="0">0% (No GST)</option>
                                            <option value="5">5%</option>
                                            <option value="12">12%</option>
                                            <option value="18" selected>18%</option>
                                            <option value="28">28%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold text-dark fs-13">Final Amount (Incl. GST)</label>
                                    <div class="input-group input-group-lg" data-bs-toggle="tooltip" title="Total payable">
                                        <span class="input-group-text bg-soft-success text-success fw-bold border-success"><i class="las la-check-double me-1"></i> ₹</span>
                                        <input type="text" class="form-control fw-bold shadow-none text-success border-success" id="final_amount" readonly value="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Remarks -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#remarksCollapse">
                        <h5 class="cms-card-title"><i class="las la-comment-alt me-1 text-secondary"></i> Remarks & Internal Notes</h5>
                        <i class="las la-angle-down float-end"></i>
                    </div>
                    <div id="remarksCollapse" class="collapse show">
                        <div class="cms-card-body p-0">
                            <div class="input-group">
                                <span class="input-group-text bg-soft-secondary border-0 align-items-start pt-3"><i class="las la-pen-nib text-secondary fs-5"></i></span>
                                <textarea class="form-control border-0 shadow-none p-3" rows="3" placeholder="Add any special notes or remarks here..." data-bs-toggle="tooltip" title="Internal comments"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 sticky-column">
                <!-- Card 4: Status Details -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header bg-dark text-white card-header-toggle" data-bs-toggle="collapse" href="#statusCollapse">
                        <h5 class="cms-card-title text-white"><i class="las la-calendar me-1"></i> Purchase Status</h5>
                        <i class="las la-angle-down float-end text-white"></i>
                    </div>
                    <div id="statusCollapse" class="collapse show">
                        <div class="cms-card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Date of Purchase</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Purchase date">
                                    <span class="input-group-text bg-soft-primary border-primary-subtle"><i class="las la-calendar-day text-primary"></i></span>
                                    <input type="date" class="form-control shadow-none border-primary-subtle" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Payment Status</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Current status">
                                    <span class="input-group-text bg-soft-warning border-warning-subtle"><i class="las la-info-circle text-warning"></i></span>
                                    <select class="form-select shadow-none border-warning-subtle">
                                        <option>Paid</option>
                                        <option>Unpaid</option>
                                        <option>Advance Given</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Payment Mode</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Method used">
                                    <span class="input-group-text bg-soft-secondary border-secondary-subtle"><i class="las la-wallet text-secondary"></i></span>
                                    <select class="form-select shadow-none border-secondary-subtle">
                                        <option>Cash</option>
                                        <option>UPI</option>
                                        <option>Bank Transfer</option>
                                        <option>Cheque</option>
                                    </select>
                                </div>
                            </div>
                            <hr class="my-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Invoice Evidence</label>
                                <div class="border rounded p-3 text-center bg-light border-dashed cursor-pointer" onclick="$('#invoice-file').click()" data-bs-toggle="tooltip" title="Upload invoice">
                                    <i class="las la-cloud-upload-alt fs-2 text-primary mb-1"></i>
                                    <p class="small text-muted mb-0" id="file-name">Click to choose or drop file</p>
                                    <input type="file" id="invoice-file" class="d-none" onchange="$('#file-name').text(this.files[0].name)">
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary w-100 py-3 fw-bold shadow-sm mt-3" onclick="window.location='{{ route('admin.vendors.purchase_history') }}'">
                                <i class="las la-save me-1"></i> Finalize Record
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Panel -->
                <div class="card border-0 shadow-sm bg-soft-info p-3 mb-4">
                    <h6 class="text-uppercase fw-bold text-info mb-3 fs-10"><i class="las la-chart-bar me-1"></i> Live Calculation</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total (Net):</span>
                        <span class="fw-bold text-dark" id="summary-total">₹ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">GST Tax:</span>
                        <span class="fw-bold text-danger" id="summary-gst">₹ 0.00</span>
                    </div>
                    <hr class="my-2 border-info-subtle">
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="text-dark fw-bold">Grand Total:</span>
                        <span class="h4 fw-bold text-primary mb-0" id="summary-final">₹ 0.00</span>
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

        function calculate() {
            let qty = parseFloat($('#qty').val()) || 0;
            let unitPrice = parseFloat($('#unit_price').val()) || 0;
            let gstPercent = parseFloat($('#gst_percent').val()) || 0;

            let total = qty * unitPrice;
            let gstValue = total * (gstPercent / 100);
            let final = total + gstValue;

            $('#total_amount').val(total.toFixed(2));
            $('#final_amount').val(final.toFixed(2));
            
            $('#summary-total').text('₹' + total.toLocaleString(undefined, {minimumFractionDigits: 2}));
            $('#summary-gst').text('₹' + gstValue.toLocaleString(undefined, {minimumFractionDigits: 2}));
            $('#summary-final').text('₹' + final.toLocaleString(undefined, {minimumFractionDigits: 2}));
        }

        $('.calc-trigger').on('input change', function() {
            calculate();
        });

        $('#vendor-select').on('change', function() {
            if ($(this).val() === '+ Add New Vendor') {
                window.location = "{{ route('admin.vendors.add') }}";
            }
        });
    });
</script>
@endpush
