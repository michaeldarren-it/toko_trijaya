<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="app-base-path" content="{{ request()->getBasePath() }}">
    <title>Login - Trijaya</title>
    <link rel="manifest" href="{{ request()->getBasePath() }}/manifest.json">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:700|hanken-grotesk:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    <style>
        body { min-height: 100vh; background: #fff; }
        .login { display: grid; grid-template-columns: 1.2fr 1fr; min-height: 100vh; }
        .login-cloth {
            display: grid;
            place-items: center;
            padding: 48px;
            background: repeating-linear-gradient(58deg, rgba(255, 255, 255, .055) 0 1px, transparent 1px 4px), var(--denim);
        }
        /* The shop's label, sewn onto denim */
        .login-label { width: min(340px, 60vw); padding: 14px; border-radius: 6px; background: #fff; outline: 3px dashed var(--thread); outline-offset: 12px; }
        .login-label img { display: block; width: 100%; height: auto; aspect-ratio: 1.6; object-fit: cover; }
        .login-form { display: grid; align-content: center; width: min(100%, 440px); margin: 0 auto; padding: 40px 32px; }
        .login-form h1 { margin: 0 0 24px; font-size: 2rem; }
        .login-form .form-control { padding: .7rem .9rem; }
        @media (max-width: 800px) {
            .login { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .login-label { width: 200px; }
            .login-form { align-content: start; }
        }
    </style>
</head>
<body>
    <main class="login">
        <div class="login-cloth">
            <div class="login-label"><img src="{{ asset('file/TRUE_HOME_LOGO.jpg') }}" alt="Trijaya" width="500" height="500"></div>
        </div>
        <div class="login-form">
            <h1>Masuk ke Toko Trijaya</h1>
                        <form method="POST" action="{{ route('login.process') }}">
                            @csrf

                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    Email atau password salah. Coba lagi.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button type="button" class="btn btn-secondary" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                                        <i class="bi bi-eye-fill" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                                </button>
                            </div>


                        </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const toggleIcon = document.querySelector('#toggleIcon');

            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);

                // Toggle eye icon
                if (type === 'password') {
                    toggleIcon.classList.remove('bi-eye-slash-fill');
                    toggleIcon.classList.add('bi-eye-fill');
                } else {
                    toggleIcon.classList.remove('bi-eye-fill');
                    toggleIcon.classList.add('bi-eye-slash-fill');
                }
            });

        });
    </script>

    <!-- Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                var basePathMeta = document.querySelector('meta[name="app-base-path"]')?.content || '';
                if (basePathMeta.endsWith('/')) basePathMeta = basePathMeta.slice(0, -1);
                var swPath = basePathMeta + '/serviceworker.js';
                var scope = (basePathMeta ? (basePathMeta + '/') : '/');

                navigator.serviceWorker.register(swPath, { scope: scope }).then(function(registration) {
                    console.log('✅ [Login] Service Worker registered:', registration.scope, 'from', swPath);
                }).catch(function(error) {
                    console.error('❌ [Login] Service Worker registration failed:', error);
                });
            });
        }
    </script>
</body>
</html>
