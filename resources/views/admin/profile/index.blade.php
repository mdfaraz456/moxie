@extends('admin.layouts.app')
@section('title', 'Admin Profile & Settings')

@push('styles')
<style>
    .profile-info-item { display: flex; align-items: center; margin-bottom: 15px; }
    .icon-wrapper { width: 35px; height: 35px; border-radius: 8px; background: rgba(13, 131, 199, 0.1); color: var(--bs-primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .info-text .label { font-size: 11px; text-transform: uppercase; color: #adb5bd; font-weight: 600; line-height: 1; margin-bottom: 2px; }
    .info-text .value { font-size: 14px; font-weight: 600; color: #495057; }
    .camera-overlay { position: absolute; bottom: 5px; right: 5px; width: 32px; height: 32px; background: var(--bs-primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #fff; cursor: pointer; transition: 0.2s; }
    .camera-overlay:hover { transform: scale(1.1); }
    .real-time-clock { background: #f8f9fa; border-radius: 12px; padding: 15px; text-align: center; margin-top: 20px; border: 1px dashed #dee2e6; }
    .real-time-clock .time { font-size: 24px; font-weight: 700; color: var(--bs-primary); font-family: 'monospace'; }
    .real-time-clock .date { font-size: 12px; color: #6c757d; font-weight: 600; margin-top: 5px; }
    .nav-tabs-custom .nav-link { border: none !important; border-bottom: 2px solid transparent !important; padding: 12px 20px !important; font-weight: 600 !important; color: #6c757d !important; transition: 0.2s; }
    .nav-tabs-custom .nav-link.active { color: var(--bs-primary) !important; border-bottom-color: var(--bs-primary) !important; background: transparent !important; }
    .db-table-wrapper { max-height: 400px; overflow-y: auto; }
</style>
@endpush

@section('content')
<div class="section-fade">
    <div class="row">
        <div class="col-12"><h4 class="page-title mb-4 fw-bold"><i class="las la-user-cog me-2"></i>Admin Profile & Settings</h4></div>
    </div>
    
    <div class="row main-content-row">
        <div class="col-lg-4 mb-3">
            <div class="cms-card">
                <div class="cms-card-body text-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="{{ asset('assets/admin/images/users/default-avatar.png') }}" alt="Profile" class="rounded-circle border" id="display-image" style="height:140px;width:140px;object-fit:cover;">
                        <label for="image-upload" class="camera-overlay"><i class="las la-camera"></i></label>
                        <input type="file" id="image-upload" class="d-none" accept="image/*">
                    </div>
                    
                    <h4 class="fw-bold mb-1">CRM Admin</h4>
                    <p class="mb-3 text-muted fw-medium">superadmin@crm.com</p>
                    <hr class="my-4 op-2">
                    
                    <div class="text-start px-2">
                        <div class="profile-info-item">
                            <div class="icon-wrapper"><i class="las la-phone"></i></div>
                            <div class="info-text ms-3"><div class="label">Phone</div><div class="value">+91 99999 88888</div></div>
                        </div>
                        <div class="profile-info-item">
                            <div class="icon-wrapper"><i class="las la-globe"></i></div>
                            <div class="info-text ms-3"><div class="label">Last IP</div><div class="value">192.168.1.1</div></div>
                        </div>
                        <div class="profile-info-item">
                            <div class="icon-wrapper"><i class="las la-calendar-check"></i></div>
                            <div class="info-text ms-3"><div class="label">Last Login</div><div class="value">Today, 10:15 AM</div></div>
                        </div>
                    </div>
                    
                    <div class="real-time-clock">
                        <div class="time" id="digital-clock">00:00:00</div>
                        <div class="date">{{ date('l, d F Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-lg-8 mb-3">
            <div class="cms-card shadow-sm h-100">
                <div class="cms-card-header p-0">
                    <ul class="nav nav-tabs nav-tabs-custom border-0 w-100" role="tablist">
                        <li class="nav-item flex-fill"><a class="nav-link active text-center" data-bs-toggle="tab" href="#editProfileTab">Edit Profile</a></li>
                        <li class="nav-item flex-fill"><a class="nav-link text-center" data-bs-toggle="tab" href="#changePasswordTab">Security</a></li>
                        <li class="nav-item flex-fill"><a class="nav-link text-center" data-bs-toggle="tab" href="#databaseTab">Database</a></li>
                    </ul>
                </div>
                
                <div class="cms-card-body p-4">
                    <div class="tab-content">
                        
                        <div class="tab-pane fade show active" id="editProfileTab">
                            <h5 class="fw-bold mb-4">Personal Information</h5>
                            <form id="profile-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="las la-user"></i></span>
                                            <input type="text" class="form-control" value="CRM Admin">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text text-muted">@</span>
                                            <input type="text" class="form-control" value="superadmin">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="las la-envelope"></i></span>
                                            <input type="email" class="form-control" value="superadmin@crm.com">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="las la-phone"></i></span>
                                            <input type="tel" class="form-control" value="+91 99999 88888">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4"><button type="button" class="btn btn-primary px-4 fw-bold">Save Changes</button></div>
                            </form>
                        </div>
    
                        <div class="tab-pane fade" id="changePasswordTab">
                            <h5 class="fw-bold mb-4">Security Settings</h5>
                            <form id="password-form">
                                <div class="row g-3">
                                    <div class="col-lg-8">
                                        <label class="form-label">Current Password</label>
                                        <input type="password" class="form-control" placeholder="••••••••">
                                    </div>
                                    <div class="col-lg-8">
                                        <label class="form-label">New Password</label>
                                        <input type="password" class="form-control" placeholder="Min 8 characters">
                                    </div>
                                    <div class="col-lg-8">
                                        <label class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" placeholder="Re-type new password">
                                    </div>
                                </div>
                                <div class="mt-4"><button type="button" class="btn btn-primary px-4 fw-bold">Update Password</button></div>
                            </form>
                        </div>
    
                        <div class="tab-pane fade" id="databaseTab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0 text-dark">Database Backups</h5>
                                <button class="btn btn-sm btn-primary py-2 px-3 fw-bold" id="create-backup-btn">
                                    <i class="las la-plus me-1"></i> New Backup
                                </button>
                            </div>
                            
                            <div class="table-responsive db-table-wrapper border rounded">
                                <table class="table table-hover mb-0 font-13">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Filename</th>
                                            <th>Size</th>
                                            <th>Created</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code class="text-primary">backup_2024_02_21.sql</code></td>
                                            <td>2.4 MB</td>
                                            <td>10 mins ago</td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-soft-primary"><i class="las la-download"></i></button>
                                                <button class="btn btn-sm btn-soft-danger"><i class="las la-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', { hour12: false });
        $('#digital-clock').text(time);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
@endpush
