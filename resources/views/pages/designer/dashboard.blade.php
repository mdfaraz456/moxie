@extends('pages.layouts.app')
@section('title', 'Designer Dashboard')

@push('styles')
<style>
    .minimal-card { border-radius: 16px; border: 1px solid rgba(0,0,0,0.05); background: #fff; transition: all 0.3s ease; }
    .minimal-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .stat-circle { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .project-row { transition: all 0.2s; border-radius: 12px; margin-bottom: 8px; border: 1px solid transparent; }
    .project-row:hover { background: #f8f9fa; border-color: #eee; }
    .dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; }
</style>
@endpush

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-12">
        <h3 class="fw-bold mb-1">Creative Studio Hub</h3>
        <p class="text-muted mb-0">Overview of your ongoing design projects and performance.</p>
    </div>
</div>

{{-- SIMPLE STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="minimal-card p-3 d-flex align-items-center">
            <div class="stat-circle bg-soft-primary text-primary me-3"><i class="las la-clock"></i></div>
            <div>
                <h4 class="fw-bold mb-0">05</h4>
                <small class="text-muted fw-bold text-uppercase fs-10">Active Tasks</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="minimal-card p-3 d-flex align-items-center">
            <div class="stat-circle bg-soft-warning text-warning me-3"><i class="las la-tools"></i></div>
            <div>
                <h4 class="fw-bold mb-0">02</h4>
                <small class="text-muted fw-bold text-uppercase fs-10">Revisions</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="minimal-card p-3 d-flex align-items-center">
            <div class="stat-circle bg-soft-danger text-danger me-3"><i class="las la-exclamation-circle"></i></div>
            <div>
                <h4 class="fw-bold mb-0">01</h4>
                <small class="text-muted fw-bold text-uppercase fs-10">Urgent</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="minimal-card p-3 d-flex align-items-center">
            <div class="stat-circle bg-soft-success text-success me-3"><i class="las la-check-circle"></i></div>
            <div>
                <h4 class="fw-bold mb-0">12</h4>
                <small class="text-muted fw-bold text-uppercase fs-10">Completed</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- CURRENT PROJECTS LIST --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="las la-list text-primary"></i> Current Design Queue</h5>
                <a href="{{ route('designer.queue') }}" class="btn btn-sm btn-dark px-3 rounded-pill fw-bold">View Full Queue</a>
            </div>
            <div class="card-body p-3">
                
                @php
                    $dashboard_tasks = [
                        ['client'=>'Samsung Automation', 'expo'=>'Tech Expo 2026', 'status'=>'In Progress', 'type'=>'Fresh', 'priority'=>'Urgent'],
                        ['client'=>'Nestle India', 'expo'=>'FMCG Summit', 'status'=>'Revision Needed', 'type'=>'Modification', 'priority'=>'Normal'],
                        ['client'=>'Tesla Motors', 'expo'=>'Auto Expo 2026', 'status'=>'Started', 'type'=>'Fresh', 'priority'=>'High'],
                    ];
                @endphp

                @foreach($dashboard_tasks as $t)
                <div class="project-row p-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="fw-bold mb-0 text-dark">{{ $t['client'] }}</h6>
                            <small class="text-muted">{{ $t['expo'] }}</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <span class="badge {{ $t['status'] == 'Revision Needed' ? 'bg-soft-warning text-warning' : 'bg-soft-primary text-primary' }} rounded-pill px-3 fs-11 fw-bold">
                                {{ $t['status'] }}
                            </span>
                        </div>
                        <div class="col-md-2 text-center">
                            <small class="fw-bold {{ $t['priority'] == 'Urgent' ? 'text-danger' : 'text-muted' }}">
                                <i class="las la-circle fs-8 me-1 {{ $t['priority'] == 'Urgent' ? 'text-danger' : 'text-success' }}"></i> {{ $t['priority'] }}
                            </small>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('designer.queue') }}" class="btn btn-sm btn-light rounded-circle shadow-none"><i class="las la-angle-right"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- SIDE FEED --}}
    <div class="col-lg-4">
        {{-- LATEST NOTES --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0 text-primary">Sales Feed & Notes</h6>
            </div>
            <div class="card-body p-3">
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 py-3 border-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold text-dark fs-12">Deepak (Ops)</span>
                            <small class="text-muted">2h ago</small>
                        </div>
                        <p class="text-muted fs-12 mb-0">"Check the height for Samsung booth. Client wants it 5m precisely."</p>
                    </div>
                    <div class="list-group-item px-0 py-3 border-0 border-top">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold text-dark fs-12">Rahul J. (Sales)</span>
                            <small class="text-muted">10:00 AM</small>
                        </div>
                        <p class="text-muted fs-12 mb-0">"Revised quote sent for LG project. Keep the render ready."</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- QUICK TIPS --}}
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute end-0 bottom-0 opacity-10" style="font-size: 80px; margin: -20px;">
                    <i class="las la-lightbulb"></i>
                </div>
                <h6 class="fw-bold text-white-50 text-uppercase fs-10 mb-3">Designer Tip</h6>
                <p class="fs-13 fw-bold mb-0">"Use 4k textures only for close-up shots to save on render time."</p>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="liveToast" class="toast align-items-center text-white bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex w-100 p-2">
            <div class="toast-body fw-bold flex-grow-1" id="toast-msg">Action Completed!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function triggerToast(msg) {
        $('#toast-msg').text(msg);
        new bootstrap.Toast(document.getElementById('liveToast')).show();
    }
</script>
@endpush
