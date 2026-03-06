@extends('admin.layouts.app')

@section('title', 'Sales Performance Reports')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h3 class="fw-bold mb-0">Sales Performance Analytics</h3>
        <p class="text-muted mb-0">Track monthly and yearly conversion rates and revenue targets.</p>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
            <i class="las la-file-download"></i> Export Master Report
        </button>
    </div>
</div>

<div class="cms-card mb-4">
    <div class="cms-card-body p-3">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Select Sales Person</label>
                <select class="form-select border-0 bg-light">
                    <option>All Sales Team</option>
                    <option>Rahul J.</option>
                    <option>Amit K.</option>
                    <option>Sonia G.</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Time Period</label>
                <select class="form-select border-0 bg-light">
                    <option>Current Year (2026)</option>
                    <option>Last 6 Months</option>
                    <option>Last Month</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-dark w-100 fw-bold">Generate Analytics</button>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="cms-card">
            <div class="cms-card-header">
                <h5 class="cms-card-title"><i class="las la-chart-line me-1"></i> Revenue Breakdown by Team Member</h5>
            </div>
            <div class="cms-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Sales Executive</th>
                                <th>Total Leads</th>
                                <th>Converted</th>
                                <th>Revenue Generated</th>
                                <th>Target Achieved</th>
                                <th class="text-end pe-4">Full Report</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:30px; height:30px;">RJ</div>
                                        <span class="fw-bold">Rahul J.</span>
                                    </div>
                                </td>
                                <td>45</td>
                                <td><span class="badge bg-soft-success text-success">12 (26%)</span></td>
                                <td class="fw-bold">₹15,40,000</td>
                                <td>
                                    <div class="progress" style="height: 6px; width: 100px;">
                                        <div class="progress-bar bg-success" style="width: 75%;"></div>
                                    </div>
                                    <small class="text-muted">75% of 20L</small>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light border"><i class="las la-download"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-soft-info text-info rounded-circle d-flex align-items-center justify-content-center" style="width:30px; height:30px;">AK</div>
                                        <span class="fw-bold">Amit K.</span>
                                    </div>
                                </td>
                                <td>38</td>
                                <td><span class="badge bg-soft-success text-success">08 (21%)</span></td>
                                <td class="fw-bold">₹9,20,000</td>
                                <td>
                                    <div class="progress" style="height: 6px; width: 100px;">
                                        <div class="progress-bar bg-warning" style="width: 46%;"></div>
                                    </div>
                                    <small class="text-muted">46% of 20L</small>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light border"><i class="las la-download"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
