@extends('admin.layouts.app')

@section('title', 'Vendor Expense Reports')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0 text-dark">Vendor & Operations Expense Analytics</h3>
        <p class="text-muted mb-0">Monitor yearly and monthly expenditure across all production vendors.</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
            <i class="las la-file-excel"></i> Export Excel
        </button>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="cms-card">
            <div class="cms-card-header bg-white border-bottom py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Expense Ledger Summary</h5>
                    <div class="d-flex gap-2">
                         <select class="form-select form-select-sm border-0 bg-light px-3">
                            <option>All Vendors</option>
                            <option>Suresh Carpenter</option>
                            <option>Electric Solution</option>
                        </select>
                        <select class="form-select form-select-sm border-0 bg-light px-3">
                            <option>Year 2026</option>
                            <option>Year 2025</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="cms-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Vendor / Category</th>
                                <th>Total Purchases</th>
                                <th>Amt Paid</th>
                                <th>Amt Outstanding</th>
                                <th>Last Transaction</th>
                                <th class="text-end pe-4">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <h6 class="mb-0 fw-bold">Suresh Carpenter Works</h6>
                                    <span class="badge bg-soft-primary text-primary fs-11">Carpenter</span>
                                </td>
                                <td>15 Items</td>
                                <td class="fw-bold text-success">₹1,24,500</td>
                                <td class="fw-bold text-danger">₹8,000</td>
                                <td>15 Feb 2026</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-soft-secondary" title="Export vendor statement"><i class="las la-file-alt"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">
                                    <h6 class="mb-0 fw-bold">Electric Solution Ltd</h6>
                                    <span class="badge bg-soft-info text-info fs-11">Electrician</span>
                                </td>
                                <td>08 Items</td>
                                <td class="fw-bold text-success">₹45,200</td>
                                <td class="fw-bold text-muted">₹0</td>
                                <td>10 Jan 2026</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-soft-secondary" title="Export vendor statement"><i class="las la-file-alt"></i></button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td class="ps-4">GRAND TOTAL</td>
                                <td>23 Items</td>
                                <td class="text-success">₹1,69,700</td>
                                <td class="text-danger">₹8,000</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
