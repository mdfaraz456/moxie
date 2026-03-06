<div class="startbar d-print-none">
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <span class="large-logo">
                <h3 class="fw-bold mb-0 text-primary" style="letter-spacing: 1px; font-size: 24px;">CRM DASHBOARD</h3>
            </span>
            <span class="small-logo">
                <h4 class="fw-bold mb-0 text-primary" style="font-size: 24px;">CRM</h4>
            </span>
        </a>
    </div>

    <div class="startbar-menu">
        <div class="startbar-collapse" id="startbarCollapse" data-simplebar>
            <div class="d-flex align-items-start flex-column w-100">
                <ul class="navbar-nav mb-auto w-100">

                    <li class="menu-label pt-0 mt-0">
                        <span>----</span>
                        <span>Overview</span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.leads.index') }}">
                            <span>Lead Enquiries</span>
                        </a>
                    </li>

                    <li class="menu-label pt-0 mt-3">
                        <span>----</span>
                        <span>Administration</span>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users.index') }}">
                            <span>Team Access</span>
                        </a>
                    </li>



                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.vendors.index') }}">
                            <span>Vendor Management</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.vendors.purchase_history') }}">
                            <span>Purchase History</span>
                        </a>
                    </li>







                </ul>
            </div>
        </div>
    </div>
</div>

<div class="startbar-overlay d-print-none"></div>
