@php
    $admin = Auth::user();
    // Use persona if provided via route, otherwise fallback to logged in user
    $adminName = isset($persona) ? $persona : ($admin ? $admin->name : 'Department Partner');
    $adminImage = "https://ui-avatars.com/api/?name=" . urlencode($adminName) . "&background=FF5A00&color=fff";
    $segment = Request::segment(1);
    $roleName = ucfirst($segment) . ' Dashboard';
@endphp

<div class="topbar d-print-none">
    <div class="container-fluid">
        <nav class="topbar-custom d-flex justify-content-between" id="topbar-custom">
            
            <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                <li>
                    <button class="nav-link mobile-menu-btn nav-icon" id="togglemenu">
                        <i class="las la-bars"></i>
                    </button>
                </li>
                <li class="mx-3 welcome-text">
                    <h3 class="mb-0 fw-bold text-truncate text-primary">{{ $roleName }}</h3>
                </li>
            </ul>

            <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                
                <!-- Notification Bell -->
                <li class="dropdown topbar-item">
                    <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-bell text-secondary fs-22"></i>
                        <span class="badge bg-danger rounded-pill position-absolute" style="top: 10px; right: -5px; font-size: 10px; padding: 2px 5px;">1</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end py-0 shadow-lg border-0" style="width: 320px;">
                        <div class="p-3 bg-primary text-white rounded-top d-flex justify-content-between align-items-center">
                             <h6 class="mb-0 fw-bold text-white">Notifications</h6>
                            <span class="badge bg-white text-primary">1 New</span>
                        </div>
                        <div class="p-2">
                            <a href="#" class="dropdown-item px-3 py-2 border-bottom text-wrap">
                                <span class="text-dark fw-bold d-block fs-13">Welcome Back</span>
                                <span class="text-muted fs-11 d-block mb-1">Your assigned tasks have been synced.</span>
                            </a>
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
                        <img src="{{ $adminImage }}" alt="Profile" class="thumb-lg rounded-circle header-profile-image border">
                    </a>
                    
                    <div class="dropdown-menu dropdown-menu-end py-0 shadow-lg border-0">
                        <div class="d-flex align-items-center dropdown-item py-3 bg-light rounded-top">
                            <div class="flex-shrink-0">
                                <img src="{{ $adminImage }}" alt="Profile" class="thumb-md rounded-circle header-profile-image">
                            </div>
                            <div class="flex-grow-1 ms-2 text-truncate align-self-center">
                                <h6 class="my-0 fw-bold text-dark fs-13 header-username">{{ $adminName }}</h6>
                                <small class="text-muted fs-11 text-uppercase">Active Session</small>
                            </div>
                        </div>
                        
                        <div class="dropdown-divider mt-0 mb-0"></div>
                        <a href="javascript:void(0)" onclick="window.close()" class="dropdown-item text-danger py-3 rounded-bottom fw-bold text-center">
                            Exit System
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</div>
