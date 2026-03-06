@extends('auth.layouts.app')

@section('content')
<style>
    .auth-card {
        max-width: 500px !important;
        border-radius: 12px;
        overflow: hidden;
    }
    .auto-login-section {
        border-top: 1px solid #eee;
        padding-top: 1.5rem;
        margin-top: 1.5rem;
    }
    .role-btn {
        transition: all 0.2s;
        border: 1px solid #e3e3e0;
        background: #fdfdfc;
        padding: 0.5rem;
        border-radius: 8px;
        text-align: left;
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }
    .role-btn:hover {
        background: #f5f5f2;
        border-color: #d1d1cc;
        transform: translateY(-1px);
    }
    .role-icon {
        width: 32px;
        height: 32px;
        background: #eee;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .role-title {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    .role-email {
        font-size: 0.75rem;
        color: #706f6c;
    }
</style>

<div class="tab-content">
    <!-- Login Form -->
    <div id="login" class="tab-pane active">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Welcome Back</h3>
            <p class="text-muted">Login to your CRM Dashboard account</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" id="main-login-form">
            @csrf
            <div class="mb-3">
                <div class="input-group">
                    <input type="email" name="email" id="email-field" class="form-control" placeholder="Email Address" required>
                </div>
            </div>
            <div class="mb-3">
                <div class="input-group">
                    <input type="password" name="password" id="password-field" class="form-control" placeholder="Password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-3">Sign In</button>
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
                <a href="#forgot-password" data-bs-toggle="tab" class="small text-decoration-none">Forgot Password?</a>
            </div>
        </form>

        <div class="auto-login-section">
            <p class="small fw-bold text-center text-secondary mb-3">QUICK ACCESS (AUTO-LOGIN)</p>
            <div class="row g-2">
                <div class="col-6">
                    <button type="button" class="role-btn" onclick="autoLogin('admin@crm.com', event)">
                        <div class="role-icon text-primary" style="font-weight: bold;">A</div>
                        <div><p class="role-title">Admin</p><span class="role-email">Full Access</span></div>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="role-btn" onclick="autoLogin('sales@crm.com', event)">
                        <div class="role-icon text-warning" style="font-weight: bold;">S</div>
                        <div><p class="role-title">Sales</p><span class="role-email">Leads View</span></div>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="role-btn" onclick="autoLogin('designer@crm.com', event)">
                        <div class="role-icon text-info" style="font-weight: bold;">D</div>
                        <div><p class="role-title">Designer</p><span class="role-email">Briefs View</span></div>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="role-btn" onclick="autoLogin('accounts@crm.com', event)">
                        <div class="role-icon text-success" style="font-weight: bold;">A</div>
                        <div><p class="role-title">Accounts</p><span class="role-email">Finance View</span></div>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button" class="role-btn" onclick="autoLogin('ops@crm.com', event)">
                        <div class="role-icon text-secondary" style="font-weight: bold;">O</div>
                        <div><p class="role-title">Operations</p><span class="role-email">Site View</span></div>
                    </button>
                </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <span class="small text-muted">Don't have an account?</span>
            <a href="#registration-form" data-bs-toggle="tab" class="small fw-bold text-decoration-none">Create Account</a>
        </div>
    </div>

    <!-- Forgot Password Form -->
    <div id="forgot-password" class="tab-pane">
        <h3>Forgot Password?</h3>
        <p>Enter your email to reset password.</p>
        <form action="#" method="POST">
            @csrf
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <a href="#login" data-bs-toggle="tab" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>

    <!-- Registration Form -->
    <div id="registration-form" class="tab-pane">
        <h3>Sign Up</h3>
        <p>Create your dashboard account.</p>
        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                <label class="form-check-label" for="terms">I agree to terms</label>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <a href="#login" data-bs-toggle="tab" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>
    </div>
</div>

<script>
    function autoLogin(email, e) {
        if (e) e.preventDefault();
        document.getElementById('email-field').value = email;
        document.getElementById('password-field').value = 'password';
        document.getElementById('main-login-form').submit();
    }
</script>
@endsection