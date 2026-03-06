<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM | Premium Solution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        :root {
            --primary: #0D83C7;
            --dark: #1b1b18;
        }
        body { font-family: 'Inter', sans-serif; background-color: #fff; color: var(--dark); overflow-x: hidden; }
        .hero { min-height: 100vh; display: flex; align-items: center; background: radial-gradient(circle at top right, rgba(13, 131, 199, 0.05) 0%, transparent 40%); }
        .hero-title { font-size: 4.5rem; font-weight: 800; letter-spacing: -2px; line-height: 1; margin-bottom: 2rem; }
        .text-primary-custom { color: var(--primary); }
        .btn-crm { background: var(--primary); color: white; padding: 15px 40px; border-radius: 50px; font-weight: 700; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; gap: 10px; border: none; }
        .btn-crm:hover { background: #0b70aa; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(13, 131, 199, 0.2); color: white; }
        .navbar-crm { padding: 1.5rem 0; }
        .badge-premium { background: rgba(13, 131, 199, 0.1); color: var(--primary); padding: 8px 16px; border-radius: 50px; font-weight: 600; font-size: 0.8rem; margin-bottom: 1rem; display: inline-block; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-crm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#" style="letter-spacing: 2px;">CRM <span class="text-primary-custom">.</span></a>
            <div class="ms-auto">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-crm">Enter Workspace</a>
                @else
                    <a href="{{ route('login') }}" class="btn-crm">Client Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge-premium">PREMIUM ENTERPRISE SOLUTION</span>
                    <h1 class="hero-title">Elevate Your <br><span class="text-primary-custom">Business</span> Workflow.</h1>
                    <p class="lead text-muted mb-5 fs-4" style="max-width: 600px;">Experience the next level of management. Built for designers, sales teams, and operations heads who demand excellence.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn-crm">
                            Get Started
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                        <a href="#" class="btn btn-outline-dark rounded-pill px-5 py-3 fw-bold">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="position-relative">
                        <div style="width: 500px; height: 500px; background: #f5f5f5; border-radius: 50px; transform: rotate(10deg); opacity: 0.5;"></div>
                        <div class="position-absolute top-0 start-0" style="width: 500px; height: 500px; background: #0D83C7; border-radius: 50px; transform: rotate(-5deg); opacity: 0.1;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
