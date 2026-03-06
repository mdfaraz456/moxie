<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM - Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdfdfc; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: sans-serif; }
        .auth-card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(255, 90, 0, 0.1); width: 100%; max-width: 400px; border: 1px solid #eee; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        .btn-primary { background-color: #FF5A00 !important; border-color: #FF5A00 !important; }
        .btn-primary:hover { background-color: #e65100 !important; border-color: #e65100 !important; }
        .text-primary { color: #FF5A00 !important; }
    </style>
</head>
<body>
    <div class="auth-card">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple tab switching logic for login/register/forgot-password if needed
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(el => {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                const target = this.getAttribute('href');
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
                document.querySelector(target).classList.add('active');
            });
        });
        
        // Handle initial tab from PHP if passed
        @isset($active_tab)
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
            document.getElementById('{{ $active_tab }}').classList.add('active');
        @endisset
    </script>
</body>
</html>
