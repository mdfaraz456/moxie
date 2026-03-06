@php
    $segment = Request::segment(1);
    if ($segment == 'sales') { $roleName = 'Sales'; $icon = 'las la-briefcase'; }
    elseif ($segment == 'designer') { $roleName = 'Design Studio'; $icon = 'las la-palette'; }
    elseif ($segment == 'accounts') { $roleName = 'Accounts'; $icon = 'las la-wallet'; }
    elseif ($segment == 'operations') { $roleName = 'Operations'; $icon = 'las la-cog'; }
    elseif ($segment == 'vendor') { $roleName = 'Vendor'; $icon = 'las la-industry'; }
    else { $roleName = 'Partner'; $icon = 'las la-user'; }
@endphp

<div class="startbar d-print-none">
    <div class="brand">
        <a href="#" class="logo">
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
                        <span>{{ $roleName }} Portal</span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link @if(Route::is($segment.'.dashboard')) active @endif" href="{{ route($segment.'.dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    @if($segment == 'sales')
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('sales.leads.*')) active @endif" href="{{ route('sales.leads.index') }}">
                            <span>My Leads</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('sales.followups')) active @endif" href="{{ route('sales.followups') }}">
                            <span>Follow-up Tracker</span>
                        </a>
                    </li>

                    @elseif($segment == 'designer')
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('designer.queue')) active @endif" href="{{ route('designer.queue') }}">
                            <span>Design Queue</span>
                        </a>
                    </li>

                    @elseif($segment == 'vendor')
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('vendor.works')) active @endif" href="{{ route('vendor.works') }}">
                            <span>Assigned Works</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('vendor.invoices')) active @endif" href="{{ route('vendor.invoices') }}">
                            <span>Invoices & Payments</span>
                        </a>
                    </li>
                    @elseif($segment == 'accounts')
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('accounts.quotations')) active @endif" href="{{ route('accounts.quotations') }}">
                            <span>Quotation Queue</span>
                        </a>
                    </li>
                    @elseif($segment == 'operations')
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('operations.projects')) active @endif" href="{{ route('operations.projects') }}">
                            <span>Active Projects</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('operations.purchases')) active @endif" href="{{ route('operations.purchases') }}">
                            <span>Purchases & Expenses</span>
                        </a>
                    </li>
                    @endif

                    <li class="menu-label pt-0 mt-3">
                        <span>----</span>
                        <span>Settings</span>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)" onclick="window.close()">
                            <span>Close System</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="startbar-overlay d-print-none"></div>
