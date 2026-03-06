@php
    $admin = Auth::user();
    // Use persona if provided via route, otherwise fallback to logged in user
    $adminName = isset($persona) ? $persona : ($admin->name ?? 'Admin');
    $adminImage = "https://ui-avatars.com/api/?name=" . urlencode($adminName) . "&background=FF5A00&color=fff";
@endphp

<div class="topbar d-print-none">
    @if(session()->has('impersonator_id'))
    <div class="bg-danger text-white text-center py-1 px-3 d-flex justify-content-center align-items-center shadow-sm" style="font-size: 13px;">
        <i class="las la-user-ninja fs-16 me-2"></i>
        <span><strong>God Mode Active:</strong> You are impersonating <strong>{{ $admin->name }}</strong> ({{ str_replace('_', ' ', $admin->user_type) }}).</span>
        <a href="{{ route('impersonate.stop') }}" class="btn btn-dark btn-sm ms-3 py-0 px-2 fw-bold border-0 shadow-sm" style="font-size:11px;">Return to Admin</a>
    </div>
    @endif
    <div class="container-fluid">
        <nav class="topbar-custom d-flex justify-content-between" id="topbar-custom">
            
            <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                <li>
                    <button class="nav-link mobile-menu-btn nav-icon" id="togglemenu">
                        <i class="las la-bars"></i>
                    </button>
                </li>
                <li class="mx-3 welcome-text">
                    <h3 class="mb-0 fw-bold text-truncate text-primary">CRM DASHBOARD</h3>
                </li>
            </ul>

            <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                
                <!-- Notification Bell -->
                <li class="dropdown topbar-item">
                    <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-bell text-secondary fs-22"></i>
                        <span class="badge bg-danger rounded-pill position-absolute" style="top: 10px; right: -5px; font-size: 10px; padding: 2px 5px;">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end py-0 shadow-lg border-0" style="width: 320px;">
                        <div class="p-3 bg-danger text-white rounded-top d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold text-white"><i class="las la-exclamation-circle border border-white rounded-circle p-1 me-1"></i> Missed Follow-ups</h6>
                            <span class="badge bg-white text-danger">3 Critical</span>
                        </div>
                        <div class="p-2" style="max-height: 300px; overflow-y: auto;">
                            <!-- Alert Item -->
                            <a href="#" class="dropdown-item px-3 py-2 border-bottom text-wrap">
                                <span class="text-danger fw-bold d-block fs-13"><i class="las la-exclamation-triangle"></i> Tesla Motors</span>
                                <span class="text-muted fs-11 d-block mb-1">Stall Design - Auto Expo 2026</span>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-soft-dark text-dark fs-10">Sales: Sonia G.</span>
                                    <span class="text-danger fs-11 fw-bold">2 days overdue</span>
                                </div>
                            </a>
                            <!-- Alert Item -->
                            <a href="#" class="dropdown-item px-3 py-2 border-bottom text-wrap bg-soft-warning bg-opacity-25">
                                <span class="text-danger fw-bold d-block fs-13"><i class="las la-exclamation-triangle"></i> Kia India</span>
                                <span class="text-muted fs-11 d-block mb-1">Quotation Follow-up</span>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-soft-dark text-dark fs-10">Sales: Rahul J.</span>
                                    <span class="text-danger fs-11 fw-bold">Yesterday</span>
                                </div>
                            </a>
                        </div>
                        <div class="p-2 text-center bg-light rounded-bottom">
                            <a href="#" class="text-primary fw-bold text-decoration-none small">View All Lead Alerts <i class="las la-arrow-right"></i></a>
                        </div>
                    </div>
                </li>

                <li class="topbar-item">
                    <a class="nav-link nav-icon" href="javascript:void(0);" id="light-dark-mode">
                        <i class="las la-moon dark-mode fs-22"></i>
                        <i class="las la-sun light-mode fs-22"></i>
                    </a>
                </li>

                <li class="dropdown topbar-item">
                    <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ $adminImage }}" alt="Profile" class="thumb-lg rounded-circle header-profile-image border border-primary shadow-sm">
                    </a>
                    
                    <div class="dropdown-menu dropdown-menu-end py-0 shadow-lg border-0">
                        <div class="d-flex align-items-center dropdown-item py-3 bg-light rounded-top">
                            <div class="flex-shrink-0">
                                <img src="{{ $adminImage }}" alt="Profile" class="thumb-md rounded-circle header-profile-image">
                            </div>
                            <div class="flex-grow-1 ms-2 text-truncate align-self-center">
                                <h6 class="my-0 fw-bold text-dark fs-13 header-username">{{ $adminName }}</h6>
                                <small class="text-muted fs-11 text-uppercase">{{ $admin->email }}</small>
                            </div>
                        </div>
                        
                        <div class="dropdown-divider mt-0"></div>
                        <small class="text-muted px-3 pb-1 d-block text-uppercase fs-10 fw-bold">Management</small>
                        
                        <a class="dropdown-item py-2" href="{{ route('admin.profile') }}">
                            My Profile
                        </a>
                        <a class="dropdown-item py-2" href="#">
                            Change Password
                        </a>

                        <small class="text-muted px-3 pb-1 d-block mt-2 text-uppercase fs-10 fw-bold">System</small>
                        <a class="dropdown-item py-2" href="{{ route('admin.users.index') }}">
                            Access Control
                        </a>

                        <div class="dropdown-divider mb-0"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-3 rounded-bottom fw-bold">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</div>
