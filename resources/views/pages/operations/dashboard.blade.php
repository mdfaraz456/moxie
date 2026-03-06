@extends('pages.layouts.app')
@section('title', 'Operations Command Center')

@push('styles')
<style>
    .ops-stat { padding: 25px; border-radius: 12px; transition: transform 0.2s; position: relative; overflow: hidden; background: white; border: 1px solid #e5e7eb; }
    .ops-stat:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .stat-bg-icon { position: absolute; right: -20px; bottom: -20px; font-size: 110px; opacity: 0.05; transform: rotate(-15deg); color: #1e293b;}
    .ops-progress { height: 8px; border-radius: 4px; background: #e2e8f0; overflow: hidden; }
    .project-card { border-left: 5px solid #1e293b; background: #fdfdfd; }
    .project-card.status-ongoing { border-color: #3b82f6; }
    .project-card.status-urgent { border-color: #ef4444; }
    .project-card.status-success { border-color: #10b981; }
</style>
@endpush

@section('content')
<div class="row mb-4 bg-primary text-white p-4 rounded mx-1 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #1e293b, #334155) !important;">
    <div class="position-absolute end-0 top-0 opacity-10" style="font-size: 180px; transform: rotate(-15deg); margin-top: -40px; margin-right: -40px;">
        <i class="las la-cog"></i>
    </div>
    <div class="col-12 position-relative">
        <h3 class="fw-bold mb-1"><i class="las la-industry"></i> Production & Operations Command</h3>
        <p class="text-white-50 mb-0 fs-14">Welcome, {{ $persona ?? 'Operations Lead' }}. Monitoring live site execution, logistics, and production procurement.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="ops-stat">
            <i class="las la-project-diagram stat-bg-icon"></i>
            <h6 class="text-uppercase fw-bold text-muted fs-11 mb-2">Active Stall Projects</h6>
            <h2 class="fw-bold mb-0 text-dark">04</h2>
            <span class="fs-12 text-primary fw-bold"><i class="las la-truck"></i> 2 In Transit to Venue</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="ops-stat">
            <i class="las la-user-tag stat-bg-icon"></i>
            <h6 class="text-uppercase fw-bold text-muted fs-11 mb-2">Deployed Vendors</h6>
            <h2 class="fw-bold mb-0 text-dark">12</h2>
            <span class="fs-12 text-success fw-bold"><i class="las la-check-circle"></i> All Active on Site</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="ops-stat">
            <i class="las la-receipt stat-bg-icon"></i>
            <h6 class="text-uppercase fw-bold text-muted fs-11 mb-2">Expenses Verify Pending</h6>
            <h2 class="fw-bold mb-0 text-danger">₹ 1.8L</h2>
            <span class="fs-12 text-danger fw-bold"><i class="las la-exclamation-triangle"></i> 3 Bills Awaiting Audit</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="ops-stat">
            <i class="las la-calendar-check stat-bg-icon"></i>
            <h6 class="text-uppercase fw-bold text-muted fs-11 mb-2">Handovers This Week</h6>
            <h2 class="fw-bold mb-0 text-dark">03</h2>
            <span class="fs-12 text-muted fw-bold">Success Rate: 100%</span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Active Projects Hub -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white pb-3 pt-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="las la-map-marker-alt text-primary"></i> Live Execution Monitor</h5>
                <a href="{{ route('operations.projects') }}" class="btn btn-xs btn-outline-dark fw-bold">Full Management View</a>
            </div>
            <div class="card-body p-4">
                
                <!-- Project 1: Urgent -->
                <div class="project-card status-urgent p-3 rounded shadow-sm mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold text-dark mb-0 fs-16">Retail India Expo - Reliance Hub</h6>
                            <span class="fs-12 text-muted fw-bold"><i class="las la-user-tie"></i> Site Lead: Suraj K. | Delhi Venue</span>
                        </div>
                        <span class="badge bg-danger shadow-sm text-uppercase fs-11 px-3 py-2">URGENT: 12H TO POSSESSION</span>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between fs-12 fw-bold text-muted mb-1">
                                <span>SITE EXECUTION PROGRESS</span>
                                <span>85%</span>
                            </div>
                            <div class="ops-progress">
                                <div class="progress-bar bg-danger" style="width: 85%"></div>
                            </div>
                            <small class="text-danger mt-1 d-block fw-bold fs-11 italic"><i class="las la-info-circle"></i> Waiting for final graphics installation.</small>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-sm btn-dark fw-bold shadow-sm px-3" onclick="triggerToast('Opening Site Log for Reliance...')">View Live Logs</button>
                        </div>
                    </div>
                </div>

                <!-- Project 2: Ongoing -->
                <div class="project-card status-ongoing p-3 rounded shadow-sm mb-0">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold text-dark mb-0 fs-16">Tech Expo 2026 - Samsung Stall</h6>
                            <span class="fs-12 text-muted fw-bold"><i class="las la-user-tie"></i> Site Lead: Deepak S. | Mumbai Venue</span>
                        </div>
                        <span class="badge bg-primary shadow-sm text-uppercase fs-11 px-3 py-2">Production Phase</span>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between fs-12 fw-bold text-muted mb-1">
                                <span>PRODUCTION PROGRESS</span>
                                <span>40%</span>
                            </div>
                            <div class="ops-progress">
                                <div class="progress-bar bg-primary" style="width: 40%"></div>
                            </div>
                            <small class="text-muted mt-1 d-block fs-11 italic">Fabrication started at Factory (Bhiwandi).</small>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-sm btn-outline-dark fw-bold shadow-sm px-3">View Site Plan</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Right Task Sidebar -->
    <div class="col-lg-5">
        
        <!-- Expenditure Verifier -->
        <div class="card border-0 shadow-sm mb-4 border-top border-4 border-danger">
            <div class="card-header bg-white pb-3 pt-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Awaiting Operational Audit (Bills)</h6>
                <span class="badge bg-soft-danger text-danger border border-danger">3 Alerts</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush fs-13">
                    <div class="list-group-item p-3 d-flex justify-content-between align-items-center bg-soft-light">
                        <div>
                            <div class="fw-bold text-dark">Ravi Woodworks - Bill #501</div>
                            <div class="text-muted fs-11">Total: ₹ 45,000 | Reliance Project</div>
                        </div>
                        <a href="{{ route('operations.purchases') }}" class="btn btn-xs btn-danger fw-bold"><i class="las la-check-circle"></i> Verify & Push to Acc.</a>
                    </div>
                    <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark">BlueDart - Bill #1090</div>
                            <div class="text-muted fs-11">Total: ₹ 22,000 | IT Summit Logistics</div>
                        </div>
                        <a href="{{ route('operations.purchases') }}" class="btn btn-xs btn-outline-danger fw-bold">Verify Bill</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Procurement Quick Tool -->
        <div class="card border-0 shadow-sm border-dark border-top border-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0"><i class="las la-plus-circle text-primary"></i> Rapid Expense Entry</h6>
            </div>
            <div class="card-body">
                <form id="quickExp" onsubmit="event.preventDefault(); triggerToast('Expense Logged & Synced with Account Dept.')">
                    <div class="mb-3">
                        <label class="fs-11 fw-bold text-muted text-uppercase mb-1">Select Project</label>
                        <select class="form-select border-dark fs-13" required>
                            <option value="">-- Choose Project --</option>
                            <option>Reliance Retail Expo</option>
                            <option>Samsung Automation</option>
                            <option>Infosys Tech Booth</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="fs-11 fw-bold text-muted text-uppercase mb-1">Vendor/Item</label>
                            <input type="text" class="form-control border-dark fs-13" placeholder="Vendor or Description" required>
                        </div>
                        <div class="col-4">
                            <label class="fs-11 fw-bold text-muted text-uppercase mb-1">Total ₹</label>
                            <input type="number" class="form-control border-dark fs-13" placeholder="0.00" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold shadow-sm">Submit to Verifier Queue</button>
                    <div class="text-center mt-2">
                        <a href="{{ route('operations.purchases') }}" class="fs-11 fw-bold text-primary">Go to Full Purchasing Portal <i class="las la-arrow-right"></i></a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- Global Simple Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex w-100 p-2">
            <div class="toast-body fw-bold flex-grow-1" id="toast-msg">
                Action Completed!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function triggerToast(msg) {
        $('#toast-msg').text(msg);
        var t = new bootstrap.Toast(document.getElementById('liveToast'));
        t.show();
    }
</script>
@endpush
