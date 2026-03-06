@extends('pages.layouts.app')
@section('title', 'Purchase & Expense Recording')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h4 class="fw-bold mb-0">Record Project Purchase / Expense</h4>
        <p class="text-muted mb-0 fs-13">Link every penny spent to an active exhibition project for precise P&L tracking.</p>
    </div>
    <div class="col-md-4 text-md-end mt-2 mt-md-0">
        <button class="btn btn-outline-primary fw-bold" onclick="$('#recentPurchasesCard').get(0).scrollIntoView({behavior: 'smooth'});">
            <i class="las la-history"></i> Recent Records
        </button>
    </div>
</div>

<div class="row">
    <!-- Purchase Form -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 border-top border-4 border-primary">
            <div class="card-body p-4">
                <form id="purchaseLogForm">
                    <div class="row g-4">
                        <!-- Project Link -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">1. Select Exhibition / Project <span class="text-danger">*</span></label>
                            <select class="form-select border-primary bg-soft-primary bg-opacity-10" required>
                                <option value="">-- Search Project --</option>
                                <option>Samsung India - Tech Expo 2026</option>
                                <option>Reliance Retail - FMCG Summit</option>
                                <option>Nestle Ltd - Retail Expo</option>
                                <option>Tesla Motors - Auto Expo</option>
                            </select>
                            <div class="form-text fs-11">Essential for project profitability calculation.</div>
                        </div>

                        <!-- Vendor Link -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">2. Select Vendor / Beneficiary <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select class="form-select" required>
                                    <option value="">-- Choose Vendor --</option>
                                    <option>Star Logistics & Cargo</option>
                                    <option>Modern Carpentry Solutions</option>
                                    <option>Bright LED & Electricals</option>
                                    <option>Express Printing Services</option>
                                </select>
                                <button class="btn btn-outline-secondary" type="button" title="Add Temporary Vendor"><i class="las la-plus"></i></button>
                            </div>
                        </div>

                        <!-- Expense Category -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">3. Category</label>
                            <select class="form-select">
                                <option>Carpenter / Production</option>
                                <option>Logistics / Transport</option>
                                <option>Electrical / Lighting</option>
                                <option>Printing / Graphics</option>
                                <option>On-site Staff / Labor</option>
                                <option>Miscellaneous</option>
                            </select>
                        </div>

                        <!-- Item / Description -->
                        <div class="col-md-8">
                            <label class="form-label fw-bold">4. What was purchased? <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="e.g. 12x LED modules, 2-ton truck hire, etc." required>
                        </div>

                        <!-- Financials -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold">5. Net Amount (Excl. GST) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" class="form-control fw-bold" id="net_amount" placeholder="0.00" oninput="calculateTotal()" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">6. GST (%)</label>
                            <select class="form-select" id="gst_perc" onchange="calculateTotal()">
                                <option value="0">0% (Exempt)</option>
                                <option value="5">5%</option>
                                <option value="12">12%</option>
                                <option value="18" selected>18% (Standard)</option>
                                <option value="28">28%</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">7. Total Amount (Incl. GST)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">₹</span>
                                <input type="text" class="form-control fw-bold bg-light text-primary" id="total_amount" readonly value="0.00">
                            </div>
                        </div>

                        <!-- Payment & Proof -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">8. Payment Mode Requested</label>
                            <div class="d-flex gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pay_mode" id="bank" checked>
                                    <label class="form-check-label" for="bank">Bank/NEFT</label>
                                </div>
                                <div class="form-check mx-2">
                                    <input class="form-check-input" type="radio" name="pay_mode" id="upi">
                                    <label class="form-check-label" for="upi">UPI/Mobile</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pay_mode" id="cash">
                                    <label class="form-check-label" for="cash">Petty Cash</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">9. Upload Invoice / Bill Copy <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" accept="image/*,.pdf" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Remarks / Internal Notes</label>
                            <textarea class="form-control" rows="2" placeholder="Any specific instruction for the accounts team?"></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-16 shadow-lg">
                                <i class="las la-file-invoice"></i> RECORD PURCHASE & NOTIFY ACCOUNTS
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Summary Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4 bg-dark text-white">
            <div class="card-body p-4">
                <h6 class="text-white-50 text-uppercase fs-11 fw-bold mb-3">Project Budget Utilization</h6>
                <div class="mb-3">
                    <label class="fs-13 text-white-50 mb-1">Samsung Tech Expo 2026</label>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>Spent: ₹ 4.5L</span>
                        <span>Budget: ₹ 11.0L</span>
                    </div>
                    <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                        <div class="progress-bar bg-info" style="width: 41%;"></div>
                    </div>
                </div>
                <hr class="opacity-10">
                <div class="text-center">
                    <p class="fs-12 text-white-50 mb-0">Total Purchases Recorded Today</p>
                    <h3 class="fw-bold mb-0">₹ 84,200</h3>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0">Compliance Reminder</h6>
            </div>
            <div class="card-body fs-13">
                <div class="d-flex gap-2 mb-3">
                    <i class="las la-info-circle text-primary fs-20"></i>
                    <p class="mb-0 text-muted">All vendor payments above ₹ 5,000 must be made via <strong>Bank Transfer</strong>. Mobile/Cash only for small logistics or site labor.</p>
                </div>
                <div class="d-flex gap-2">
                    <i class="las la-exclamation-triangle text-warning fs-20"></i>
                    <p class="mb-0 text-muted">A clear, legible photo of the <strong>Signed Invoice</strong> is mandatory for verification by the Accounts team.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Records Table -->
<div class="row mt-5" id="recentPurchasesCard">
    <div class="col-12">
        <div class="cms-card">
            <div class="cms-card-header bg-light">
                <h5 class="cms-card-title"><i class="las la-table"></i> Recent Purchase History</h5>
                <a href="#" class="btn btn-xs btn-outline-dark">Export CSV</a>
            </div>
            <div class="cms-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-soft-secondary">
                            <tr class="fs-12 text-uppercase text-muted fw-bold">
                                <th class="ps-4">Date</th>
                                <th>Project</th>
                                <th>Vendor</th>
                                <th>Item / Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="fs-13">
                            <tr>
                                <td class="ps-4">24 Feb, 2:15 PM</td>
                                <td class="fw-bold">Samsung India</td>
                                <td>Modern Carpentry</td>
                                <td>Main Structure Wood Supply</td>
                                <td class="fw-bold">₹ 42,500</td>
                                <td><span class="badge bg-soft-warning text-warning border border-warning">Ref No: #8821 (Unpaid)</span></td>
                                <td class="text-end pe-4"><button class="btn btn-sm btn-soft-primary"><i class="las la-eye"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function calculateTotal() {
        let net = parseFloat($('#net_amount').val()) || 0;
        let gst = parseInt($('#gst_perc').val()) || 0;
        let gstAmt = net * gst / 100;
        const total = net + gstAmt;
        $('#total_amount').val(total.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
    }

    // Activated Form Handler
    $('#purchaseLogForm').on('submit', function(e) {
        e.preventDefault();
        alert('Expense recorded. Verification request sent to Accounts department.');
        this.reset();
        calculateTotal(); // Call calculateTotal to reset the total amount display
    });
</script>

@endsection
