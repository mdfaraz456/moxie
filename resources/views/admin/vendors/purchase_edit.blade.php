@extends('admin.layouts.app')
@section('title', 'Edit Purchase Record')

@section('content')

<div id="form-view-section" class="section-fade">
    <form id="purchaseForm">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h3 class="fw-bold m-0 text-dark">Edit Purchase Record</h3>
                <p class="text-muted small mb-0">Updating transaction ID: <strong>PUR-{{ $id }}</strong></p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.vendors.purchase_history') }}" class="btn btn-light border shadow-sm fw-bold" data-bs-toggle="tooltip" title="Discard changes and return">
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
                                    <div class="input-group" data-bs-toggle="tooltip" title="Supplier identity">
                                        <span class="input-group-text bg-soft-primary border-primary-subtle"><i class="las la-user-tie text-primary"></i></span>
                                        <select class="form-select shadow-none border-primary-subtle" id="vendor-select">
                                            <option>Suresh Carpenter Works</option>
                                            <option selected>Modern Fabricators Ltd</option>
                                            <option>Jai Hind Printers</option>
                                            <option>+ Add New Vendor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark fs-13">Vendor Category <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Work category">
                                        <span class="input-group-text bg-soft-info border-info-subtle"><i class="las la-tags text-info"></i></span>
                                        <select class="form-select shadow-none border-info-subtle">
                                            <option>Carpenter</option>
                                            <option>Electrician</option>
                                            <option>Printer</option>
                                            <option selected>Fabricator</option>
                                            <option>Transporter</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-dark fs-13">Item Purchased <span class="text-danger">*</span></label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Description of work">
                                        <span class="input-group-text bg-soft-secondary border-secondary-subtle"><i class="las la-tools text-secondary"></i></span>
                                        <input type="text" class="form-control shadow-none border-secondary-subtle" value="Structural Steel Beams (12 Inch)">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">Quantity</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Units count">
                                        <span class="input-group-text bg-soft-warning border-warning-subtle"><i class="las la-clipboard-list text-warning"></i></span>
                                        <input type="number" class="form-control shadow-none border-warning-subtle calc-trigger" id="qty" value="15">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">Unit Price</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Price per unit">
                                        <span class="input-group-text bg-soft-success border-success-subtle"><i class="las la-rupee-sign text-success"></i></span>
                                        <input type="number" class="form-control shadow-none border-success-subtle calc-trigger" id="unit_price" value="4500.00">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark fs-13">Total Amount</label>
                                    <div class="input-group" data-bs-toggle="tooltip" title="Base total">
                                        <span class="input-group-text bg-soft-dark border-dark-subtle"><i class="las la-calculator text-dark"></i></span>
                                        <input type="text" class="form-control bg-light shadow-none border-dark-subtle" id="total_amount" readonly value="67500.00">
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
                                    <div class="input-group" data-bs-toggle="tooltip" title="Tax slab">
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
                                    <div class="input-group input-group-lg" data-bs-toggle="tooltip" title="Final grand total">
                                        <span class="input-group-text bg-soft-success text-success fw-bold border-success"><i class="las la-check-double me-1"></i> ₹</span>
                                        <input type="text" class="form-control fw-bold shadow-none text-success border-success" id="final_amount" readonly value="79650.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Remarks -->
                <div class="cms-card mb-4">
                    <div class="cms-card-header card-header-toggle" data-bs-toggle="collapse" href="#remarksCollapse">
                        <h5 class="cms-card-title"><i class="las la-comment-alt me-1 text-secondary"></i> Audit Remarks</h5>
                        <i class="las la-angle-down float-end"></i>
                    </div>
                    <div id="remarksCollapse" class="collapse show">
                        <div class="cms-card-body p-0">
                            <div class="input-group">
                                <span class="input-group-text bg-soft-secondary border-0 align-items-start pt-3"><i class="las la-pen-nib text-secondary fs-5"></i></span>
                                <textarea class="form-control border-0 shadow-none p-3" rows="3" placeholder="Notes for this update..." data-bs-toggle="tooltip" title="Update remarks">Beams for the main pavilion structure. Premium grade steel.</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 sticky-column">
                <!-- Card 4: Update Status -->
                <div class="cms-card mb-4 border-warning shadow-sm">
                    <div class="cms-card-header bg-warning card-header-toggle" data-bs-toggle="collapse" href="#statusCollapse">
                        <h5 class="cms-card-title text-dark fw-bold"><i class="las la-edit me-1"></i> Update Status</h5>
                        <i class="las la-angle-down float-end text-dark"></i>
                    </div>
                    <div id="statusCollapse" class="collapse show">
                        <div class="cms-card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Date of Purchase</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Transaction date">
                                    <span class="input-group-text bg-soft-primary border-primary-subtle"><i class="las la-calendar-day text-primary"></i></span>
                                    <input type="date" class="form-control shadow-none border-primary-subtle" value="2026-02-15">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Payment Status</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Financial status">
                                    <span class="input-group-text bg-soft-warning border-warning-subtle"><i class="las la-info-circle text-warning"></i></span>
                                    <select class="form-select shadow-none border-warning-subtle">
                                        <option selected>Paid</option>
                                        <option>Unpaid</option>
                                        <option>Advance Given</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Payment Mode</label>
                                <div class="input-group" data-bs-toggle="tooltip" title="Payment method">
                                    <span class="input-group-text bg-soft-secondary border-secondary-subtle"><i class="las la-wallet text-secondary"></i></span>
                                    <select class="form-select shadow-none border-secondary-subtle">
                                        <option>Cash</option>
                                        <option selected>UPI</option>
                                        <option>Bank Transfer</option>
                                        <option>Cheque</option>
                                    </select>
                                </div>
                            </div>
                            <hr class="my-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark fs-13">Linked Invoice</label>
                                <div class="d-flex align-items-center p-2 bg-light rounded border border-dashed mb-2">
                                    <i class="las la-file-pdf fs-2 text-danger me-2"></i>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="small fw-bold text-truncate">steel_invoice_4423.pdf</div>
                                        <div class="fs-10 text-muted">Uploaded on 15 Feb 2026</div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-soft-danger border" onclick="alert('File removed')" title="Remove"><i class="las la-trash"></i></button>
                                </div>
                                <div class="border rounded p-2 text-center bg-white border-dashed cursor-pointer" onclick="$('#invoice-file').click()" data-bs-toggle="tooltip" title="Replace current file">
                                    <i class="las la-plus-circle text-primary me-1"></i> <span class="small fw-bold text-primary">Upload New</span>
                                    <input type="file" id="invoice-file" class="d-none" onchange="$('#file-name-new').text(this.files[0].name)">
                                    <div class="fs-10 text-muted" id="file-name-new"></div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-dark w-100 py-3 fw-bold shadow-sm" onclick="window.location='{{ route('admin.vendors.purchase_history') }}'">
                                <i class="las la-sync me-1"></i> Update Transaction
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Breakdown Panel -->
                <div class="card border-0 shadow-sm bg-light p-3 mb-4">
                    <h6 class="text-uppercase fw-bold text-secondary mb-3 fs-10"><i class="las la-clipboard me-1"></i> Financial Summary</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Sub-Total:</span>
                        <span class="fw-bold text-dark" id="summary-total">₹ 67,500.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">GST (18%):</span>
                        <span class="fw-bold text-danger" id="summary-gst">₹ 12,150.00</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="text-dark fw-bold">Grand Total:</span>
                        <span class="h4 fw-bold text-primary mb-0" id="summary-final">₹ 79,650.00</span>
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
        
        // Initial calc
        calculate();
    });
</script>
@endpush
